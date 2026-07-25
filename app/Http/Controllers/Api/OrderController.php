<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class OrderController extends Controller
{
    public function __construct(
        protected PaymentService $paymentService
    ) {}

    public function index(Request $request): JsonResponse
    {
        $orders = $request->user()
            ->orders()
            ->with(['items', 'payment'])
            ->latest()
            ->paginate(10);

        return $this->respondWithSuccess('Orders retrieved', [
            'orders' => $orders->items(),
            'pagination' => [
                'current_page' => $orders->currentPage(),
                'last_page' => $orders->lastPage(),
                'total' => $orders->total(),
            ],
        ]);
    }

    public function show(Order $order): JsonResponse
    {
        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return $this->respondWithError('Unauthorized', 403);
        }

        $order->load(['items.product', 'payment', 'user']);

        return $this->respondWithSuccess('Order retrieved', [
            'order' => $order,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $cartService = $this->getCartService();

        if ($cartService->isEmpty()) {
            return $this->respondWithError('Cart is empty', 400);
        }

        $validator = Validator::make($request->all(), [
            'payment_method' => ['required', 'string', 'in:stripe,paypal,bank_transfer,cod'],
            'shipping_address' => ['required', 'array'],
            'shipping_address.address' => ['required', 'string', 'max:255'],
            'shipping_address.city' => ['required', 'string', 'max:100'],
            'shipping_address.state' => ['required', 'string', 'max:100'],
            'shipping_address.zip' => ['required', 'string', 'max:20'],
            'shipping_address.country' => ['required', 'string', 'max:100'],
            'shipping_address.phone' => ['required', 'string', 'max:20'],
            'billing_address' => ['sometimes', 'array'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'stripe_token' => ['required_if:payment_method,stripe', 'string'],
            'paypal_token' => ['required_if:payment_method,paypal', 'string'],
        ]);

        if ($validator->fails()) {
            return $this->respondWithError('Validation failed', 422, $validator->errors()->toArray());
        }

        $billingAddress = $request->billing_address ?? $request->shipping_address;

        try {
            $order = DB::transaction(function () use ($request, $cartService, $billingAddress) {
                $summary = $cartService->getSummary();

                // Validate stock
                foreach ($summary['items'] as $item) {
                    $product = Product::findOrFail($item['product_id']);
                    if ($product->stock < $item['quantity']) {
                        throw new \Exception("Insufficient stock for {$product->name}");
                    }
                }

                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'order_number' => Order::generateOrderNumber(),
                    'status' => 'pending',
                    'subtotal' => $summary['subtotal'],
                    'tax' => $summary['tax'],
                    'shipping_cost' => $summary['shipping'],
                    'discount' => $summary['discount'],
                    'total' => $summary['total'],
                    'currency' => 'USD',
                    'payment_status' => 'pending',
                    'payment_method' => $request->payment_method,
                    'shipping_method' => 'Standard Shipping',
                    'notes' => $request->notes,
                    'shipping_address' => $request->shipping_address,
                    'billing_address' => $billingAddress,
                ]);

                foreach ($summary['items'] as $item) {
                    $order->items()->create([
                        'product_id' => $item['product_id'],
                        'product_name' => $item['name'],
                        'product_sku' => Product::find($item['product_id'])->sku ?? null,
                        'price' => $item['price'],
                        'quantity' => $item['quantity'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    // Decrement stock
                    Product::where('id', $item['product_id'])->decrement('stock', $item['quantity']);
                }

                // Apply coupon usage if applicable
                $coupon = $cartService->getAppliedCoupon();
                if ($coupon) {
                    $order->update(['coupon_id' => $coupon['id']]);
                }

                // Process payment
                if (in_array($request->payment_method, ['stripe', 'paypal'])) {
                    $paymentData = [];
                    if ($request->payment_method === 'stripe') {
                        $paymentData['token'] = $request->stripe_token;
                    } else {
                        $paymentData['token'] = $request->paypal_token;
                    }
                    $this->paymentService->processPayment($order, $request->payment_method, $paymentData);
                } elseif ($request->payment_method === 'bank_transfer') {
                    $this->paymentService->processPayment($order, 'bank_transfer');
                } else {
                    $this->paymentService->processPayment($order, 'cod');
                }

                $cartService->clearCart();

                return $order->fresh()->load(['items', 'payment']);
            });

            return $this->respondWithSuccess('Order placed successfully', [
                'order' => $order,
            ], 201);
        } catch (\Exception $e) {
            return $this->respondWithError($e->getMessage(), 500);
        }
    }

    public function track(Request $request, string $orderNumber): JsonResponse
    {
        $order = Order::where('order_number', $orderNumber)
            ->with(['items', 'payment'])
            ->firstOrFail();

        if ($order->user_id !== auth()->id() && !auth()->user()->isAdmin()) {
            return $this->respondWithError('Unauthorized', 403);
        }

        return $this->respondWithSuccess('Order tracking info', [
            'order' => [
                'order_number' => $order->order_number,
                'status' => $order->status,
                'status_label' => $order->status_label,
                'payment_status' => $order->payment_status,
                'created_at' => $order->created_at,
                'estimated_delivery' => $order->created_at->addDays(5)->format('Y-m-d'),
                'items' => $order->items,
                'total' => $order->total,
                'shipping_address' => $order->shipping_address,
            ],
        ]);
    }
}

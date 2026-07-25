<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $products = Product::all();
        $customers = User::where('role', 'customer')->get();

        if ($customers->isEmpty()) {
            $customers = User::factory(5)->create(['role' => 'customer']);
        }

        $reviewTemplates = [
            ['rating' => 5, 'comment' => 'Absolutely beautiful flowers! They arrived fresh and lasted over a week. Highly recommend!'],
            ['rating' => 5, 'comment' => 'Stunning arrangement, even better than the picture. Will definitely order again.'],
            ['rating' => 4, 'comment' => 'Great quality flowers, delivery was on time. Slightly smaller than expected but still lovely.'],
            ['rating' => 4, 'comment' => 'Lovely bouquet, the recipient was thrilled. Great value for the price.'],
            ['rating' => 3, 'comment' => 'Decent flowers but some were wilting upon arrival. Customer service was helpful though.'],
            ['rating' => 5, 'comment' => 'Perfect for our anniversary! The roses were exquisite and the presentation was gorgeous.'],
            ['rating' => 4, 'comment' => 'Good quality and fast shipping. Would order from here again.'],
            ['rating' => 5, 'comment' => 'Best flower shop in town! The arrangement was breathtaking.'],
            ['rating' => 2, 'comment' => 'Disappointed with the quality this time. Some flowers arrived damaged.'],
            ['rating' => 4, 'comment' => 'Nice flowers for the price. Delivery was prompt and courteous.'],
        ];

        foreach ($products as $product) {
            $numReviews = rand(2, 5);
            $usedUsers = [];

            for ($i = 0; $i < $numReviews; $i++) {
                $user = $customers->random();
                if (in_array($user->id, $usedUsers)) continue;
                $usedUsers[] = $user->id;

                $template = $reviewTemplates[array_rand($reviewTemplates)];

                Review::create([
                    'product_id' => $product->id,
                    'user_id' => $user->id,
                    'rating' => $template['rating'],
                    'comment' => $template['comment'],
                    'is_approved' => true,
                    'is_verified_purchase' => (bool) rand(0, 1),
                ]);
            }
        }

        $this->command->info('Reviews seeded successfully!');
    }
}

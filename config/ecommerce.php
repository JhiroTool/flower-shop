<?php

return [
    'shop' => [
        'name' => env('SHOP_NAME', 'Flower Shop'),
        'email' => env('SHOP_EMAIL', 'hello@flowershop.com'),
        'phone' => env('SHOP_PHONE', '+1 (555) 123-4567'),
        'address' => env('SHOP_ADDRESS', '123 Flower Street, Garden City, FC 12345'),
        'currency' => env('SHOP_CURRENCY', 'USD'),
        'currency_symbol' => env('SHOP_CURRENCY_SYMBOL', '$'),
        'tax_rate' => env('SHOP_TAX_RATE', 8.00),
        'shipping_threshold' => env('SHOP_FREE_SHIPPING_THRESHOLD', 50),
        'shipping_cost' => env('SHOP_SHIPPING_COST', 9.99),
    ],

    'locales' => [
        'en' => ['name' => 'English', 'native' => 'English', 'regional' => 'en_US'],
        'es' => ['name' => 'Spanish', 'native' => 'Español', 'regional' => 'es_ES'],
        'fr' => ['name' => 'French', 'native' => 'Français', 'regional' => 'fr_FR'],
        'de' => ['name' => 'German', 'native' => 'Deutsch', 'regional' => 'de_DE'],
    ],

    'currencies' => [
        'USD' => ['name' => 'US Dollar', 'symbol' => '$', 'rate' => 1.00],
        'EUR' => ['name' => 'Euro', 'symbol' => '€', 'rate' => 0.85],
        'GBP' => ['name' => 'British Pound', 'symbol' => '£', 'rate' => 0.73],
        'CAD' => ['name' => 'Canadian Dollar', 'symbol' => 'C$', 'rate' => 1.25],
    ],

    'reviews' => [
        'require_approval' => env('REVIEWS_REQUIRE_APPROVAL', true),
        'allow_images' => true,
        'max_images' => 5,
        'image_size_limit' => 2048,
    ],

    'inventory' => [
        'stock_alert_threshold' => env('STOCK_ALERT_THRESHOLD', 5),
        'allow_backorders' => env('ALLOW_BACKORDERS', false),
        'low_stock_email_alert' => env('LOW_STOCK_EMAIL_ALERT', true),
    ],

    'bank_details' => [
        'name' => env('BANK_NAME', 'First National Bank'),
        'account_name' => env('BANK_ACCOUNT_NAME', 'Flower Shop Inc.'),
        'account_number' => env('BANK_ACCOUNT_NUMBER', '1234567890'),
        'routing_number' => env('BANK_ROUTING_NUMBER', '021000021'),
        'swift' => env('BANK_SWIFT', 'FNBBUS33'),
    ],

    'social' => [
        'facebook' => env('FACEBOOK_URL', '#'),
        'instagram' => env('INSTAGRAM_URL', '#'),
        'twitter' => env('TWITTER_URL', '#'),
        'pinterest' => env('PINTEREST_URL', '#'),
    ],

    'seo' => [
        'title' => env('SEO_TITLE', 'Flower Shop - Fresh Flowers Delivered'),
        'description' => env('SEO_DESCRIPTION', 'Premium flower delivery service. Fresh bouquets, arrangements, and plants delivered to your door.'),
        'keywords' => 'flowers, bouquets, flower delivery, plants, gifts',
    ],
];

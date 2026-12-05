<?php

return [
    'brand' => [
        'primary' => 'HOME',
        'secondary' => 'MASSAGE PENANG',
    ],

    'business' => [
        'name' => 'HOME MASSAGE PENANG',
        'tagline' => 'Premium Massage, Wherever You Are',
        'location' => 'Penang, Malaysia',
        'whatsapp' => env('MOLY_WHATSAPP'),
        'email' => env('MOLY_EMAIL'),
    ],

    'currency' => 'RM',

    'hours' => [
        'monday' => '10:00 - 23:00',
        'tuesday' => '10:00 - 23:00',
        'wednesday' => '10:00 - 23:00',
        'thursday' => '10:00 - 23:00',
        'friday' => '10:00 - 23:00',
        'saturday' => '10:00 - 23:00',
        'sunday' => '10:00 - 23:00',
    ],

    'social' => [
        'facebook' => env('MOLY_FACEBOOK', ''),
        'instagram' => env('MOLY_INSTAGRAM', ''),
        'tiktok' => env('MOLY_TIKTOK', ''),
    ],

    'site' => [
        'description' => 'Professional outcall massage service across Penang Island. Therapist travels to your hotel, residence, apartment or preferred location. Book directly via WhatsApp.',
        'keywords' => 'Penang home massage, Penang outcall massage, hotel massage Penang, Georgetown massage, relaxing massage, standard massage, deep tissue, thai massage, cupping, body scrub, hot stone',
    ],

    'seo' => [
        'default_title' => 'HOME MASSAGE PENANG | Home & Hotel Massage Penang',
        'default_description' => 'Professional home and hotel massage service across Penang Island. Therapist travels to your hotel, residence, apartment or preferred location. Book directly via WhatsApp.',
        'robots' => 'index, follow',
        'og_type' => 'website',
        'og_image' => '/assets/images/og-image.jpg',
        'twitter_card' => 'summary_large_image',
    ],
];

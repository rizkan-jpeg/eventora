<?php

return [
    'name' => env('APP_NAME', 'Eventora'),
    'tagline' => 'Tiket acara & check-in',
    'logo' => 'E',
    'fonts' => 'https://fonts.bunny.net/css?family=bricolage-grotesque:500,600,700,800|instrument-sans:400,500,600,700&display=swap',

    'auth_image' => 'https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?auto=format&fit=crop&w=1100&h=1400&q=78',
    'auth_quote' => 'Tiket di saku, antrean di gerbang tinggal satu pindai.',

    'admin_nav' => [
        ['Dashboard', 'admin.dashboard', 'grid'],
        ['Acara', 'admin.events.index', 'calendar', 'admin.events.*'],
        ['Pesanan', 'admin.orders.index', 'cart', 'admin.orders.*'],
        ['Check-in', 'admin.checkin', 'ticket', 'admin.checkin*'],
        ['Pengguna', 'admin.users.index', 'users', 'admin.users.*'],
    ],

    'user_nav' => [
        ['Dashboard', 'dashboard', 'grid'],
        ['Pesanan & tiket', 'orders.index', 'ticket', 'orders.*'],
        ['Cari acara', 'events.index', 'search', 'events.*'],
    ],

    'demo_notice' => 'Proyek portofolio — acara, tiket, dan pembayaran adalah simulasi dengan data contoh.',
];

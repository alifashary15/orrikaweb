<?php

return [
    // Upload gambar/file ke Cloudinary (folder "orrika" di Media Library).
    // CLOUDINARY_URL=cloudinary://<api_key>:<api_secret>@<cloud_name>  (isi di .env, jangan di-commit)
    // Midtrans (Sandbox dulu): MIDTRANS_SERVER_KEY=SB-Mid-server-...  MIDTRANS_IS_PRODUCTION=false
    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY'),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    ],

    'cloudinary_url' => env('CLOUDINARY_URL'),
    'cloudinary_folder' => env('CLOUDINARY_FOLDER', 'orrika'),

    // ---------- aturan otomatis pesanan (dijalankan command `orders:expire`)
    // pesanan 'pending' yang tidak direspons artist -> dibatalkan setelah N hari
    'pending_expire_days' => 3,
    // pesanan 'awaiting_payment' yang tidak dibayar client -> dibatalkan setelah N hari
    'awaiting_payment_expire_days' => 2,
    // pesanan 'review' yang tidak direspons client -> otomatis selesai setelah N hari
    'review_auto_complete_days' => 7,

    // refund (simulasi) baru bisa diajukan N jam setelah lewat deadline. 0 = langsung.
    'refund_grace_hours' => 0,

    // lama link pembayaran Midtrans berlaku (menit)
    'payment_expiry_minutes' => 60,

    // Tombol "akun demo" di halaman login. Matikan di produksi: ORRIKA_DEMO_LOGIN=false
    'demo_login' => (bool) env('ORRIKA_DEMO_LOGIN', true),
    'demo_accounts' => [
        ['icon' => 'palette', 'label' => 'Artist', 'hint' => 'Terima & kerjakan komisi', 'email' => 'artist@orrika.test', 'password' => 'password', 'tone' => 'o-g2'],
        ['icon' => 'shopping-bag', 'label' => 'Client', 'hint' => 'Pesan & bayar komisi', 'email' => 'client@orrika.test', 'password' => 'password', 'tone' => 'o-g1'],
    ],

    // maksimal karya di portofolio per artist
    'portfolio_max' => 24,
];

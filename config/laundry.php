<?php

// Pengaturan khusus Mrs. Shoe & Bag. Nilainya diambil dari file .env
return [
    'name' => env('LAUNDRY_NAME', 'Mrs. Shoe & Bag'),
    'tagline' => 'Care and Treatment',

    // Nomor WhatsApp admin/toko (format 62xxx). Dipakai tombol "Chat Admin".
    'admin_whatsapp' => env('ADMIN_WHATSAPP', '6281299585576'),

    // Cabang & alamat default (Mrs. Shoe & Bag Minangkabau).
    'default_branch' => env('DEFAULT_BRANCH', 'minangkabau'),
    'store_name' => env('STORE_NAME', 'Mrs. Shoe & Bag Minangkabau'),
    'store_short_location' => env('STORE_SHORT_LOCATION', 'Gerai Minangkabau, Jakarta Selatan'),
    'store_address' => env('STORE_ADDRESS', 'Jl. Minangkabau Timur No.54, RT.1/RW.1, Pasar Manggis, Kec. Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12970'),
    'store_maps_url' => env('STORE_MAPS_URL', 'https://maps.app.goo.gl/zcoTuRdyKQGUZ7zB6'),

    // Daftar seluruh cabang Mrs. Shoe & Bag yang dapat dipilih saat booking.
    'branches' => [
        'minangkabau' => [
            'name' => 'Mrs. Shoe & Bag Minangkabau',
            'address' => 'Jl. Minangkabau Timur No.54, RT.1/RW.1, Pasar Manggis, Kec. Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12970',
            'maps_url' => 'https://maps.app.goo.gl/zcoTuRdyKQGUZ7zB6',
            'whatsapp' => '6281299585576',
        ],
        'limo' => [
            'name' => 'Mrs. Shoe & Bag Limo (Alfamidi Super Limo)',
            'address' => 'Jl. Limo Raya No.36, RT.3/RW.2, Limo, Kec. Limo, Kota Depok, Jawa Barat 16514',
            'maps_url' => 'https://maps.app.goo.gl/XbRJVXxCJqD9wzUD7',
            'whatsapp' => '6285283213030',
        ],
        'cinere' => [
            'name' => 'Mrs. Shoe & Bag Cinere Raya (Alfamidi Cinere Raya)',
            'address' => 'Jl. Ustadz Maaher At-Thuwailibi No.111, Cinere, Kec. Cinere, Kota Depok, Jawa Barat 16514',
            'maps_url' => 'https://maps.app.goo.gl/bFcgrqJEbBKQeGUv5',
            'whatsapp' => '6285283223636',
        ],
        'ragunan' => [
            'name' => 'Mrs. Shoe & Bag Ragunan (Alfamidi RM Harsono)',
            'address' => 'Jl. Harsono RM No.86, RT.6/RW.7, Ragunan, Kec. Pasar Minggu, Kota Jakarta Selatan, DKI Jakarta 12550',
            'maps_url' => 'https://maps.app.goo.gl/7Qf8wmuwaNY84Em16',
            'whatsapp' => '6285283226767',
        ],
        'karang-tengah' => [
            'name' => 'Mrs. Shoe & Bag Karang Tengah Raya (Alfamidi Karang Tengah Raya)',
            'address' => 'Jl. Karang Tengah Raya No.4, RT.4/RW.3, Lebak Bulus, Kec. Cilandak, Kota Jakarta Selatan, DKI Jakarta 12440',
            'maps_url' => 'https://maps.app.goo.gl/ohZ3CRxXVFWzsmjR8',
            'whatsapp' => '6282260585991',
        ],
        'lebak-bulus' => [
            'name' => 'Mrs. Shoe & Bag Lebak Bulus 1 (Alfamidi Lebak Bulus I)',
            'address' => 'Jl. Lebak Bulus I No.17, RT.4/RW.4, Cilandak Barat, Kec. Cilandak, Kota Jakarta Selatan, DKI Jakarta 12430',
            'maps_url' => 'https://maps.app.goo.gl/AHywHpiMEGefi96W7',
            'whatsapp' => '6285282706363',
        ],
        'moh-kahfi' => [
            'name' => 'Mrs. Shoe & Bag Moh. Kahfi (Mozdeo Jagakarsa)',
            'address' => 'Jl. Moh. Kahfi 1 No.7, RT.1/RW.4, Jagakarsa, Kec. Jagakarsa, Kota Jakarta Selatan, DKI Jakarta 12620',
            'maps_url' => 'https://maps.app.goo.gl/s6ujLVpDPwMCAMV6A',
            'whatsapp' => '6281292500998',
        ],
        'jagakarsa' => [
            'name' => 'Mrs. Shoe & Bag Jagakarsa',
            'address' => 'RT.6/RW.7, Jagakarsa, Kec. Jagakarsa, Kota Jakarta Selatan, DKI Jakarta',
            'maps_url' => 'https://maps.app.goo.gl/SZfb1Zavg3SnuCWu7',
            'whatsapp' => '6282260585996',
        ],
        'setiabudi' => [
            'name' => 'Mrs. Shoe & Bag Setiabudi (Alfamidi Setiabudi Tengah)',
            'address' => 'Jl. Setiabudi VII No.2, RT.1/RW.3, Kuningan, Setiabudi, Kec. Setiabudi, Kota Jakarta Selatan, DKI Jakarta 12910',
            'maps_url' => 'https://maps.app.goo.gl/vMqZefWFVUYxChn17',
            'whatsapp' => '6285283213030',
        ],
        'condet' => [
            'name' => 'Mrs. Shoe & Bag Raya Condet 2 (Alfamidi Raya Condet 2)',
            'address' => 'Jl. Raya Condet No.12A, RT.3/RW.4, Batu Ampar, Kec. Kramat Jati, Kota Jakarta Timur, DKI Jakarta 13530',
            'maps_url' => 'https://g.co/kgs/F8kw3vB',
            'whatsapp' => '6285283213030',
        ],
    ],

    // Kategori barang yang mendukung Home Service (dikerjakan di lokasi customer).
    'on_site_categories' => ['rumah'],

    // Jam buka toko, cth "Setiap hari, 10.00 sampai 21.00". Kosong = tampil sebagai isian yang belum diisi.
    'opening_hours' => env('OPENING_HOURS'),

    'instagram' => env('INSTAGRAM_URL', 'https://instagram.com/mrs.shoenbag'),
    'linktree' => env('LINKTREE_URL', 'https://linktr.ee/mrs.shoenbag'),

    // Biaya tambahan (sesuai pricelist)
    'express_multiplier' => 2,      // Express = 2x harga
    'on_site_fee' => 100000,        // Home Service (khusus furnitur & rumah) = +100K

    // Pembayaran QRIS: simpan gambar QRIS toko di public/images/qris.png
    'qris_image' => env('QRIS_IMAGE', 'images/qris.png'),
    'qris_merchant' => env('QRIS_MERCHANT', 'MRS SHOE AND BAG'),
    'proof_max_mb' => (int) env('PROOF_MAX_MB', 10), // ukuran maksimal gambar bukti bayar. Batas PHP-nya di config/php/upload.ini

    // Ulasan Google Maps (Places API New). Kosongkan key = bagian ulasan disembunyikan.
    'google_places_key' => env('GOOGLE_PLACES_API_KEY'),
    'google_reviews_query' => env('GOOGLE_REVIEWS_QUERY', 'Mrs. Shoe & Bag'),
    'google_reviews_cache_minutes' => (int) env('GOOGLE_REVIEWS_CACHE_MINUTES', 60),
    'google_reviews_min_rating' => (int) env('GOOGLE_REVIEWS_MIN_RATING', 1),

    // (Opsional) Jalankan migrasi otomatis saat cold start Vercel.
    // Set AUTO_MIGRATE_ON_BOOT=true sementara jika baru menambah file migrasi baru.
    'auto_migrate_on_boot' => filter_var(env('AUTO_MIGRATE_ON_BOOT', false), FILTER_VALIDATE_BOOLEAN),

    // (Opsional) Token Fonnte untuk kirim WhatsApp otomatis.
    // Kalau kosong, WhatsApp dikirim manual lewat tombol wa.me.
    'fonnte_token' => env('FONNTE_TOKEN'),
];

<?php

return [
    'site_name' => 'M. Natsir Kongah',
    // Only identity claims already visible on the public About page belong here.
    'person' => [
        'description' => 'Pembelajar Anti Pencucian Uang & Pengamat Kejahatan Keuangan',
        'image' => 'images/about-hero.png',
        'same_as' => [
            'https://id.linkedin.com/in/m-natsir-kongah-221615130',
            'https://kumparan.com/natsir-kongah',
            'https://independent.academia.edu/NatsirKongah',
            'https://ui.academia.edu/NatsirKongah',
        ],
        'knows_about' => [
            'Financial Intelligence',
            'Anti Pencucian Uang',
            'Professional Money Laundering',
            'Asset Recovery',
            'Digital Financial Crime',
        ],
    ],
    // Keep local, staging, and preview deployments out of search results.
    'allow_indexing' => (bool) env('SEO_ALLOW_INDEXING', false),
    'sitemap_routes' => ['home', 'about', 'articles', 'library', 'media'],
    'default_title' => 'Pencucian Uang & Kejahatan Kerah Putih | M. Natsir Kongah',
    'default_description' => 'Financial Intelligence Hub menghimpun kajian pencucian uang, kejahatan kerah putih, dan intelijen keuangan melalui karya dan referensi M. Natsir Kongah.',
    'default_image' => 'images/home-hero.jpeg',
    'default_image_alt' => 'Potret M. Natsir Kongah di ruang kerja',

    // Judul halaman tetap mengikuti atribut #[Title] pada komponen Livewire.
    // Kunci di bawah menggunakan nama route publik pada routes/web.php.
    'pages' => [
        'home' => [
            'description' => 'Pelajari pencucian uang (money laundering), kejahatan kerah putih, dan intelijen keuangan melalui peta kajian, artikel, serta referensi M. Natsir Kongah.',
        ],
        'about' => [
            'description' => 'Kenali profil M. Natsir Kongah, pengalaman profesional, kontribusi edukasi publik, dan fokus kajian dalam intelijen keuangan serta anti pencucian uang.',
            'image' => 'images/about-hero.png',
            'image_alt' => 'Potret M. Natsir Kongah pada halaman profil',
        ],
        'articles' => [
            'description' => 'Arsip opini dan analisis M. Natsir Kongah tentang pencucian uang, kejahatan kerah putih, professional money laundering, dan pemulihan aset.',
        ],
        'library' => [
            'description' => 'Karya, laporan, regulasi TPPU, standar anti pencucian uang, dan referensi riset financial intelligence serta pemulihan aset yang dapat ditelusuri.',
        ],
        'media' => [
            'description' => 'Wawancara, forum, dan liputan yang melibatkan M. Natsir Kongah dalam isu pencucian uang, judi online, dan kejahatan finansial, dengan tautan sumber asli.',
        ],
    ],
];

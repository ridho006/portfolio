<?php

return [
    'admin' => ['email' => env('ADMIN_EMAIL'), 'password' => env('ADMIN_PASSWORD')],

    // Tambah jenis konten atau field cukup dari sini.
    'types' => [
        'projects' => [
            'label' => 'Proyek',
            'mimes' => 'jpg,jpeg,png,webp',
            'fields' => [
                'title' => 'Nama proyek',
                'subtitle' => 'Teknologi (pisahkan dengan koma)',
                'description' => 'Deskripsi',
                'link' => 'Link demo/repo',
                'file' => 'Gambar',
            ],
        ],
        'certificates' => [
            'label' => 'Sertifikat',
            'mimes' => 'jpg,jpeg,png,webp,pdf',
            'fields' => [
                'title' => 'Nama sertifikat',
                'subtitle' => 'Penerbit',
                'period' => 'Tahun',
                'link' => 'Link verifikasi',
                'file' => 'File/gambar',
            ],
        ],
        'achievements' => [
            'label' => 'Penghargaan',
            'mimes' => 'jpg,jpeg,png,webp,pdf',
            'fields' => [
                'title' => 'Nama penghargaan',
                'subtitle' => 'Penyelenggara / Ajang',
                'period' => 'Tahun',
                'description' => 'Deskripsi',
                'link' => 'Link bukti',
                'file' => 'Piagam/gambar',
            ],
        ],
        'experiences' => [
            'label' => 'Pengalaman',
            'mimes' => 'jpg,jpeg,png,webp',
            'fields' => [
                'title' => 'Organisasi / Perusahaan',
                'subtitle' => 'Posisi / Peran',
                'period' => 'Periode',
                'description' => 'Deskripsi',
                'file' => 'Logo (opsional)',
            ],
        ],
        'educations' => [
            'label' => 'Pendidikan',
            'mimes' => 'jpg,jpeg,png,webp',
            'fields' => [
                'title' => 'Sekolah / Kampus',
                'subtitle' => 'Jenjang / Jurusan',
                'period' => 'Periode',
                'description' => 'Deskripsi',
                'file' => 'Logo (opsional)',
            ],
        ],
        'skills' => [
            'label' => 'Stack & Tools',
            'mimes' => 'jpg,jpeg,png,webp,svg',
            'fields' => [
                'title' => 'Nama teknologi',
                'subtitle' => 'Kategori',
                'file' => 'Ikon custom (opsional)',
            ],
        ],
    ],
];

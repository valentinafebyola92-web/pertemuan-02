<?php

declare(strict_types=1);

require_once __DIR__ . '/Mahasiswa.php';
require_once __DIR__ . '/Produk.php';

$mahasiswaList = [
    new Mahasiswa('24.24.033026', 'Valentina Febyola Kurniawaty', 'Pendidikan Teknologi Informasi', 3.80),
    new Mahasiswa('24.24.033001', 'Rina Kartika', 'Pendidikan Teknologi Informasi', 3.20),
    new Mahasiswa('24.24.033002', 'Bima Pratama', 'Pendidikan Teknologi Informasi', 2.90),
];

echo "=== DATA MAHASISWA ===\n";
foreach ($mahasiswaList as $mhs) {
    echo $mhs->info() . " | Predikat: " . $mhs->predikat() . "\n";
}

$produkList = [
    new Produk('Buku Pemrograman PHP', 85000, 12),
    new Produk('Keyboard Mechanical', 350000, 5),
];

echo "\n=== DATA PRODUK ===\n";
foreach ($produkList as $produk) {
    echo $produk->info() . "\n";
}

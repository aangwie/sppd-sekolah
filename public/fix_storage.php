<?php
// ==========================================
// KONFIGURASI
// ==========================================

// 1. Tentukan lokasi folder project Laravel Anda (Core)
// Sesuaikan '../laravel_sppd' jika nama folder Anda berbeda
$targetFolder = __DIR__ . '/../laravel_sppd/storage/app/public'; 

// 2. Tentukan lokasi folder public hosting (dimana file ini berada)
$linkFolder = __DIR__ . '/storage';

echo "<h1>Fix Storage Symlink</h1>";

// Cek apakah target aslinya ada?
if (!is_dir($targetFolder)) {
    die("<span style='color:red'>ERROR: Folder target ($targetFolder) tidak ditemukan. Pastikan path core laravel benar.</span>");
}

// Cek apakah symlink sudah ada sebelumnya?
if (is_link($linkFolder)) {
    echo "Symlink 'storage' sudah ada.<br>";
    // Opsional: Hapus link lama jika ingin refresh
    // unlink($linkFolder); 
} else if (is_dir($linkFolder)) {
    echo "<span style='color:red'>ERROR: Ada FOLDER bernama 'storage' di public_html. Hapus folder itu dulu secara manual lewat File Manager, baru jalankan script ini lagi.</span>";
} else {
    // Proses pembuatan Symlink
    if (symlink($targetFolder, $linkFolder)) {
        echo "<span style='color:green'>SUKSES! Symlink berhasil dibuat.</span><br>";
        echo "Target: $targetFolder <br>";
        echo "Link: $linkFolder";
    } else {
        echo "<span style='color:red'>GAGAL membuat symlink. Pastikan hosting mendukung fungsi symlink().</span>";
    }
}
?>
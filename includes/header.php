<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Victory Garden - Katalog Tanaman Hias Salatiga</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-stone-50 text-stone-800 flex flex-col min-h-screen">

<!-- Navbar -->
<nav class="bg-white border-b border-stone-200 sticky top-0 z-50">
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <a href="index.php" class="flex items-center space-x-2">
                <span class="w-8 h-8 bg-emerald-700 text-white rounded-lg flex items-center justify-center font-bold">VG</span>
                <span class="font-bold text-xl text-emerald-900 tracking-tight">Victory Garden</span>
            </a>
            <div class="hidden md:flex space-x-8 text-sm font-medium">
                <a href="index.php" class="<?= $current_page == 'index.php' ? 'text-emerald-700 font-semibold' : 'text-stone-600 hover:text-emerald-700' ?>">Beranda</a>
                <a href="profil.php" class="<?= $current_page == 'profil.php' ? 'text-emerald-700 font-semibold' : 'text-stone-600 hover:text-emerald-700' ?>">Profil</a>
                <a href="katalog.php" class="<?= ($current_page == 'katalog.php' || $current_page == 'detail-produk.php') ? 'text-emerald-700 font-semibold' : 'text-stone-600 hover:text-emerald-700' ?>">Katalog</a>
                <a href="kontak.php" class="<?= $current_page == 'kontak.php' ? 'text-emerald-700 font-semibold' : 'text-stone-600 hover:text-emerald-700' ?>">Kontak</a>
                <!-- <a href="kelola-produk.php" class="<?= $current_page == 'kelola-produk.php' ? 'text-emerald-700 font-semibold' : 'text-stone-600 hover:text-emerald-700' ?> transition">Kelola Produk</a> -->
            </div>
            <a href="katalog.php" class="bg-emerald-700 hover:bg-emerald-800 text-white text-sm font-medium px-4 py-2 rounded-lg transition">
                Lihat Tanaman
            </a>
        </div>
    </div>
</nav>
<main class="flex-grow">
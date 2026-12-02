<?php
require_once 'config/database.php';
include 'includes/header.php';

$featured = mysqli_query($conn, "SELECT p.*, c.nama_kategori FROM products p JOIN categories c ON p.category_id = c.id WHERE p.is_featured = 1 LIMIT 3");
?>

<!-- Hero Section -->
<section class="bg-emerald-900 text-white py-20">
    <div class="max-w-6xl mx-auto px-4 grid md:grid-cols-2 gap-10 items-center">
        <div>
            <span class="inline-block bg-emerald-800 text-emerald-200 text-xs font-semibold px-3 py-1 rounded-full mb-4">
                Tanaman Hias Segar • Tegalrejo, Salatiga
            </span>
            <h1 class="text-4xl md:text-5xl font-bold leading-tight mb-4">
                Hidupkan Suasana Rumah dengan Tanaman Pilihan
            </h1>
            <p class="text-emerald-100 mb-8 text-base leading-relaxed">
                Berawal dari hobi merawat tanaman, Victory Garden menyediakan berbagai tanaman hias indoor, outdoor, hingga rangkaian sukulen yang dirawat sepenuh hati.
            </p>
            <div class="flex flex-wrap gap-4">
                <a href="katalog.php" class="bg-white text-emerald-900 font-semibold px-6 py-3 rounded-lg hover:bg-stone-100 transition">
                    Jelajahi Katalog
                </a>
                <a href="profil.php" class="border border-emerald-400 text-white font-medium px-6 py-3 rounded-lg hover:bg-emerald-800 transition">
                    Tentang Victory Garden
                </a>
            </div>
        </div>
        <div class="hidden md:block">
        <img src="images/1.jpeg" alt="Koleksi Victory Garden" class="rounded-2xl shadow-2xl object-cover h-96 w-full">
    </div>
    </div>
</section>

<!-- Keunggulan Layanan -->
<section class="max-w-6xl mx-auto px-4 py-14">
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded-xl border border-stone-200">
            <h3 class="font-bold text-lg text-emerald-900 mb-2">Perawatan Terjamin</h3>
            <p class="text-sm text-stone-600">Setiap tanaman dirawat secara personal sehingga akar kuat dan daun segar saat sampai di tangan Anda.</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-stone-200">
            <h3 class="font-bold text-lg text-emerald-900 mb-2">Sistem Made by Order</h3>
            <p class="text-sm text-stone-600">Untuk rangkaian khusus dan hampers, tanaman disiapkan sesuai permintaan agar selalu dalam kondisi prima.</p>
        </div>
        <div class="bg-white p-6 rounded-xl border border-stone-200">
            <h3 class="font-bold text-lg text-emerald-900 mb-2">Pesan Praktis via WhatsApp</h3>
            <p class="text-sm text-stone-600">Konsultasi pemilihan tanaman langsung dengan pemilik, lalu pilih layanan ambil di lokasi atau pengantaran.</p>
        </div>
    </div>
</section>

<!-- Produk Unggulan -->
<section class="max-w-6xl mx-auto px-4 py-8">
    <div class="flex justify-between items-end mb-8">
        <div>
            <h2 class="text-2xl font-bold text-stone-900">Koleksi Pilihan</h2>
            <p class="text-sm text-stone-500 mt-1">Tanaman favorit pelanggan Victory Garden</p>
        </div>
        <a href="katalog.php" class="text-sm font-semibold text-emerald-700 hover:underline">Lihat Semua &rarr;</a>
    </div>

    <div class="grid md:grid-cols-3 gap-6">
        <?php while ($row = mysqli_fetch_assoc($featured)): ?>
        <div class="bg-white rounded-xl border border-stone-200 overflow-hidden hover:shadow-md transition flex flex-col">
            <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_tanaman']) ?>" class="h-56 w-full object-cover">
            <div class="p-5 flex-grow flex flex-col justify-between">
                <div>
                    <span class="text-xs font-medium text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md">
                        <?= htmlspecialchars($row['nama_kategori']) ?>
                    </span>
                    <h3 class="font-bold text-lg text-stone-900 mt-2"><?= htmlspecialchars($row['nama_tanaman']) ?></h3>
                    <p class="text-emerald-800 font-bold mt-1">Rp <?= number_format($row['harga'], 0, ',', '.') ?></p>
                </div>
                <a href="detail-produk.php?id=<?= $row['id'] ?>" class="mt-4 block text-center bg-stone-100 hover:bg-emerald-700 hover:text-white text-stone-800 font-medium py-2 rounded-lg text-sm transition">
                    Lihat Detail
                </a>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'config/database.php';
include 'includes/header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$result = mysqli_query($conn, "SELECT p.*, c.nama_kategori FROM products p JOIN categories c ON p.category_id = c.id WHERE p.id = $id");
$product = mysqli_fetch_assoc($result);

if (!$product) {
    echo "<div class='max-w-4xl mx-auto px-4 py-20 text-center'><h2 class='text-2xl font-bold'>Produk tidak ditemukan.</h2><a href='katalog.php' class='text-emerald-700 underline mt-4 inline-block'>Kembali ke Katalog</a></div>";
    include 'includes/footer.php';
    exit;
}

$pesan_wa = "Halo Victory Garden, saya tertarik memesan tanaman *" . $product['nama_tanaman'] . "* (Harga: Rp " . number_format($product['harga'], 0, ',', '.') . "). Apakah masih tersedia?";
$link_wa  = "https://wa.me/" . WA_NUMBER . "?text=" . urlencode($pesan_wa);
?>

<section class="max-w-5xl mx-auto px-4 py-12">
    <a href="katalog.php" class="text-sm text-stone-500 hover:text-emerald-700 mb-6 inline-block">&larr; Kembali ke Katalog</a>

    <div class="bg-white rounded-2xl border border-stone-200 p-6 md:p-8 grid md:grid-cols-2 gap-8">
        <div>
            <img src="<?= htmlspecialchars($product['gambar']) ?>" alt="<?= htmlspecialchars($product['nama_tanaman']) ?>" class="w-full h-96 object-cover rounded-xl">
        </div>
        <div class="flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <span class="text-xs font-semibold bg-emerald-50 text-emerald-700 px-3 py-1 rounded-full">
                        <?= htmlspecialchars($product['nama_kategori']) ?>
                    </span>
                    <span class="text-xs font-semibold px-3 py-1 rounded-full <?= $product['status_stok'] == 'Tersedia' ? 'bg-stone-100 text-stone-700' : 'bg-amber-100 text-amber-800' ?>">
                        <?= htmlspecialchars($product['status_stok']) ?>
                    </span>
                </div>

                <h1 class="text-3xl font-bold text-stone-900"><?= htmlspecialchars($product['nama_tanaman']) ?></h1>
                <p class="text-2xl font-bold text-emerald-800 mt-2">Rp <?= number_format($product['harga'], 0, ',', '.') ?></p>

                <div class="mt-6 space-y-4 text-sm text-stone-600 border-t border-stone-100 pt-4">
                    <div>
                        <h3 class="font-bold text-stone-900 mb-1">Deskripsi Tanaman</h3>
                        <p class="leading-relaxed"><?= nl2br(htmlspecialchars($product['deskripsi'])) ?></p>
                    </div>
                    <div>
                        <h3 class="font-bold text-stone-900 mb-1">Panduan Perawatan</h3>
                        <p class="leading-relaxed"><?= nl2br(htmlspecialchars($product['perawatan'])) ?></p>
                    </div>
                    <div>
                        <h3 class="font-bold text-stone-900 mb-1">Spesifikasi Pot</h3>
                        <p><?= htmlspecialchars($product['ukuran_pot']) ?></p>
                    </div>
                </div>
            </div>

            <div class="mt-8 pt-6 border-t border-stone-200">
                <a href="<?= $link_wa ?>" target="_blank" class="w-full block text-center bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3.5 rounded-xl transition shadow-sm">
                    Pesan Sekarang via WhatsApp
                </a>
                <p class="text-xs text-stone-400 text-center mt-2">Tersedia opsi ambil di lokasi (Tegalrejo) atau pengantaran area Salatiga.</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
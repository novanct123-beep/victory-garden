<?php
require_once 'config/database.php';
include 'includes/header.php';

$cat_filter = isset($_GET['kategori']) ? (int)$_GET['kategori'] : 0;
$search     = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$categories = mysqli_query($conn, "SELECT * FROM categories");

$query = "SELECT p.*, c.nama_kategori FROM products p JOIN categories c ON p.category_id = c.id WHERE 1=1";
if ($cat_filter > 0) {
    $query .= " AND p.category_id = $cat_filter";
}
if ($search !== '') {
    $safe_search = mysqli_real_escape_string($conn, $search);
    $query .= " AND (p.nama_tanaman LIKE '%$safe_search%' OR p.deskripsi LIKE '%$safe_search%')";
}
$query .= " ORDER BY p.id DESC";
$products = mysqli_query($conn, $query);
?>

<section class="max-w-6xl mx-auto px-4 py-12">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-stone-900">Katalog Tanaman</h1>
        <p class="text-stone-500 text-sm mt-1">Temukan tanaman hias yang sesuai dengan karakter ruangan Anda.</p>
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white p-4 rounded-xl border border-stone-200 mb-8 flex flex-col md:flex-row gap-4 justify-between items-center">
        <div class="flex flex-wrap gap-2">
            <a href="katalog.php" class="px-4 py-2 rounded-lg text-sm font-medium <?= $cat_filter == 0 ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' ?>">
                Semua
            </a>
            <?php while ($cat = mysqli_fetch_assoc($categories)): ?>
                <a href="katalog.php?kategori=<?= $cat['id'] ?>" class="px-4 py-2 rounded-lg text-sm font-medium <?= $cat_filter == $cat['id'] ? 'bg-emerald-700 text-white' : 'bg-stone-100 text-stone-700 hover:bg-stone-200' ?>">
                    <?= htmlspecialchars($cat['nama_kategori']) ?>
                </a>
            <?php endwhile; ?>
        </div>

        <form method="GET" action="katalog.php" class="flex w-full md:w-auto gap-2">
            <?php if ($cat_filter > 0): ?>
                <input type="hidden" name="kategori" value="<?= $cat_filter ?>">
            <?php endif; ?>
            <input type="text" name="cari" value="<?= htmlspecialchars($search) ?>" placeholder="Cari nama tanaman..." class="border border-stone-300 rounded-lg px-3 py-2 text-sm w-full md:w-64 focus:outline-none focus:border-emerald-700">
            <button type="submit" class="bg-emerald-700 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-800">Cari</button>
        </form>
    </div>

    <!-- Grid Produk -->
    <?php if (mysqli_num_rows($products) > 0): ?>
        <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php while ($item = mysqli_fetch_assoc($products)): ?>
            <div class="bg-white rounded-xl border border-stone-200 overflow-hidden flex flex-col hover:shadow-md transition">
                <div class="relative">
                    <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama_tanaman']) ?>" class="h-56 w-full object-cover">
                    <span class="absolute top-3 right-3 text-xs font-semibold px-2.5 py-1 rounded-full <?= $item['status_stok'] == 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' ?>">
                        <?= htmlspecialchars($item['status_stok']) ?>
                    </span>
                </div>
                <div class="p-5 flex-grow flex flex-col justify-between">
                    <div>
                        <p class="text-xs text-stone-400"><?= htmlspecialchars($item['nama_kategori']) ?></p>
                        <h3 class="font-bold text-lg text-stone-900 mt-1"><?= htmlspecialchars($item['nama_tanaman']) ?></h3>
                        <p class="text-sm text-stone-500 mt-2 line-clamp-2"><?= htmlspecialchars($item['deskripsi']) ?></p>
                    </div>
                    <div class="mt-4 pt-4 border-t border-stone-100 flex items-center justify-between">
                        <span class="font-bold text-emerald-800">Rp <?= number_format($item['harga'], 0, ',', '.') ?></span>
                        <a href="detail-produk.php?id=<?= $item['id'] ?>" class="text-sm font-semibold text-emerald-700 hover:underline">Detail & Pesan &rarr;</a>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <div class="text-center py-16 bg-white rounded-xl border border-stone-200">
            <p class="text-stone-500">Tanaman tidak ditemukan untuk pencarian tersebut.</p>
            <a href="katalog.php" class="inline-block mt-3 text-emerald-700 font-semibold text-sm hover:underline">Reset Filter</a>
        </div>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
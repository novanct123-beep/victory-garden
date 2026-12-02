<?php
require_once 'config/database.php';

$pesan = '';
$tipe_pesan = '';

function uploadFotoProduk(array $file, string &$pesan, string &$tipe_pesan): ?string
{
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $original_name = $file['name'];
    $tmp_name = $file['tmp_name'];
    $file_error = $file['error'];
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));

    if ($file_error === UPLOAD_ERR_OK && in_array($ext, $allowed_ext, true)) {
        $folder_tujuan = __DIR__ . '/images/';
        if (!is_dir($folder_tujuan)) {
            mkdir($folder_tujuan, 0777, true);
        }
        $nama_file_baru = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $original_name);
        if (move_uploaded_file($tmp_name, $folder_tujuan . $nama_file_baru)) {
            return 'images/' . $nama_file_baru;
        }
        $pesan = 'Gagal memindahkan file foto ke folder images.';
        $tipe_pesan = 'error';
        return null;
    }

    $pesan = 'Format foto harus JPG, JPEG, PNG, atau WEBP.';
    $tipe_pesan = 'error';
    return null;
}

$categories_result = mysqli_query($conn, "SELECT * FROM categories ORDER BY nama_kategori ASC");
$category_list = [];
while ($cat = mysqli_fetch_assoc($categories_result)) {
    $category_list[] = $cat;
}

// Proses Tambah Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah_produk'])) {
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $status_stok = ($_POST['status_stok'] ?? 'Tersedia') === 'Habis' ? 'Habis' : 'Tersedia';
    $ukuran_pot = trim($_POST['ukuran_pot'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $perawatan = trim($_POST['perawatan'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $gambar_path = trim($_POST['gambar_manual'] ?? '');

    // Jika ada file foto yang diupload
    if (!empty($_FILES['foto_file']['name'])) {
        $uploaded_path = uploadFotoProduk($_FILES['foto_file'], $pesan, $tipe_pesan);
        if ($uploaded_path !== null) {
            $gambar_path = $uploaded_path;
        }
    }

    if ($pesan === '') {
        if ($category_id <= 0 || $nama_tanaman === '' || $harga <= 0) {
            $pesan = 'Kategori, nama produk, dan harga wajib diisi dengan benar.';
            $tipe_pesan = 'error';
        } else {
            if ($gambar_path === '') {
                $gambar_path = 'images/1.jpeg';
            }

            $stmt = mysqli_prepare(
                $conn,
                "INSERT INTO products (category_id, nama_tanaman, harga, status_stok, deskripsi, perawatan, ukuran_pot, gambar, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "isisssssi",
                $category_id,
                $nama_tanaman,
                $harga,
                $status_stok,
                $deskripsi,
                $perawatan,
                $ukuran_pot,
                $gambar_path,
                $is_featured
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: kelola-produk.php?status=ditambah");
                exit;
            } else {
                $pesan = 'Gagal menyimpan produk: ' . mysqli_error($conn);
                $tipe_pesan = 'error';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

// Proses Update Produk
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_produk'])) {
    $product_id = (int) ($_POST['product_id'] ?? 0);
    $category_id = (int) ($_POST['category_id'] ?? 0);
    $nama_tanaman = trim($_POST['nama_tanaman'] ?? '');
    $harga = (int) ($_POST['harga'] ?? 0);
    $status_stok = ($_POST['status_stok'] ?? 'Tersedia') === 'Habis' ? 'Habis' : 'Tersedia';
    $ukuran_pot = trim($_POST['ukuran_pot'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $perawatan = trim($_POST['perawatan'] ?? '');
    $is_featured = isset($_POST['is_featured']) ? 1 : 0;
    $gambar_path = trim($_POST['gambar_manual'] ?? '');

    if (!empty($_FILES['foto_file']['name'])) {
        $uploaded_path = uploadFotoProduk($_FILES['foto_file'], $pesan, $tipe_pesan);
        if ($uploaded_path !== null) {
            $gambar_path = $uploaded_path;
        }
    }

    if ($pesan === '') {
        if ($product_id <= 0 || $category_id <= 0 || $nama_tanaman === '' || $harga <= 0) {
            $pesan = 'Data produk tidak valid. Kategori, nama produk, dan harga wajib diisi dengan benar.';
            $tipe_pesan = 'error';
        } else {
            if ($gambar_path === '') {
                $stmt_img = mysqli_prepare($conn, "SELECT gambar FROM products WHERE id = ?");
                mysqli_stmt_bind_param($stmt_img, "i", $product_id);
                mysqli_stmt_execute($stmt_img);
                $res_img = mysqli_stmt_get_result($stmt_img);
                $existing = mysqli_fetch_assoc($res_img);
                mysqli_stmt_close($stmt_img);
                $gambar_path = !empty($existing['gambar']) ? $existing['gambar'] : 'images/1.jpeg';
            }

            $stmt = mysqli_prepare(
                $conn,
                "UPDATE products SET category_id = ?, nama_tanaman = ?, harga = ?, status_stok = ?, deskripsi = ?, perawatan = ?, ukuran_pot = ?, gambar = ?, is_featured = ? WHERE id = ?"
            );
            mysqli_stmt_bind_param(
                $stmt,
                "isisssssii",
                $category_id,
                $nama_tanaman,
                $harga,
                $status_stok,
                $deskripsi,
                $perawatan,
                $ukuran_pot,
                $gambar_path,
                $is_featured,
                $product_id
            );

            if (mysqli_stmt_execute($stmt)) {
                header("Location: kelola-produk.php?status=diupdate");
                exit;
            } else {
                $pesan = 'Gagal memperbarui produk: ' . mysqli_error($conn);
                $tipe_pesan = 'error';
            }
            mysqli_stmt_close($stmt);
        }
    }
}

if (isset($_GET['status'])) {
    if ($_GET['status'] === 'ditambah') {
        $pesan = 'Produk baru berhasil ditambahkan ke database.';
        $tipe_pesan = 'sukses';
    } elseif ($_GET['status'] === 'diupdate') {
        $pesan = 'Data produk berhasil diperbarui.';
        $tipe_pesan = 'sukses';
    } elseif ($_GET['status'] === 'dihapus') {
        $pesan = 'Produk berhasil dihapus dari database.';
        $tipe_pesan = 'sukses';
    }
}

$products = mysqli_query(
    $conn,
    "SELECT p.*, c.nama_kategori FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC"
);

include 'includes/header.php';
?>

<main class="max-w-6xl mx-auto px-4 py-10">
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-stone-900">Kelola Produk Victory Garden</h1>
        <p class="text-sm text-stone-600 mt-1">Tambah tanaman atau perlengkapan baru, perbarui detail produk, serta hapus data yang sudah tidak dipakai.</p>
    </div>

    <?php if ($pesan !== ''): ?>
        <div class="mb-6 p-4 rounded-xl border <?= $tipe_pesan === 'sukses' ? 'bg-emerald-50 border-emerald-200 text-emerald-800' : 'bg-red-50 border-red-200 text-red-800' ?>">
            <?= htmlspecialchars($pesan) ?>
        </div>
    <?php endif; ?>

    <div class="grid lg:grid-cols-3 gap-8 items-start">
        <!-- Form Tambah Produk -->
        <section class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm lg:col-span-1">
            <h2 class="text-xl font-bold text-stone-900 mb-4">Tambah Produk Baru</h2>
            <form method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                    <select name="category_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($category_list as $cat): ?>
                            <option value="<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nama Tanaman / Produk</label>
                    <input type="text" name="nama_tanaman" required placeholder="Contoh: Bibit Ciplukan" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                        <input type="number" name="harga" min="1000" step="500" required placeholder="15000" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-stone-700 mb-1">Status Stok</label>
                        <select name="status_stok" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                            <option value="Tersedia">Tersedia</option>
                            <option value="Habis">Habis</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Ukuran Pot / Kemasan</label>
                    <input type="text" name="ukuran_pot" placeholder="Contoh: Polybag 15 cm" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Upload Foto (Masuk ke folder images/)</label>
                    <input type="file" name="foto_file" accept=".jpg,.jpeg,.png,.webp" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-stone-50">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Atau Path Foto Manual (Opsional)</label>
                    <input type="text" name="gambar_manual" placeholder="Contoh: images/9.jpg" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" placeholder="Deskripsi singkat produk..." class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600"></textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Panduan Perawatan</label>
                    <textarea name="perawatan" rows="2" placeholder="Penyiraman, cahaya matahari, dll..." class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600"></textarea>
                </div>

                <label class="flex items-center gap-2 text-sm text-stone-700">
                    <input type="checkbox" name="is_featured" value="1" class="rounded border-stone-300 text-emerald-700">
                    Tampilkan di Koleksi Pilihan (Beranda)
                </label>

                <button type="submit" name="tambah_produk" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-2.5 px-4 rounded-lg transition">
                    Simpan Produk
                </button>
            </form>
        </section>

        <!-- Daftar Produk + Update & Hapus -->
        <section class="bg-white p-6 rounded-2xl border border-stone-200 shadow-sm lg:col-span-2 overflow-x-auto">
            <h2 class="text-xl font-bold text-stone-900 mb-4">Daftar Produk Tersimpan</h2>
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-stone-200 text-stone-600">
                        <th class="py-3 pr-3">Foto</th>
                        <th class="py-3 px-3">Nama Produk</th>
                        <th class="py-3 px-3">Kategori</th>
                        <th class="py-3 px-3">Harga</th>
                        <th class="py-3 px-3">Stok</th>
                        <th class="py-3 pl-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    <?php while ($row = mysqli_fetch_assoc($products)): ?>
                        <?php
                        $product_data = htmlspecialchars(
                            json_encode([
                                'id' => (int) $row['id'],
                                'category_id' => (int) $row['category_id'],
                                'nama_tanaman' => $row['nama_tanaman'] ?? '',
                                'harga' => (int) $row['harga'],
                                'status_stok' => $row['status_stok'] ?? 'Tersedia',
                                'ukuran_pot' => $row['ukuran_pot'] ?? '',
                                'gambar' => $row['gambar'] ?? '',
                                'deskripsi' => $row['deskripsi'] ?? '',
                                'perawatan' => $row['perawatan'] ?? '',
                                'is_featured' => (int) ($row['is_featured'] ?? 0),
                            ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP),
                            ENT_QUOTES,
                            'UTF-8'
                        );
                        ?>
                        <tr>
                            <td class="py-3 pr-3">
                                <img src="<?= htmlspecialchars($row['gambar']) ?>" alt="<?= htmlspecialchars($row['nama_tanaman']) ?>" class="w-16 h-14 object-cover rounded-lg border border-stone-200">
                            </td>
                            <td class="py-3 px-3 font-semibold text-stone-900"><?= htmlspecialchars($row['nama_tanaman']) ?></td>
                            <td class="py-3 px-3 text-stone-600"><?= htmlspecialchars($row['nama_kategori'] ?? '-') ?></td>
                            <td class="py-3 px-3 font-medium text-emerald-800">Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?></td>
                            <td class="py-3 px-3">
                                <span class="px-2.5 py-1 rounded-full text-xs font-medium <?= $row['status_stok'] === 'Tersedia' ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-700' ?>">
                                    <?= htmlspecialchars($row['status_stok']) ?>
                                </span>
                            </td>
                            <td class="py-3 pl-3 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <button type="button" onclick="openEditModal(this)" data-product="<?= $product_data ?>" class="bg-amber-500 hover:bg-amber-600 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition cursor-pointer">
                                        Update
                                    </button>
                                    <a href="hapus-produk.php?id=<?= (int) $row['id'] ?>" onclick="return confirm('Yakin ingin menghapus produk <?= htmlspecialchars(addslashes($row['nama_tanaman'])) ?>?')" class="inline-block bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 rounded-lg transition">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </section>
    </div>
</main>

<!-- Pop-up Modal Update Produk -->
<div id="editModal" class="fixed inset-0 z-[60] hidden items-center justify-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="editModalTitle">
    <div class="bg-white rounded-2xl border border-stone-200 shadow-xl w-full max-w-lg max-h-[90vh] overflow-y-auto p-6 relative">
        <div class="flex items-center justify-between border-b border-stone-200 pb-3 mb-4">
            <h2 id="editModalTitle" class="text-xl font-bold text-stone-900">Update Produk</h2>
            <button type="button" onclick="closeEditModal()" class="text-stone-400 hover:text-stone-700 text-2xl leading-none font-bold px-1 cursor-pointer" aria-label="Tutup">&times;</button>
        </div>

        <form method="POST" enctype="multipart/form-data" class="space-y-4">
            <input type="hidden" name="product_id" id="edit_product_id">

            <div class="flex items-center gap-4 p-3 bg-stone-50 rounded-xl border border-stone-200">
                <img id="edit_preview_img" src="" alt="Preview Foto Produk" class="w-16 h-16 object-cover rounded-lg border border-stone-200 bg-white shrink-0">
                <div class="text-xs text-stone-600">
                    <p class="font-semibold text-stone-800">Foto Saat Ini</p>
                    <p>Upload foto baru di bawah jika ingin mengganti foto, atau biarkan untuk tetap memakai foto ini.</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Kategori</label>
                <select name="category_id" id="edit_category_id" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($category_list as $cat): ?>
                        <option value="<?= (int) $cat['id'] ?>"><?= htmlspecialchars($cat['nama_kategori']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Nama Tanaman / Produk</label>
                <input type="text" name="nama_tanaman" id="edit_nama_tanaman" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Harga (Rp)</label>
                    <input type="number" name="harga" id="edit_harga" min="1000" step="500" required class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Status Stok</label>
                    <select name="status_stok" id="edit_status_stok" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Ukuran Pot / Kemasan</label>
                <input type="text" name="ukuran_pot" id="edit_ukuran_pot" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Upload Foto Baru (Opsional)</label>
                <input type="file" name="foto_file" id="edit_foto_file" accept=".jpg,.jpeg,.png,.webp" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm bg-stone-50">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Atau Path Foto Manual</label>
                <input type="text" name="gambar_manual" id="edit_gambar_manual" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600">
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Deskripsi</label>
                <textarea name="deskripsi" id="edit_deskripsi" rows="3" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600"></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-stone-700 mb-1">Panduan Perawatan</label>
                <textarea name="perawatan" id="edit_perawatan" rows="2" class="w-full border border-stone-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-emerald-600"></textarea>
            </div>

            <label class="flex items-center gap-2 text-sm text-stone-700">
                <input type="checkbox" name="is_featured" id="edit_is_featured" value="1" class="rounded border-stone-300 text-emerald-700">
                Tampilkan di Koleksi Pilihan (Beranda)
            </label>

            <div class="flex items-center justify-end gap-3 pt-2 border-t border-stone-200">
                <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-stone-700 bg-stone-100 hover:bg-stone-200 rounded-lg transition cursor-pointer">
                    Batal
                </button>
                <button type="submit" name="update_produk" class="px-4 py-2 text-sm font-semibold text-white bg-emerald-700 hover:bg-emerald-800 rounded-lg transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
const editModal = document.getElementById('editModal');
const editFotoInput = document.getElementById('edit_foto_file');
const editPreviewImg = document.getElementById('edit_preview_img');

function openEditModal(button) {
    const product = JSON.parse(button.getAttribute('data-product'));

    document.getElementById('edit_product_id').value = product.id || '';
    document.getElementById('edit_category_id').value = product.category_id || '';
    document.getElementById('edit_nama_tanaman').value = product.nama_tanaman || '';
    document.getElementById('edit_harga').value = product.harga || '';
    document.getElementById('edit_status_stok').value = product.status_stok || 'Tersedia';
    document.getElementById('edit_ukuran_pot').value = product.ukuran_pot || '';
    document.getElementById('edit_gambar_manual').value = product.gambar || '';
    document.getElementById('edit_deskripsi').value = product.deskripsi || '';
    document.getElementById('edit_perawatan').value = product.perawatan || '';
    document.getElementById('edit_is_featured').checked = Number(product.is_featured) === 1;

    editFotoInput.value = '';
    editPreviewImg.src = product.gambar || 'images/1.jpeg';

    editModal.classList.remove('hidden');
    editModal.classList.add('flex');
    document.body.classList.add('overflow-hidden');
}

function closeEditModal() {
    editModal.classList.add('hidden');
    editModal.classList.remove('flex');
    document.body.classList.remove('overflow-hidden');
}

editFotoInput.addEventListener('change', function () {
    if (this.files && this.files[0]) {
        editPreviewImg.src = URL.createObjectURL(this.files[0]);
    }
});

editModal.addEventListener('click', function (event) {
    if (event.target === editModal) {
        closeEditModal();
    }
});

document.addEventListener('keydown', function (event) {
    if (event.key === 'Escape' && !editModal.classList.contains('hidden')) {
        closeEditModal();
    }
});
</script>

<?php include 'includes/footer.php'; ?>
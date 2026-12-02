<?php
require_once 'config/database.php';
include 'includes/header.php';

$success_msg = "";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $wa    = mysqli_real_escape_string($conn, trim($_POST['whatsapp']));
    $pesan = mysqli_real_escape_string($conn, trim($_POST['pesan']));

    if ($nama && $wa && $pesan) {
        $sql = "INSERT INTO inquiries (nama_pengirim, no_whatsapp, pesan) VALUES ('$nama', '$wa', '$pesan')";
        if (mysqli_query($conn, $sql)) {
            $success_msg = "Terima kasih, pesan Anda telah tersimpan. Kami akan segera menghubungi Anda via WhatsApp.";
        }
    }
}
?>

<section class="max-w-5xl mx-auto px-4 py-14">
    <div class="text-center max-w-xl mx-auto mb-12">
        <h1 class="text-3xl font-bold text-stone-900">Hubungi Victory Garden</h1>
        <p class="text-sm text-stone-500 mt-2">Punya pertanyaan seputar stok tanaman, perawatan, atau pesanan khusus? Kirimkan pesan kepada kami.</p>
    </div>

    <div class="grid md:grid-cols-2 gap-8">
        <!-- Form Kontak (Tersimpan ke tabel inquiries) -->
        <div class="bg-white p-6 md:p-8 rounded-2xl border border-stone-200">
            <h2 class="text-xl font-bold text-stone-900 mb-4">Kirim Pertanyaan</h2>

            <?php if ($success_msg): ?>
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm p-4 rounded-lg mb-4">
                    <?= $success_msg ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="kontak.php" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" required class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-700">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Nomor WhatsApp</label>
                    <input type="text" name="whatsapp" placeholder="0812..." required class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-700">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 mb-1">Pesan / Kebutuhan Tanaman</label>
                    <textarea name="pesan" rows="4" required class="w-full border border-stone-300 rounded-lg px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-700"></textarea>
                </div>
                <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white font-semibold py-3 rounded-lg text-sm transition">
                    Kirim Pesan
                </button>
            </form>
        </div>

        <!-- Informasi Lokasi -->
        <div class="bg-white p-6 md:p-8 rounded-2xl border border-stone-200 flex flex-col justify-between">
            <div>
                <h2 class="text-xl font-bold text-stone-900 mb-4">Informasi Lokasi & Jam Operasional</h2>
                <div class="space-y-4 text-sm text-stone-600">
                    <div>
                        <span class="block font-bold text-stone-900">Alamat Kebun / Pickup</span>
                        <p>Tegalrejo, Kec. Argomulyo, Kota Salatiga, Jawa Tengah</p>
                    </div>
                    <div>
                        <span class="block font-bold text-stone-900">Jam Kunjungan</span>
                        <p>Senin – Sabtu: 08.00 – 17.00 WIB (Konfirmasi via WhatsApp sebelum datang)</p>
                    </div>
                    <div>
                        <span class="block font-bold text-stone-900">Pengiriman</span>
                        <p>Tersedia layanan ambil langsung di tempat (Pickup) atau pengantaran kurir lokal area Salatiga.</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-6 border-t border-stone-100">
                <a href="https://wa.me/<?= WA_NUMBER ?>" target="_blank" class="block text-center border border-emerald-700 text-emerald-700 hover:bg-emerald-50 font-semibold py-2.5 rounded-lg text-sm transition">
                    Chat Langsung via WhatsApp
                </a>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
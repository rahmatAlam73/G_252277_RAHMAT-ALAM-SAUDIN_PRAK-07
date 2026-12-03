<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Daftar Kategori";
$kategoriTerpilih = -1;   // -1 = tidak ada kategori yang disorot di sidebar
$kunci = "";
$pesan = "";

$kategori = [];
$daftar = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $daftar = ambilJumlahPerKategori($koneksi);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Daftar kategori gagal dimuat: " . $e->getMessage());
    $pesan = "Daftar kategori gagal dimuat. Coba lagi beberapa saat.";
}

$totalJudul = array_sum(array_column($daftar, "jumlah_judul"));
$totalStok  = array_sum(array_column($daftar, "total_stok"));

require __DIR__ . "/partials/header.php";
?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">
                Menampilkan <?= count($daftar) ?> kategori beserta jumlah buku di dalamnya.
            </p>

            <?php if ($pesan !== ""): ?>
                <p class="pesan-error"><?= $pesan ?></p>
            <?php elseif (count($daftar) === 0): ?>
                <p class="ringkas">Belum ada kategori.</p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Jumlah buku per kategori</caption>
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Kategori</th>
                            <th scope="col" class="angka">Jumlah judul</th>
                            <th scope="col" class="angka">Total stok</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($daftar as $i => $k): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= htmlspecialchars($k["nama"]) ?></td>
                                <td class="angka"><?= (int) $k["jumlah_judul"] ?></td>
                                <td class="angka"><?= (int) $k["total_stok"] ?></td>
                                <td>
                                    <a href="index.php?kategori=<?= (int) $k["id"] ?>">Lihat buku</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="2">Total</td>
                            <td class="angka"><?= $totalJudul ?></td>
                            <td class="angka"><?= $totalStok ?></td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            <?php endif; ?>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>
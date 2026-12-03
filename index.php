<?php
require __DIR__ . "/auth.php";
require __DIR__ . "/koneksi.php";
require __DIR__ . "/fungsi.php";

$judulHalaman = "Katalog Buku";
$kategoriTerpilih = (int) ($_GET["kategori"] ?? 0);
$kunci = trim($_GET["cari"] ?? "");
$pilihanUrut = [
    "judul" => "Judul (A-Z)",
    "tahun" => "Tahun terbaru",
    "stok"  => "Stok tersedikit",];
    $urut = $_GET["urut"] ?? "judul";
    if (!array_key_exists($urut, $pilihanUrut)) {
        $urut = "judul";}
$pesan = "";

$kategori = [];
$buku = [];
$ringkas = ["judul" => 0, "stok" => 0];

try {
    $kategori = ambilKategori($koneksi);
    $buku = ambilBuku($koneksi, $kategoriTerpilih, $kunci, $urut);
    $ringkas = ambilRingkasan($koneksi);
} catch (mysqli_sql_exception $e) {
    error_log("Katalog gagal dimuat: " . $e->getMessage());
    $pesan = "Katalog buku gagal dimuat. Coba lagi beberapa saat.";
}

require __DIR__ . "/partials/header.php";

?>
        <main class="konten">
            <h1><?= $judulHalaman ?></h1>
            <p class="ringkas">
                Menampilkan <?= count($buku) ?> judul
                <?php if ($kategoriTerpilih > 0 &&
                    isset($kategori[$kategoriTerpilih])): ?>
                    pada kategori <?= htmlspecialchars($kategori[$kategoriTerpilih]) ?>
                <?php else: ?>
                    dari seluruh kategori
                <?php endif; ?>
                <form method="get" action="index.php" class="form-urut">
                    <?php if ($kategoriTerpilih > 0): ?>
                        <input type="hidden" name="kategori" value="<?= $kategoriTerpilih ?>">
                        <?php endif; ?>
                        <?php if ($kunci !== ""): ?>
                            <input type="hidden" name="cari" value="<?= htmlspecialchars($kunci) ?>">
                            <?php endif; ?>
                            <label for="urut">Urutkan:</label>
                            <select id="urut" name="urut">
                                <?php foreach ($pilihanUrut as $nilai => $label): ?>
                                    <option value="<?= $nilai ?>" <?= $urut === $nilai ? "selected" : "" ?>>
                                        <?= $label ?></option>
                                        <?php endforeach; ?>
                                    </select> <button type="submit">Terapkan</button> </form>
            </p>

            <?php if ($pesan !== ""): ?>
                <p class="pesan-error"><?= $pesan ?></p>
            <?php elseif (count($buku) === 0): ?>
                <p class="ringkas">Belum ada buku pada kategori ini.</p>
            <?php else: ?>
                <table class="tabel-data">
                    <caption>Koleksi <?= NAMA_APLIKASI ?></caption>
                    <thead>
                        <tr>
                            <th scope="col">Judul</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Kategori</th>
                            <th scope="col">Tahun</th>
                            <th scope="col">Rak</th>
                            <th scope="col">Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($buku as $b): ?>
                            <tr>
                                <td class="judul-buku"><?= htmlspecialchars($b["judul"]) ?></td>
                                <td><?= htmlspecialchars($b["penulis"]) ?></td>
                                <td><?= htmlspecialchars($b["kategori"]) ?></td>
                                <td><?= $b["tahun"] ?></td>
                                <td><?= htmlspecialchars($b["rak"]) ?></td>
                                <td><?= $b["stok"] ?> &middot; <?= labelStok((int) $b["stok"]) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </main>
        </main>

<?php require __DIR__ . "/partials/sidebar.php"; ?>
<?php require __DIR__ . "/partials/footer.php"; ?>


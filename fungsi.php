<?php
function ambilKategori(mysqli $koneksi): array
{
    $hasil = mysqli_query($koneksi, "SELECT id, nama FROM kategori ORDER BY nama");

    $daftar = [];
    while ($baris = mysqli_fetch_assoc($hasil)) {
        $daftar[$baris["id"]] = $baris["nama"];
    }

    return $daftar;
}

function ambilBuku(
    mysqli $koneksi,
    int $kategoriId,
    string $kunci,
    string $urut = "judul"
): array {
    $urutan = [
        "judul" => "b.judul ASC",
        "tahun" => "b.tahun DESC, b.judul ASC",
        "stok"  => "b.stok ASC, b.judul ASC",
    ];
    $orderBy = $urutan[$urut] ?? $urutan["judul"];

    $sql = "SELECT b.id, b.judul, b.penulis, b.tahun, b.stok, b.rak,
                   k.nama AS kategori
            FROM buku b
            JOIN kategori k ON b.kategori_id = k.id
            WHERE (? = 0 OR b.kategori_id = ?)
              AND (b.judul LIKE ? OR b.penulis LIKE ?)
            ORDER BY $orderBy";

    $stmt = mysqli_prepare($koneksi, $sql);
    $like = "%" . $kunci . "%";
    mysqli_stmt_bind_param($stmt, "iiss", $kategoriId, $kategoriId, $like, $like);
    mysqli_stmt_execute($stmt);
    $hasil = mysqli_stmt_get_result($stmt);
    $baris = mysqli_fetch_all($hasil, MYSQLI_ASSOC);
    mysqli_stmt_close($stmt);

    return $baris;
}

function ambilRingkasan(mysqli $koneksi): array
{
    $hasil = mysqli_query(
        $koneksi,
        "SELECT COUNT(*) AS judul, COALESCE(SUM(stok), 0) AS stok FROM buku"
    );

    return mysqli_fetch_assoc($hasil);
}

function labelStok(int $stok): string
{
    if ($stok <= 0) {
        return "Habis";
    }
    if ($stok <= 2) {
        return "Menipis";
    }
    return "Tersedia";
}

function tanggalServer(): string
{
    return date("d-m-Y H:i");
}

function ambilJumlahPerKategori(mysqli $koneksi): array
{
    $sql = "SELECT k.id, k.nama,
                   COUNT(b.id) AS jumlah_judul,
                   COALESCE(SUM(b.stok), 0) AS total_stok
            FROM kategori k
            LEFT JOIN buku b ON b.kategori_id = k.id
            GROUP BY k.id, k.nama
            ORDER BY k.nama";

    $hasil = mysqli_query($koneksi, $sql);
    return mysqli_fetch_all($hasil, MYSQLI_ASSOC);
}

?>
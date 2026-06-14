<?php
include 'koneksi.php';

$judul = FILTER_INPUT(INPUT_POST, 'judul');
$penulis = FILTER_INPUT(INPUT_POST, 'penulis');
$penerbit = FILTER_INPUT(INPUT_POST, 'penerbit');
$tahun_terbit = FILTER_INPUT(INPUT_POST, 'tahun_terbit');
$stok = FILTER_INPUT(INPUT_POST, 'stok');
$simpan = FILTER_INPUT(INPUT_POST, 'simpan');

if ($simpan) {
    //echo "<p>Nama: ".$firstname."</p>";
    //echo "<p>Email: ".$email."</p>";

    try {
        $sql = "INSERT INTO buku (judul, penulis, penerbit, tahun_terbit, stok) VALUES (:judul, :penulis, :penerbit, :tahun_terbit, :stok)";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            'judul' => $judul,
            'penulis' => $penulis,
            'penerbit' => $penerbit,
            'tahun_terbit' => $tahun_terbit,
            'stok' => $stok
        ]);
        $msg = "New record created successfully";
    } catch (PDOException $e) {
        $msg = $sql . "<br>" . $e->getMessage();
    }
    $conn = null;
    header("location:Tugas1_2572044.php?msg=" . $msg);
    exit;
}

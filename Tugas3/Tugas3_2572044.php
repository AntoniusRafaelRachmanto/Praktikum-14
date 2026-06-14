<!-- 2572044 - Antonius Rafael Rachmanto -->
<?php
include 'koneksi.php';

$error_msg = "";
$success_msg = "";

if (isset($_POST['kirim'])) {
    $nama = $_POST['nama'];
    $asal = $_POST['asal'];
    $komentar = $_POST['komentar'];

    if (empty($nama) || empty($asal) || empty($komentar)) {
        $error_msg = "Semua field wajib diisi!";
    } else {
        try {
            $sql = "INSERT INTO buku_tamu (nama, asal, komentar) VALUES (:nama, :asal, :komentar)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                'nama' => $nama,
                'asal' => $asal,
                'komentar' => $komentar
            ]);
            $success_msg = "Komentar berhasil dikirim!";
        } catch (PDOException $e) {
            $error_msg = "Error saat menyimpan: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu - 2572044</title>
</head>
<body>

    <h1>Buku Tamu</h1>
    
    <?php if (!empty($error_msg)): ?>
        <p><?php echo $error_msg; ?></p>
    <?php endif; ?>
    
    <?php if (!empty($success_msg)): ?>
        <p><?php echo $success_msg; ?></p>
    <?php endif; ?>

    <form action="" method="POST">
        <p>Nama</p>
        <input type="text" name="nama">
        
        <p>Asal Kota</p>
        <input type="text" name="asal">
        
        <p>Komentar</p>
        <textarea name="komentar" rows="8" cols="60"></textarea>
        
        <br><br>
        <input type="submit" name="kirim" value="Kirim Komentar">
    </form>

    <hr>

    <h2>Komentar Tamu</h2>

    <?php
    try {
        $sql = "SELECT nama, asal, komentar, waktu FROM buku_tamu ORDER BY waktu DESC";
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        
        $total_komentar = $stmt->rowCount();
        echo "<p><strong>Total Komentar: " . $total_komentar . "</strong></p>";

        if ($total_komentar > 0) {
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                
                $display_nama = htmlspecialchars($row['nama']);
                $display_asal = htmlspecialchars($row['asal']);
                $display_waktu = htmlspecialchars($row['waktu']);
                $display_komentar = nl2br(htmlspecialchars($row['komentar']));
                
                echo "<p>";
                echo "<strong>" . $display_nama . "</strong> dari <em>" . $display_asal . "</em> pada " . $display_waktu . "<br>";
                echo $display_komentar;
                echo "</p>";
                echo "<hr>";
            }
        } else {
            echo "<p><em>Belum ada komentar</em></p>";
        }
    } catch (PDOException $e) {
        echo "<p style='color: red;'>Error: " . $e->getMessage() . "</p>";
    }

    $conn = null;
    ?>

</body>
</html>
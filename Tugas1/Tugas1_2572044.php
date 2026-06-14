<!-- 2572044 - Antonius Rafael Rachmanto -->
<?php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan - 2572044</title>
</head>

<body>
    <h1>Tambah Buku</h1>
    
    <?php
    if (isset($_GET['msg'])) {
        echo "<p>" . htmlspecialchars($_GET['msg']) . "</p>";
    }
    ?>

    <form action="config.php" method="POST">
        <p>Judul</p>
        <input type="text" name="judul">
        <p>Penulis</p>
        <input type="text" name="penulis">
        <p>Penerbit</p>
        <input type="text" name="penerbit">
        <p>Tahun Terbit</p>
        <input type="text" name="tahun_terbit">
        <p>Stok</p>
        <input type="text" name="stok">
        <br>
        <br>
        <input type="submit" name="simpan" value="simpan">
    </form>

    <hr>
    
    <h2>Daftar Buku</h2>

    <form method="get">
        <input type="text" name="keyword" placeholder="Ketik kata kunci..." value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword']) : ''; ?>">
        
        <select name="kolom">
            <option value="semua" <?php echo (isset($_GET['kolom']) && $_GET['kolom'] == 'semua') ? 'selected' : ''; ?>>Semua Kolom</option>
            <option value="judul" <?php echo (isset($_GET['kolom']) && $_GET['kolom'] == 'judul') ? 'selected' : ''; ?>>Judul</option>
            <option value="penulis" <?php echo (isset($_GET['kolom']) && $_GET['kolom'] == 'penulis') ? 'selected' : ''; ?>>Penulis</option>
            <option value="penerbit" <?php echo (isset($_GET['kolom']) && $_GET['kolom'] == 'penerbit') ? 'selected' : ''; ?>>Penerbit</option>
            <option value="tahun_terbit" <?php echo (isset($_GET['kolom']) && $_GET['kolom'] == 'tahun_terbit') ? 'selected' : ''; ?>>Tahun Terbit</option>
        </select>
        
        <button type="submit">Cari</button>
        
        <?php if (isset($_GET['keyword']) && trim($_GET['keyword']) !== ''): ?>
            <a href="Tugas1_2572044.php">Reset</a>
        <?php endif; ?>
    </form>
    <br>

    <?php
    try {
        $keyword = isset($_GET['keyword']) ? trim($_GET['keyword']) : '';
        $kolom = isset($_GET['kolom']) ? $_GET['kolom'] : 'semua';

        if ($keyword != '') {
            
            if ($kolom == 'semua') {
                $sql = "SELECT id, judul, penulis, penerbit, tahun_terbit, stok FROM buku 
                        WHERE judul LIKE :keyword 
                        OR penulis LIKE :keyword 
                        OR penerbit LIKE :keyword 
                        OR tahun_terbit LIKE :keyword";
                $stmt = $conn->prepare($sql);
                $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
            } else {
                $allowed_columns = ['judul', 'penulis', 'penerbit', 'tahun_terbit'];
                if (in_array($kolom, $allowed_columns)) {
                    $sql = "SELECT id, judul, penulis, penerbit, tahun_terbit, stok FROM buku WHERE $kolom LIKE :keyword";
                    $stmt = $conn->prepare($sql);
                    $stmt->bindValue(':keyword', "%$keyword%", PDO::PARAM_STR);
                }
            }
            $stmt->execute();
            
        } else {
            $sql = "SELECT id, judul, penulis, penerbit, tahun_terbit, stok FROM buku";
            $stmt = $conn->prepare($sql);
            $stmt->execute();
        }

        if ($stmt->rowCount() > 0) {
            echo "<table><tr><th>ID</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun Terbit</th><th>Stok</th></tr>";
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                echo "<td>" . htmlspecialchars($row['judul']) . "</td>";
                echo "<td>" . htmlspecialchars($row['penulis']) . "</td>";
                echo "<td>" . htmlspecialchars($row['penerbit']) . "</td>";
                echo "<td>" . htmlspecialchars($row['tahun_terbit']) . "</td>";
                echo "<td>" . htmlspecialchars($row['stok']) . "</td>";
                echo "</tr>";
            }
            echo "</table>";
        } else {
            echo "<p>No records found.</p>";
        }
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
    $conn = null;
    ?>
</body>

</html>
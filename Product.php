<?php
include 'db_connect.php';

// Perbaikan session_start - cek dulu apakah sudah aktif
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    header("Location: index.php?page=login");
    exit;
}

// === Tambah Produk ===
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier']);
    $tanggal = date('Y-m-d'); // otomatis tanggal hari ini

    $query = "INSERT INTO products (nama_produk, kategori, harga, stok, supplier, tanggal)
              VALUES ('$nama', '$kategori', '$harga', '$stok', '$supplier', '$tanggal')";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=product");
        exit;
    } else {
        echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// === Edit Produk ===
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_produk']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $harga = mysqli_real_escape_string($conn, $_POST['harga']);
    $stok = mysqli_real_escape_string($conn, $_POST['stok']);
    $supplier = mysqli_real_escape_string($conn, $_POST['supplier']);

    $query = "UPDATE products SET nama_produk='$nama', kategori='$kategori', harga='$harga', stok='$stok', supplier='$supplier' WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=product");
        exit;
    } else {
        echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// === Hapus Produk ===
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM products WHERE id=$id";
    
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=product");
        exit;
    } else {
        echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<h2 style="text-align:center;">Master Product - Alfamart</h2>

<div style="width:80%; margin:auto;">
    <!-- Form Tambah Produk -->
    <form method="POST" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:20px;">
        <h3>Tambah Produk</h3>
        <input type="text" name="nama_produk" placeholder="Nama Produk" required>
        <input type="text" name="kategori" placeholder="Kategori" required>
        <input type="number" name="harga" placeholder="Harga" step="0.01" required>
        <input type="number" name="stok" placeholder="Stok" required>
        <input type="text" name="supplier" placeholder="Nama Supplier" required>
        <button type="submit" name="tambah">Simpan</button>
    </form>

    <!-- Tabel Daftar Produk -->
    <table border="1" width="100%" cellpadding="10" cellspacing="0" style="background:white;">
        <tr style="background:#2b45eb; color:white;">
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Kategori</th>
            <th>Harga</th>
            <th>Stok</th>
            <th>Supplier</th>
            <th>Tanggal Input</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = "SELECT * FROM products ORDER BY id DESC";
        $data = mysqli_query($conn, $query);
        
        if (!$data) {
            echo "<tr><td colspan='8' style='color:red; text-align:center;'>Error Query: " . mysqli_error($conn) . "</td></tr>";
        } else if (mysqli_num_rows($data) == 0) {
            echo "<tr><td colspan='8' style='text-align:center;'>Belum ada data produk</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($data)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['nama_produk']) . "</td>
                    <td>" . htmlspecialchars($row['kategori']) . "</td>
                    <td>Rp " . number_format($row['harga'], 0, ',', '.') . "</td>
                    <td>" . htmlspecialchars($row['stok']) . "</td>
                    <td>" . htmlspecialchars($row['supplier']) . "</td>
                    <td>" . htmlspecialchars($row['tanggal']) . "</td>
                    <td>
                        <a href='index.php?page=product&edit={$row['id']}'>Edit</a> |
                        <a href='index.php?page=product&hapus={$row['id']}' onclick=\"return confirm('Hapus produk ini?');\">Hapus</a>
                    </td>
                </tr>";
            }
        }
        ?>
    </table>

    <!-- Form Edit Produk -->
    <?php
    if (isset($_GET['edit'])) {
        $id = (int)$_GET['edit'];
        $edit_query = "SELECT * FROM products WHERE id=$id";
        $edit_data = mysqli_query($conn, $edit_query);
        
        if (!$edit_data) {
            echo "<div style='color:red; text-align:center; margin-top:20px;'>Query error: " . mysqli_error($conn) . "</div>";
        } else if (mysqli_num_rows($edit_data) == 0) {
            echo "<div style='color:red; text-align:center; margin-top:20px;'>Data produk tidak ditemukan!</div>";
        } else {
            $product = mysqli_fetch_assoc($edit_data);
    ?>
        <div style="background:#fff; padding:20px; border-radius:10px; margin-top:20px;">
            <h3>Edit Produk</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                <input type="text" name="nama_produk" value="<?php echo htmlspecialchars($product['nama_produk']); ?>" required>
                <input type="text" name="kategori" value="<?php echo htmlspecialchars($product['kategori']); ?>" required>
                <input type="number" name="harga" value="<?php echo $product['harga']; ?>" step="0.01" required>
                <input type="number" name="stok" value="<?php echo $product['stok']; ?>" required>
                <input type="text" name="supplier" value="<?php echo htmlspecialchars($product['supplier']); ?>" required>
                <button type="submit" name="edit">Update</button>
                <a href="index.php?page=product"><button type="button">Batal</button></a>
            </form>
        </div>
    <?php 
        }
    } 
    ?>
</div>

<style>
input {
  padding: 8px;
  margin: 5px;
  border: 1px solid #ccc;
  border-radius: 5px;
}
button {
  background-color: #2b45eb;
  color: white;
  border: none;
  padding: 10px 15px;
  border-radius: 6px;
  cursor: pointer;
  margin: 5px;
}
button:hover {
  background-color: #182cd1;
}
table a {
  color: #2b45eb;
  text-decoration: none;
}
table a:hover {
  text-decoration: underline;
}
</style>

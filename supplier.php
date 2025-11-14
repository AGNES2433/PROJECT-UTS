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

// === Tambah Supplier ===
if (isset($_POST['tambah'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama_supplier']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    
    $query = "INSERT INTO suppliers (nama_supplier, alamat, telepon) VALUES ('$nama','$alamat','$telepon')";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=supplier");
        exit;
    } else {
        echo "<div style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// === Edit Supplier ===
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama_supplier']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    
    $query = "UPDATE suppliers SET nama_supplier='$nama', alamat='$alamat', telepon='$telepon' WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=supplier");
        exit;
    } else {
        echo "<div style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// === Hapus Supplier ===
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    $query = "DELETE FROM suppliers WHERE id=$id";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?page=supplier");
        exit;
    } else {
        echo "<div style='color:red; text-align:center;'>Error: " . mysqli_error($conn) . "</div>";
    }
}
?>

<h2 style="text-align:center;">Master Supplier - Alfamart</h2>

<div style="width:80%; margin:auto;">
    <!-- Form Tambah Supplier -->
    <form method="POST" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:20px;">
        <h3>Tambah Supplier</h3>
        <input type="text" name="nama_supplier" placeholder="Nama Supplier" required>
        <input type="text" name="alamat" placeholder="Alamat" required>
        <input type="text" name="telepon" placeholder="Telepon" required>
        <button type="submit" name="tambah">Simpan</button>
    </form>

    <!-- Tabel Daftar Supplier -->
    <table border="1" width="100%" cellpadding="10" cellspacing="0" style="background:white;">
        <tr style="background:#2b45eb; color:white;">
            <th>ID</th>
            <th>Nama Supplier</th>
            <th>Alamat</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = "SELECT * FROM suppliers ORDER BY id DESC";
        $data = mysqli_query($conn, $query);
        
        // Tambahkan error checking
        if (!$data) {
            echo "<tr><td colspan='5' style='color:red; text-align:center;'>Error Query: " . mysqli_error($conn) . "</td></tr>";
        } else if (mysqli_num_rows($data) == 0) {
            echo "<tr><td colspan='5' style='text-align:center;'>Belum ada data supplier</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($data)) {
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['nama_supplier']) . "</td>
                    <td>" . htmlspecialchars($row['alamat']) . "</td>
                    <td>" . htmlspecialchars($row['telepon']) . "</td>
                    <td>
                        <a href='index.php?page=supplier&edit={$row['id']}'>Edit</a> |
                        <a href='index.php?page=supplier&hapus={$row['id']}' onclick=\"return confirm('Hapus supplier ini?');\">Hapus</a>
                    </td>
                </tr>";
            }
        }
        ?>
    </table>

    <!-- Form Edit Supplier (Muncul jika ada parameter edit) -->
    <?php
    if (isset($_GET['edit'])) {
        $id = (int)$_GET['edit'];
        $edit_query = "SELECT * FROM suppliers WHERE id=$id";
        $edit_data = mysqli_query($conn, $edit_query);
        
        if ($edit_data && mysqli_num_rows($edit_data) > 0) {
            $supplier = mysqli_fetch_assoc($edit_data);
    ?>
        <div style="background:#fff; padding:20px; border-radius:10px; margin-top:20px;">
            <h3>Edit Supplier</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $supplier['id']; ?>">
                <input type="text" name="nama_supplier" value="<?php echo htmlspecialchars($supplier['nama_supplier']); ?>" required>
                <input type="text" name="alamat" value="<?php echo htmlspecialchars($supplier['alamat']); ?>" required>
                <input type="text" name="telepon" value="<?php echo htmlspecialchars($supplier['telepon']); ?>" required>
                <button type="submit" name="edit">Update</button>
                <a href="index.php?page=supplier"><button type="button">Batal</button></a>
            </form>
        </div>
    <?php 
        } else {
            echo "<div style='color:red; text-align:center; margin-top:20px;'>Data supplier tidak ditemukan!</div>";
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
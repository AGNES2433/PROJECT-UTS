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

// === Tambah User ===
if (isset($_POST['tambah'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Hash password untuk keamanan
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);
    
    // Cek apakah username atau email sudah ada
    $check_query = "SELECT username FROM users WHERE username='$username' OR email='$email'";
    $check_result = mysqli_query($conn, $check_query);
    
    if (mysqli_num_rows($check_result) > 0) {
        echo "<div style='color:red; text-align:center; padding:10px; background:#ffe6e6; margin:20px auto; width:80%; border-radius:8px;'>Username atau Email sudah digunakan!</div>";
    } else {
        $query = "INSERT INTO users (username, email, password, nama_lengkap, role) 
                  VALUES ('$username', '$email', '$hashed_password', '$nama_lengkap', '$role')";
        
        if (mysqli_query($conn, $query)) {
            echo "<div style='color:green; text-align:center; padding:10px; background:#e6ffe6; margin:20px auto; width:80%; border-radius:8px;'>User berhasil ditambahkan!</div>";
            echo "<meta http-equiv='refresh' content='1;url=index.php?page=user'>";
        } else {
            echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}

// === Edit User ===
if (isset($_POST['edit'])) {
    $id = (int)$_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nama_lengkap = mysqli_real_escape_string($conn, $_POST['nama_lengkap']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    
    // Jika password diisi, update password juga
    if (!empty($_POST['password'])) {
        $password = mysqli_real_escape_string($conn, $_POST['password']);
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $query = "UPDATE users SET username='$username', email='$email', password='$hashed_password', 
                  nama_lengkap='$nama_lengkap', role='$role' WHERE id=$id";
    } else {
        // Jika password kosong, tidak update password
        $query = "UPDATE users SET username='$username', email='$email', 
                  nama_lengkap='$nama_lengkap', role='$role' WHERE id=$id";
    }
    
    if (mysqli_query($conn, $query)) {
        echo "<div style='color:green; text-align:center; padding:10px; background:#e6ffe6; margin:20px auto; width:80%; border-radius:8px;'>User berhasil diupdate!</div>";
        echo "<meta http-equiv='refresh' content='1;url=index.php?page=user'>";
    } else {
        echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
    }
}

// === Hapus User ===
if (isset($_GET['hapus'])) {
    $id = (int)$_GET['hapus'];
    
    // Cek apakah user yang akan dihapus sedang login
    $check_query = "SELECT username FROM users WHERE id=$id";
    $check_result = mysqli_query($conn, $check_query);
    $user_data = mysqli_fetch_assoc($check_result);
    
    if ($user_data && isset($_SESSION['user']['username']) && $user_data['username'] == $_SESSION['user']['username']) {
        echo "<div style='color:red; text-align:center; padding:10px; background:#ffe6e6; margin:20px auto; width:80%; border-radius:8px;'>Tidak dapat menghapus user yang sedang login!</div>";
    } else {
        $query = "DELETE FROM users WHERE id=$id";
        if (mysqli_query($conn, $query)) {
            echo "<div style='color:green; text-align:center; padding:10px; background:#e6ffe6; margin:20px auto; width:80%; border-radius:8px;'>User berhasil dihapus!</div>";
            echo "<meta http-equiv='refresh' content='1;url=index.php?page=user'>";
        } else {
            echo "<div style='color:red; text-align:center; padding:10px;'>Error: " . mysqli_error($conn) . "</div>";
        }
    }
}
?>

<h2 style="text-align:center; margin-top:20px;">Master User - Alfamart</h2>

<div style="width:90%; margin:auto;">
    <!-- Form Tambah User -->
    <form method="POST" style="background:#fff; padding:20px; border-radius:10px; margin-bottom:20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <h3>Tambah User</h3>
        <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
            <input type="text" name="username" placeholder="Username" required>
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required>
            <select name="role" required style="padding: 8px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;">
                <option value="">-- Pilih Role --</option>
                <option value="admin">Admin</option>
                <option value="kasir">Kasir</option>
                <option value="manager">Manager</option>
            </select>
            <button type="submit" name="tambah" style="grid-column: span 2;">Simpan</button>
        </div>
    </form>

    <!-- Tabel Daftar User -->
    <table border="1" width="100%" cellpadding="10" cellspacing="0" style="background:white; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
        <tr style="background:#2b45eb; color:white;">
            <th>ID</th>
            <th>Username</th>
            <th>Email</th>
            <th>Nama Lengkap</th>
            <th>Role</th>
            <th>Tanggal Dibuat</th>
            <th>Aksi</th>
        </tr>
        <?php
        $query = "SELECT * FROM users ORDER BY id DESC";
        $data = mysqli_query($conn, $query);
        
        // Error checking
        if (!$data) {
            echo "<tr><td colspan='7' style='color:red; text-align:center;'>Error Query: " . mysqli_error($conn) . "</td></tr>";
        } else if (mysqli_num_rows($data) == 0) {
            echo "<tr><td colspan='7' style='text-align:center;'>Belum ada data user</td></tr>";
        } else {
            while ($row = mysqli_fetch_assoc($data)) {
                // Badge warna untuk role
                $role_color = '';
                if ($row['role'] == 'admin') $role_color = 'background:#dc3545; color:white; padding:3px 8px; border-radius:5px;';
                if ($row['role'] == 'kasir') $role_color = 'background:#28a745; color:white; padding:3px 8px; border-radius:5px;';
                if ($row['role'] == 'manager') $role_color = 'background:#ffc107; color:black; padding:3px 8px; border-radius:5px;';
                
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>" . htmlspecialchars($row['username']) . "</td>
                    <td>" . htmlspecialchars($row['email']) . "</td>
                    <td>" . htmlspecialchars($row['nama_lengkap']) . "</td>
                    <td><span style='$role_color'>" . htmlspecialchars($row['role']) . "</span></td>
                    <td>" . date('d-m-Y H:i', strtotime($row['created_at'])) . "</td>
                    <td>
                        <a href='index.php?page=user&edit={$row['id']}' style='color:#007bff; text-decoration:none;'>✏️ Edit</a> |
                        <a href='index.php?page=user&hapus={$row['id']}' onclick=\"return confirm('Hapus user ini?');\" style='color:#dc3545; text-decoration:none;'>🗑️ Hapus</a>
                    </td>
                </tr>";
            }
        }
        ?>
    </table>

    <!-- Form Edit User -->
    <?php
    if (isset($_GET['edit'])) {
        $id = (int)$_GET['edit'];
        $edit_query = "SELECT * FROM users WHERE id=$id";
        $edit_data = mysqli_query($conn, $edit_query);
        
        if ($edit_data && mysqli_num_rows($edit_data) > 0) {
            $user = mysqli_fetch_assoc($edit_data);
    ?>
        <div style="background:#fff; padding:20px; border-radius:10px; margin-top:20px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <h3>Edit User</h3>
            <form method="POST">
                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                <div style="display:grid; grid-template-columns: 1fr 1fr; gap:10px;">
                    <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>
                    <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    <input type="password" name="password" placeholder="Password baru (kosongkan jika tidak diubah)">
                    <input type="text" name="nama_lengkap" value="<?php echo htmlspecialchars($user['nama_lengkap']); ?>" required>
                    <select name="role" required style="padding: 8px; margin: 5px; border: 1px solid #ccc; border-radius: 5px;">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" <?php echo ($user['role'] == 'admin') ? 'selected' : ''; ?>>Admin</option>
                        <option value="kasir" <?php echo ($user['role'] == 'kasir') ? 'selected' : ''; ?>>Kasir</option>
                        <option value="manager" <?php echo ($user['role'] == 'manager') ? 'selected' : ''; ?>>Manager</option>
                    </select>
                    <div style="grid-column: span 2; display:flex; gap:10px;">
                        <button type="submit" name="edit" style="flex:1;">Update</button>
                        <a href="index.php?page=user" style="flex:1;"><button type="button" style="width:100%; background:#6c757d;">Batal</button></a>
                    </div>
                </div>
            </form>
        </div>
    <?php 
        } else {
            echo "<div style='color:red; text-align:center; margin-top:20px; padding:10px; background:#ffe6e6; border-radius:8px;'>Data user tidak ditemukan!</div>";
        }
    } 
    ?>
</div>

<style>
input, select {
  padding: 8px;
  margin: 5px;
  border: 1px solid #ccc;
  border-radius: 5px;
  width: 100%;
  box-sizing: border-box;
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
table {
  border-collapse: collapse;
  border-radius: 10px;
  overflow: hidden;
}
table td {
  border: 1px solid #ddd;
}
table tr:hover {
  background-color: #f5f5f5;
}
</style>
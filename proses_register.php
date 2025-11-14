<?php
include 'db_connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['register'])) {
    // Ambil data dari form
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $role     = mysqli_real_escape_string($conn, $_POST['role']);

    // Validasi password admin
    if ($role === "admin") {
        if ($password !== "admin123") {
            echo "<script>
                    alert('Password admin salah! Gunakan password khusus admin123.');
                    window.location.href='index.php?page=register';
                  </script>";
            exit;
        }
    }

    // Hash password (untuk admin dan user)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Cek apakah username atau email sudah terdaftar
    $check = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' OR email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "<script>
                alert('Username atau email sudah terdaftar!');
                window.history.back();
              </script>";
        exit;
    }

    // Insert user
    // Kita isi kolom 'nama' sama dengan username, supaya sesuai struktur tabel
    $query = "INSERT INTO users (nama, username, email, password, role) 
              VALUES ('$username', '$username', '$email', '$hashed_password', '$role')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
                alert('Registrasi berhasil! Silakan login.');
                window.location.href='index.php?page=login';
              </script>";
    } else {
        echo "<script>
                alert('Terjadi kesalahan: " . mysqli_error($conn) . "');
                window.history.back();
              </script>";
    }
    exit;
}
?>

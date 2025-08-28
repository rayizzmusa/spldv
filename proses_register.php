<?php
include 'koneksi.php';

$username = mysqli_real_escape_string($koneksi, $_POST['username']);
$email = mysqli_real_escape_string($koneksi, $_POST['email']);
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$nim = mysqli_real_escape_string($koneksi, $_POST['nim']);
$jurusan = mysqli_real_escape_string($koneksi, $_POST['jurusan']);

// Cek apakah username sudah ada
$cek = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$username'");
if (mysqli_num_rows($cek) > 0) {
    echo "<script>alert('Username sudah terdaftar!'); window.location='register.php';</script>";
} else {
    $simpan = mysqli_query($koneksi, "INSERT INTO users (username, email, password, nim, jurusan) VALUES ('$username', '$email', '$password', '$nim', '$jurusan')");
    if ($simpan) {
        echo "<script>alert('Registrasi berhasil! Silakan login.'); window.location='login.html';</script>";
    } else {
        echo "Gagal registrasi: " . mysqli_error($koneksi);
    }
}

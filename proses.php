<?php
session_start();
include 'koneksi.php';

// Logika Login
if(isset($_POST['login'])) {
    $user = $_POST['user'];
    $pass = $_POST['pass'];
    // Username & Password Default: admin/admin
    if($user == 'febri' && $pass == '123') {
        $_SESSION['login'] = true;
        header("Location: index.php");
    } else {
        echo "<script>alert('Username atau Password Salah!'); window.location='login.php';</script>";
    }
}

// Logika Tambah Barang
if(isset($_POST['tambah'])) {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $jumlah = $_POST['jumlah'];
    $kondisi = $_POST['kondisi'];
    $lokasi = $_POST['lokasi'];

    mysqli_query($conn, "INSERT INTO inventaris (kode_inventaris, nama_barang, kategori, jumlah, kondisi, lokasi) 
                         VALUES ('$kode', '$nama', '$kategori', '$jumlah', '$kondisi', '$lokasi')");
    header("Location: index.php?page=barang");
}

// Logika Hapus Barang
if(isset($_GET['hapus'])) {
    mysqli_query($conn, "DELETE FROM inventaris WHERE id = '{$_GET['hapus']}'");
    header("Location: index.php?page=barang");
}
?>
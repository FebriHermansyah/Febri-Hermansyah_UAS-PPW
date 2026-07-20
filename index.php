<?php 
session_start();
if(!isset($_SESSION['login'])) { header("Location: login.php"); exit; }
include 'koneksi.php'; 

function getSum($conn, $kondisi = null) {
    $sql = $kondisi ? "SELECT SUM(jumlah) AS total FROM inventaris WHERE kondisi='$kondisi'" : "SELECT SUM(jumlah) AS total FROM inventaris";
    $query = mysqli_query($conn, $sql);
    $data = mysqli_fetch_assoc($query);
    return $data['total'] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>InventarisApp | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="wrapper">
    <nav class="sidebar">
        <div class="text-center py-3 mb-4 text-white"><strong>PENCATATAN I-TECH</strong></div>
        <?php $p = isset($_GET['page']) ? $_GET['page'] : 'dashboard'; ?>
        <a href="index.php?page=dashboard" class="nav-item <?php echo ($p=='dashboard')?'active':''; ?>">Dashboard</a>
        <a href="index.php?page=barang" class="nav-item <?php echo ($p=='barang')?'active':''; ?>">Data Barang</a>
        <a href="logout.php" class="nav-item">Logout</a>
    </nav>

    <div class="main-content">
        <?php if($p == 'dashboard') { ?>
            <h3 class="fw-bold">Dashboard</h3>
            <p class="text-muted">Sistem ini berfungsi untuk mengelola inventaris lab, memantau kondisi barang, dan pelaporan aset.</p>
            <div class="row">
                <div class="col-md-4"><div class="card-stat bg-primary">Total Barang: <?php echo getSum($conn); ?></div></div>
                <div class="col-md-4"><div class="card-stat bg-success">Barang Kondisi Baik: <?php echo getSum($conn, 'Baik'); ?></div></div>
                <div class="col-md-4"><div class="card-stat bg-danger">Barang Kondisi Rusak: <?php echo getSum($conn, 'Rusak'); ?></div></div>
            </div>
            <h5 class="mt-4 fw-bold">Daftar Barang Terbaru</h5>
            <div class="content-card">
                <table class="table table-hover align-middle">
                    <thead><tr><th>Nama Barang</th><th>Kondisi</th><th>Lokasi</th></tr></thead>
                    <tbody>
                        <?php 
                        $res = mysqli_query($conn, "SELECT * FROM inventaris ORDER BY id DESC LIMIT 5");
                        while($row = mysqli_fetch_array($res)) {
                            echo "<tr><td>{$row['nama_barang']}</td><td>{$row['kondisi']}</td><td>{$row['lokasi']}</td></tr>";
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php } else { ?>
            <h3 class="fw-bold mb-4">Data Barang</h3>
            <div class="content-card mb-4">
                <form action="proses.php" method="POST" class="row g-3">
                    <div class="col-md-4"><label class="form-label fw-bold">Kode Inventaris</label><input type="text" name="kode" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Nama Barang</label><input type="text" name="nama" class="form-control" required></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Kategori Barang</label><input type="text" name="kategori" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Jumlah</label><input type="number" name="jumlah" class="form-control" required></div>
                    <div class="col-md-3"><label class="form-label fw-bold">Kondisi</label><select name="kondisi" class="form-select"><option value="Baik">Baik</option><option value="Rusak">Rusak</option></select></div>
                    <div class="col-md-4"><label class="form-label fw-bold">Lokasi Penyimpanan</label><input type="text" name="lokasi" class="form-control" required></div>
                    <div class="col-md-2 d-flex align-items-end"><button type="submit" name="tambah" class="btn btn-primary w-100">Simpan</button></div>
                </form>
            </div>
            <div class="mb-3">
                <?php $filter = isset($_GET['filter']) ? $_GET['filter'] : 'Semua'; ?>
                <a href="index.php?page=barang" class="btn btn-sm <?php echo ($filter=='Semua')?'btn-primary':'btn-outline-primary'; ?>">Semua</a>
                <a href="index.php?page=barang&filter=Baik" class="btn btn-sm <?php echo ($filter=='Baik')?'btn-success':'btn-outline-success'; ?>">Barang Baik</a>
                <a href="index.php?page=barang&filter=Rusak" class="btn btn-sm <?php echo ($filter=='Rusak')?'btn-danger':'btn-outline-danger'; ?>">Barang Rusak</a>
            </div>
            <div class="content-card">
                <table class="table table-hover align-middle">
                    <thead style="background-color: #2980b9; color: white;"><tr><th>Kode</th><th>Nama</th><th>Jml</th><th>Kondisi</th><th>Lokasi</th><th class="text-center">Aksi</th></tr></thead>
                    <tbody>
                        <?php 
                        $sql = isset($_GET['filter']) ? "SELECT * FROM inventaris WHERE kondisi = '{$_GET['filter']}'" : "SELECT * FROM inventaris";
                        $q = mysqli_query($conn, $sql);
                        while($d = mysqli_fetch_array($q)) {
                            $b = ($d['kondisi']=='Baik')?'bg-success':'bg-danger';
                            echo "<tr><td>{$d['kode_inventaris']}</td><td>{$d['nama_barang']}</td><td>{$d['jumlah']}</td><td><span class='badge $b'>{$d['kondisi']}</span></td><td>{$d['lokasi']}</td>
                            <td class='text-center'><a href='proses.php?hapus={$d['id']}' class='btn btn-outline-danger btn-sm' onclick='return confirm(\"Hapus?\")'>Hapus</a></td></tr>";
                        } ?>
                    </tbody>
                </table>
            </div>
        <?php } ?>
    </div>
</div>
</body>
</html>
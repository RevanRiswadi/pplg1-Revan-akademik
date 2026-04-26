<?php
include '../db.php';
 
$id   = $_GET['id'];
$data = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM kelas WHERE id_kelas = '$id'"));
$jurusan = mysqli_query($koneksi, "SELECT * FROM jurusan ORDER BY nama_jurusan");
 
if (isset($_POST['update'])) {
    $nama_kelas  = mysqli_real_escape_string($koneksi, $_POST['nama_kelas']);
    $tingkat     = mysqli_real_escape_string($koneksi, $_POST['tingkat']);
    $id_jurusan  = mysqli_real_escape_string($koneksi, $_POST['id_jurusan']);
    $wali_kelas  = mysqli_real_escape_string($koneksi, $_POST['wali_kelas']);
 
    $sql = "UPDATE kelas SET nama_kelas='$nama_kelas', tingkat='$tingkat', id_jurusan='$id_jurusan', wali_kelas='$wali_kelas'
            WHERE id_kelas='$id'";
    mysqli_query($koneksi, $sql);
 
    header("Location: kelas.php?pesan=edit");
    exit;
}
?>
 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>PHP CRUD - PPLG1</title>
    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
</head>
<body id="page-top">
<div id="wrapper">
 
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="../index.php">
            <div class="sidebar-brand-icon rotate-n-15"><i class="fas fa-laugh-wink"></i></div>
            <div class="sidebar-brand-text mx-3">PHP CRUD PPLG1</div>
        </a>
        <hr class="sidebar-divider my-0">
        <li class="nav-item">
            <a class="nav-link" href="../index.php">
                <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span>
            </a>
        </li>
        <hr class="sidebar-divider">
        <li class="nav-item">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTwo">
                <i class="fas fa-fw fa-cog"></i><span>Bank Data</span>
            </a>
            <div id="collapseTwo" class="collapse show" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="../siswa/siswa.php">Siswa</a>
                    <a class="collapse-item active" href="kelas.php">Kelas</a>
                    <a class="collapse-item" href="../jurusan/jurusan.php">Jurusan</a>
                </div>
            </div>
        </li>
        <hr class="sidebar-divider d-none d-md-block">
        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>
 
    <div id="content-wrapper" class="d-flex flex-column">
        <div id="content">
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>
                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small">Admin</span>
                            <img class="img-profile rounded-circle" src="../img/undraw_profile.svg">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
 
            <div class="container-fluid">
                <h1 class="h3 mb-4 text-gray-800">Edit Data Kelas</h1>
 
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">Form Edit Kelas</h6>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="form-group">
                                <label>Nama Kelas</label>
                                <input type="text" name="nama_kelas" class="form-control"
                                    value="<?= htmlspecialchars($data['nama_kelas']) ?>" required>
                            </div>
                            <div class="form-group">
                                <label>Tingkat</label>
                                <select name="tingkat" class="form-control" required>
                                    <option value="">-- Pilih Tingkat --</option>
                                    <?php foreach (['X', 'XI', 'XII'] as $t) : ?>
                                        <option value="<?= $t ?>" <?= $data['tingkat'] == $t ? 'selected' : '' ?>><?= $t ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Jurusan</label>
                                <select name="id_jurusan" class="form-control" required>
                                    <option value="">-- Pilih Jurusan --</option>
                                    <?php while ($j = mysqli_fetch_assoc($jurusan)) : ?>
                                        <option value="<?= $j['id_jurusan'] ?>" <?= $data['id_jurusan'] == $j['id_jurusan'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($j['nama_jurusan']) ?>
                                        </option>
                                    <?php endwhile; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label>Wali Kelas</label>
                                <input type="text" name="wali_kelas" class="form-control"
                                    value="<?= htmlspecialchars($data['wali_kelas']) ?>" required>
                            </div>
                            <a href="kelas.php" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" name="update" class="btn btn-primary">
                                <i class="fas fa-save"></i> Update
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
 
        <footer class="sticky-footer bg-white">
            <div class="container my-auto">
                <div class="copyright text-center my-auto">
                    <span>Copyright &copy; PPLG 1 - SMKN 1 Ciomas</span>
                </div>
            </div>
        </footer>
    </div>
</div>
 
<a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal"><span>&times;</span></button>
            </div>
            <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                <a class="btn btn-primary" href="../login.html">Logout</a>
            </div>
        </div>
    </div>
</div>
 
<script src="../vendor/jquery/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
<script src="../js/sb-admin-2.min.js"></script>
</body>
</html>
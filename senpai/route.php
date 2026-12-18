<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'pengumuman':
        require_once 'pengumuman.php';
        break;
    case 'tambah-pengumuman':
        require_once 'form-pengumuman.php';
        break;
    case 'edit-pengumuman':
        require_once 'edit-pengumuman.php';
        break;
    case 'hapus-pengumuman':
        require_once 'del-pengumuman.php';
        break;
    case 'presensi':
        require_once 'presensi.php';
        break;
    case 'data_senpai':
        require_once 'data_senpai.php';
        break;
    case 'data_atlet':
        require_once 'data_atlet.php';
        break;
    case 'lihat-tanggapan';
        require_once 'lihat-tanggapan.php';
        break;
        default:
        require_once 'dashboard.php';
        break;
    case 'kas':
        require_once 'kas.php';
        break;
}
?>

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
        require_once 'form-pengumuman.php';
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
    default:
        require_once 'dashboard.php';
        break;
}
?>
S
<?php
$p = $_GET['page'] ?? '';

switch ($p) {
    case 'pengumuman':
        require_once 'pengumuman.php';
        break;
    case 'presensi':
        require_once 'presensi.php';
        break;
    case 'data_atlet':
        require_once 'data_atlet.php';
        break;
    default:
        require_once 'dashboard.php';
        break;
    case 'tanggapi-pengumuman':
        require_once 'tanggapi-pengumuman.php';
        break;
    case 'kas':
        require_once 'kas.php';
        break;
}
?>

<?php
$id = $_GET['id'] ?? '';

if (!empty($id)) {
    $d1 = $db->get("pengumuman", ['id' => $id]);
    
    if ($d1 && !empty($d1['gambar'])) {
        $fileGambar = "../assets/img2/" . basename($d1['gambar']);
        if (is_file($fileGambar)) {
            unlink($fileGambar);
        }
    }

    $db->del("pengumuman", ['id' => $id]);
    echo "<script>window.location.assign('./?page=pengumuman');</script>";
    exit;
}
?>

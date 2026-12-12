<?php
$userId = (int)($_SESSION['atlet_id'] ?? 0);
$id     = (int)($_POST['pengumuman_id'] ?? 0);

if ($id > 0 && $userId > 0) {
    if (isset($_POST['clike'])) {
        $sudahLike = $db->countWhere("pengumuman_like", [
            'pengumuman_id' => $id,
            'user_id'       => $userId
        ]);
        if ($sudahLike == 0) {
            $db->insert("pengumuman_like", [
                'pengumuman_id' => $id,
                'user_id'       => $userId
            ]);
        } else {
            $db->del("pengumuman_like", [
                'pengumuman_id' => $id,
                'user_id'       => $userId
            ]);
        }
    }

    if (isset($_POST['ckomentar'])) {
        $komentar = trim($_POST['komentar'] ?? '');
        if ($komentar !== '') {
            $db->insert("pengumuman_komentar", [
                'pengumuman_id' => $id,
                'user_id'       => $userId,
                'komentar'      => $komentar
            ]);
        }
    }
}

echo "<script>window.location.assign('./?page=pengumuman&id=$id');</script>";
exit;
?>

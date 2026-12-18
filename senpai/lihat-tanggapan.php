<?php
$id = (int)($_GET['id'] ?? 0);
$p = $db->get("pengumuman", ['id' => $id]);

if (isset($_GET['hapus_komentar'])) {
    $kid = (int)$_GET['hapus_komentar'];
    $db->del("pengumuman_komentar", ['id' => $kid]);
    echo "<script>window.location.assign('./?page=lihat-tanggapan&id=$id');</script>";
    exit;
}

$jmlLike = $p ? $db->countWhere("pengumuman_like", ['pengumuman_id' => $id]) : 0;
$daftarKomentar = $p ? $db->sql(
    "SELECT k.id, k.komentar, k.waktu, COALESCE(NULLIF(u.nama,''), u.user) AS atlet
     FROM pengumuman_komentar k
     JOIN users u ON u.id = k.user_id
     WHERE k.pengumuman_id = $id
     ORDER BY k.id DESC"
) : [];
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Tanggapan & Like Atlet</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item"><a href="./?page=pengumuman">Pengumuman</a></li>
              <li class="breadcrumb-item active" aria-current="page">Tanggapan</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <?php if (!$p): ?>
        <div class="alert alert-danger">Pengumuman tidak ditemukan.</div>
      <?php else: ?>
        <div class="card mb-3">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title mb-0"><?= htmlspecialchars($p['judul']) ?></h3>
            <span class="badge text-bg-danger"><i class="bi bi-heart-fill"></i> <?= (int)$jmlLike ?> Like</span>
          </div>
          <div class="card-body">
            <p class="text-muted mb-2"><small>Tanggal: <?= htmlspecialchars($p['tanggal']) ?></small></p>
            <div><?= nl2br(htmlspecialchars($p['isipengumuman'])) ?></div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h3 class="card-title">Daftar Komentar Atlet (<?= count($daftarKomentar) ?>)</h3>
          </div>
          <div class="card-body">
            <?php if (empty($daftarKomentar)): ?>
              <div class="alert alert-info mb-0">Belum ada komentar dari atlet.</div>
            <?php else: ?>
              <?php foreach ($daftarKomentar as $t): ?>
                <div class="border rounded p-3 mb-2 d-flex justify-content-between align-items-start">
                  <div>
                    <strong><?= htmlspecialchars($t['atlet']) ?></strong>
                    <small class="text-secondary">&middot; <?= htmlspecialchars($t['waktu']) ?></small>
                    <div class="mt-1"><?= nl2br(htmlspecialchars($t['komentar'])) ?></div>
                  </div>
                  <a href="./?page=lihat-tanggapan&id=<?= $id ?>&hapus_komentar=<?= (int)$t['id'] ?>"
                     onclick="return confirm('Hapus komentar ini?')"
                     class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          <div class="card-footer">
            <a href="./?page=pengumuman" class="btn btn-secondary">Kembali</a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </div>
</main>

<script>
function konfirmasi(id) {
  if (confirm("Apakah pengumuman ini akan dihapus?") == true) {
    window.location.assign("./?page=hapus-pengumuman&id=" + id);
  }
}
</script>

<?php
$tcari = $_POST['tcari'] ?? '';
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Pengaturan Pengumuman</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Pengumuman</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="row">
        <div class="col-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">Daftar Pengumuman Dojo</h3>
            </div>
            <div class="card-body">
              <form method="post" action="" class="mb-3">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                  <a href="./?page=tambah-pengumuman" class="btn btn-success btn-sm">
                    <i class="bi bi-plus-lg"></i> Tambah
                  </a>
                  <div class="input-group" style="max-width: 350px;">
                    <input type="text" name="tcari" class="form-control form-control-sm" placeholder="Cari judul pengumuman..." value="<?= htmlspecialchars($tcari) ?>">
                    <input type="submit" name="ccari" value="Cari" class="btn btn-primary btn-sm">
                  </div>
                </div>
              </form>

              <div class="table-responsive">
                <table class="table table-striped table-hover align-middle">
                  <thead>
                    <tr>
                      <th>No</th>
                      <th>Judul Pengumuman</th>
                      <th>Tanggal</th>
                      <th>Gambar</th>
                      <th>Respon Atlet</th>
                      <th>Opsi</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php
                  if (empty($tcari)) {
                    $data = $db->sql("SELECT * FROM pengumuman ORDER BY id DESC");
                  } else {
                    $cari = addslashes($tcari);
                    $data = $db->sql("SELECT * FROM pengumuman WHERE judul LIKE '%$cari%' ORDER BY id DESC");
                  }
                  $n = 0;
                  foreach ($data as $d) {
                    $n++;
                    $pid = (int)$d['id'];
                    $jmlLike = $db->countWhere("pengumuman_like", ['pengumuman_id' => $pid]);
                    $jmlKomentar = $db->countWhere("pengumuman_komentar", ['pengumuman_id' => $pid]);
                    $isiRingkas = $d['isipengumuman'] ?? '';
                    if (strlen($isiRingkas) > 80) {
                      $isiRingkas = substr($isiRingkas, 0, 80) . '...';
                    }
                    ?>
                    <tr>
                      <td><?= $n ?></td>
                      <td>
                        <strong><?= htmlspecialchars($d['judul']) ?></strong><br>
                        <small class="text-muted"><?= htmlspecialchars($isiRingkas) ?></small>
                      </td>
                      <td><?= htmlspecialchars($d['tanggal'] ?? '-') ?></td>
                      <td>
                        <?php if (!empty($d['gambar'])): ?>
                          <img src="../assets/img2/<?= rawurlencode(basename($d['gambar'])) ?>" width="100" alt="Gambar pengumuman" class="rounded">
                        <?php else: ?>
                          <span class="text-muted">Tidak ada gambar</span>
                        <?php endif; ?>
                      </td>
                      <td>
                        <a href="./?page=lihat-tanggapan&id=<?= $pid ?>" class="btn btn-info btn-sm text-white">
                          <i class="bi bi-chat-dots"></i> <?= $jmlKomentar ?> Komentar &middot; <i class="bi bi-heart-fill"></i> <?= $jmlLike ?>
                        </a>
                      </td>
                      <td>
                        <a href="./?page=edit-pengumuman&id=<?= $pid ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="javascript:konfirmasi(<?= $pid ?>)" class="btn btn-danger btn-sm">Hapus</a>
                      </td>
                    </tr>
                    <?php
                  }
                  if ($n == 0) {
                    echo "<tr><td colspan='6' align='center'>Tidak ditemukan data" . (!empty($tcari) ? " berdasarkan kata kunci <font color='red'>" . htmlspecialchars($tcari) . "</font>" : "") . "</td></tr>";
                  } else {
                    if (!empty($tcari)) {
                      echo "<tr><td colspan='6' align='center'>Ditemukan <font color='green'>$n</font> data berdasarkan kata kunci <font color='green'>" . htmlspecialchars($tcari) . "</font></td></tr>";
                    } else {
                      echo "<tr><td colspan='6' align='center'>Ditampilkan <font color='green'>$n</font> data.</td></tr>";
                    }
                  }
                  ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
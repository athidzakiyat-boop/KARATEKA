<?php
$userId        = (int)($_SESSION['atlet_id'] ?? 0);
$pengumumanAll = $db->sql("SELECT * FROM pengumuman ORDER BY id DESC");
?>
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Pengumuman Latihan</h1>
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
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->

        <!--begin::App Content-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <?php if (empty($pengumumanAll)): ?>
              <div class="alert alert-info">Belum ada pengumuman dari Senpai.</div>
            <?php else: ?>
              <?php foreach ($pengumumanAll as $p):
                $id         = (int)$p['id'];
                $jumlahLike = $db->countWhere("pengumuman_like", ['pengumuman_id' => $id]);
                $sudahLike  = $db->countWhere("pengumuman_like", ['pengumuman_id' => $id, 'user_id' => $userId]);
                $komentarList = $db->sql(
                  "SELECT k.komentar, k.waktu, COALESCE(NULLIF(u.nama,''), u.user) AS user
                   FROM pengumuman_komentar k
                   JOIN users u ON k.user_id = u.id
                   WHERE k.pengumuman_id = $id
                   ORDER BY k.id DESC"
                );
              ?>
                <!--begin::Card Pengumuman-->
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title fw-bold"><?= htmlspecialchars($p['judul']) ?></h3>
                    <div class="card-tools">
                      <span class="badge text-bg-secondary"><?= htmlspecialchars($p['tanggal']) ?></span>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <?php if (!empty($p['gambar'])): ?>
                      <div class="mb-3">
                        <img src="../assets/img2/<?= rawurlencode(basename($p['gambar'])) ?>" alt="Gambar pengumuman" class="img-fluid rounded" style="max-height: 300px;">
                      </div>
                    <?php endif; ?>

                    <p class="mb-3"><?= nl2br(htmlspecialchars($p['isipengumuman'])) ?></p>

                    <!-- Tombol Like -->
                    <form method="post" action="./?page=tanggapi-pengumuman" class="mb-3">
                      <input type="hidden" name="pengumuman_id" value="<?= $id ?>">
                      <button type="submit" name="clike" class="btn <?= $sudahLike > 0 ? 'btn-danger' : 'btn-outline-danger' ?> btn-sm">
                        <i class="bi bi-heart-fill"></i> <?= $sudahLike > 0 ? 'Disukai' : 'Like' ?> (<?= (int)$jumlahLike ?>)
                      </button>
                    </form>

                    <!-- Form Komentar -->
                    <form method="post" action="./?page=tanggapi-pengumuman" class="mb-3">
                      <input type="hidden" name="pengumuman_id" value="<?= $id ?>">
                      <div class="input-group">
                        <input type="text" name="komentar" class="form-control" placeholder="Tulis komentar Anda..." maxlength="1000" required>
                        <button type="submit" name="ckomentar" class="btn btn-primary">
                          <i class="bi bi-send"></i> Kirim
                        </button>
                      </div>
                    </form>

                    <!-- Daftar Komentar -->
                    <?php if (!empty($komentarList)): ?>
                      <div class="border-top pt-2">
                        <small class="text-muted fw-bold d-block mb-2">Komentar (<?= count($komentarList) ?>):</small>
                        <?php foreach ($komentarList as $k): ?>
                          <div class="border rounded p-2 mb-2 bg-body-tertiary">
                            <strong><?= htmlspecialchars($k['user']) ?></strong>
                            <small class="text-muted">&middot; <?= htmlspecialchars($k['waktu']) ?></small>
                            <div><?= nl2br(htmlspecialchars($k['komentar'])) ?></div>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php endif; ?>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!--end::Card Pengumuman-->
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
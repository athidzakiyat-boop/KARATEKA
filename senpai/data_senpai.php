<?php
$daftarSenpai = $db->getWhere("users", ['role' => 'senpai']);
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Data Senpai</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Data Senpai</li>
            </ol>
          </nav>
        </div>
      </div>
    </div>
  </div>

  <div class="app-content">
    <div class="container-fluid">
      <div class="card">
        <div class="card-header">
          <h3 class="card-title">Daftar Akun Senpai</h3>
        </div>
        <div class="card-body">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Senpai</th>
                <th>Username</th>
                <th>Tingkatan Sabuk</th>
                <th>Role</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($daftarSenpai as $snp): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($snp['nama'] ?: $snp['user']) ?></td>
                <td><?= htmlspecialchars($snp['user']) ?></td>
                <td><?= htmlspecialchars($snp['sabuk'] ?? 'Hitam Dan I') ?></td>
                <td><span class="badge text-bg-primary"><?= htmlspecialchars($snp['role']) ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

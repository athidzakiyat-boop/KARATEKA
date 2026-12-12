<?php
$daftarAtlet = $db->getWhere("users", ['role' => 'atlet']);
?>
<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Data Atlet</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Data Atlet</li>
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
          <h3 class="card-title">Daftar Akun Atlet Dojo</h3>
        </div>
        <div class="card-body">
          <table class="table table-striped table-hover">
            <thead>
              <tr>
                <th>No</th>
                <th>Nama Atlet</th>
                <th>Username</th>
                <th>Tingkatan Sabuk</th>
                <th>Role</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; foreach ($daftarAtlet as $atl): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= htmlspecialchars($atl['nama'] ?: $atl['user']) ?></td>
                <td><?= htmlspecialchars($atl['user']) ?></td>
                <td><?= htmlspecialchars($atl['sabuk'] ?? 'Putih (Kyu 10)') ?></td>
                <td><span class="badge text-bg-success"><?= htmlspecialchars($atl['role']) ?></span></td>
              </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</main>

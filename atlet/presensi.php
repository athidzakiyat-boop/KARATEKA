<?php
$userId      = (int)($_SESSION['atlet_id'] ?? 0);
$profilAtlet = $db->get("users", ['id' => $userId]);
$namaLengkap = !empty($profilAtlet['nama']) ? $profilAtlet['nama'] : ($_SESSION['atlet_user'] ?? ($_SESSION['user'] ?? ''));

// Ambil data presensi milik atlet yang sedang login berdasarkan nama_atlet
$dataPresensi = $db->getWhere("presensi_latihan", ['nama_atlet' => $namaLengkap]);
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
                <h1 class="mb-0 fs-3">Presensi Saya</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Presensi Saya</li>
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
            <!--begin::Row-->
            <div class="row">
              <div class="col-12">
                <!--begin::Card-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Riwayat Kehadiran Latihan</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        aria-label="Collapse card"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        aria-label="Remove card"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <!-- /.card-header -->
                  <div class="card-body">
                    <div class="table-responsive">
                      <table class="table table-striped table-hover align-middle">
                        <thead>
                          <tr>
                            <th style="width: 60px;">No</th>
                            <th>Nama</th>
                            <th>Tingkatan Sabuk</th>
                            <th>Tanggal</th>
                            <th>Status Kehadiran</th>
                          </tr>
                        </thead>
                        <tbody>
                          <?php
                          $no = 0;
                          foreach ($dataPresensi as $d) {
                            $no++;
                            $badge = 'secondary';
                            if ($d['status'] == 'Hadir') $badge = 'success';
                            elseif ($d['status'] == 'Izin') $badge = 'info';
                            elseif ($d['status'] == 'Sakit') $badge = 'warning';
                            elseif ($d['status'] == 'Alpa') $badge = 'danger';
                            ?>
                            <tr>
                              <td><?= $no ?></td>
                              <td><?= htmlspecialchars($d['nama_atlet']) ?></td>
                              <td><?= htmlspecialchars($d['sabuk']) ?></td>
                              <td><?= htmlspecialchars($d['tanggal'] ?? '-') ?></td>
                              <td><span class="badge text-bg-<?= $badge ?>"><?= htmlspecialchars($d['status']) ?></span></td>
                            </tr>
                            <?php
                          }
                          if ($no == 0) {
                            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data presensi dari Senpai.</td></tr>";
                          }
                          ?>
                        </tbody>
                      </table>
                    </div>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!--end::Card-->
              </div>
              <!-- /.col -->
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
<?php
// Proses simpan presensi manual
if (isset($_POST['csimpan'])) {
    $nama   = trim($_POST['tnama'] ?? '');
    $sabuk  = trim($_POST['tsabuk'] ?? '');
    $status = $_POST['tstatus'] ?? 'Hadir';

    if ($nama !== '' && $sabuk !== '') {
        $db->insert("presensi_latihan", [
            'nama_atlet' => $nama,
            'sabuk'      => $sabuk,
            'status'     => $status
        ]);
    }
    echo "<script>window.location.assign('./?page=presensi');</script>";
    exit;
}

// Proses hapus baris presensi
if (isset($_GET['hapus'])) {
    $idHapus = (int)$_GET['hapus'];
    $db->del("presensi_latihan", ['id' => $idHapus]);
    echo "<script>window.location.assign('./?page=presensi');</script>";
    exit;
}

$dataPresensi = $db->sql("SELECT * FROM presensi_latihan ORDER BY id DESC");
?>
<main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
          <!--begin::Container-->
          <div class="container-fluid">
            <!--begin::Row-->
            <div class="row">
              <div class="col-sm-6">
                <h1 class="mb-0 fs-3">Presensi Atlet</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Presensi Atlet</li>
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
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Input Kehadiran</h3>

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
                    <form method="post" action="">
                      <table class="table">
                        <tr>
                          <td style="width: 220px;">Nama Atlet</td>
                          <td>
                            <input type="text" name="tnama" class="form-control" placeholder="ketik nama atlet" required>
                          </td>
                        </tr>
                        <tr>
                          <td>Tingkatan Sabuk</td>
                          <td>
                            <input type="text" name="tsabuk" class="form-control" placeholder="Contoh: Coklat" required>
                          </td>
                        </tr>
                        <tr>
                          <td>Status Kehadiran</td>
                          <td>
                            <select name="tstatus" class="form-select">
                              <option value="Hadir">Hadir</option>
                              <option value="Izin">Izin</option>
                              <option value="Sakit">Sakit</option>
                              <option value="Alpa">Alpa</option>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td></td>
                          <td>
                            <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                          </td>
                        </tr>
                      </table>
                    </form>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!--end::Card-->

                <!--begin::Card Daftar Presensi-->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Daftar Presensi Atlet</h3>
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
                            <th>Status Kehadiran</th>
                            <th style="width: 80px;">Opsi</th>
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
                              <td><span class="badge text-bg-<?= $badge ?>"><?= htmlspecialchars($d['status']) ?></span></td>
                              <td>
                                <a href="./?page=presensi&hapus=<?= (int)$d['id'] ?>" onclick="return confirm('Hapus data presensi ini?')" class="btn btn-danger btn-sm">
                                  <i class="bi bi-trash"></i>
                                </a>
                              </td>
                            </tr>
                            <?php
                          }
                          if ($no == 0) {
                            echo "<tr><td colspan='5' class='text-center text-muted'>Belum ada data presensi.</td></tr>";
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
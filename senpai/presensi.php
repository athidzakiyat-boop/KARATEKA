<?php
// Ambil daftar atlet yang sudah terdaftar di tabel users
$daftarAtlet = $db->getWhere("users", ['role' => 'atlet']);

// Proses simpan presensi dari pilihan dropdown atlet
if (isset($_POST['csimpan'])) {
    $atletId = (int)($_POST['tatlet'] ?? 0);
    $tanggal = $_POST['ttanggal'] ?? date('Y-m-d');
    $status  = $_POST['tstatus'] ?? 'Hadir';

    if ($atletId > 0) {
        $atlet = $db->get("users", ['id' => $atletId]);
        $nama  = !empty($atlet['nama']) ? $atlet['nama'] : ($atlet['user'] ?? '');
        $sabuk = $atlet['sabuk'] ?? '-';

        if ($nama !== '') {
            $db->insert("presensi_latihan", [
                'nama_atlet' => $nama,
                'sabuk'      => $sabuk,
                'tanggal'    => $tanggal,
                'status'     => $status
            ]);
        }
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
                            <select name="tatlet" id="pilih_atlet" class="form-select" required onchange="isiSabuk()">
                              <option value="">-- Pilih Nama Atlet --</option>
                              <?php foreach ($daftarAtlet as $a): 
                                $namaTampil = !empty($a['nama']) ? $a['nama'] : $a['user'];
                                $sabukAtlet = $a['sabuk'] ?? '-';
                              ?>
                                <option value="<?= (int)$a['id'] ?>" data-sabuk="<?= htmlspecialchars($sabukAtlet) ?>">
                                  <?= htmlspecialchars($namaTampil) ?>
                                </option>
                              <?php endforeach; ?>
                            </select>
                          </td>
                        </tr>
                        <tr>
                          <td>Tingkatan Sabuk</td>
                          <td>
                            <input type="text" id="tampil_sabuk" class="form-control" placeholder="Otomatis terisi sesuai atlet yang dipilih" readonly>
                          </td>
                        </tr>
                        <tr>
                          <td>Tanggal</td>
                          <td>
                            <input type="date" name="ttanggal" class="form-control" value="<?= date('Y-m-d') ?>" readonly>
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
                            <th>Tanggal</th>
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
                              <td><?= htmlspecialchars($d['tanggal'] ?? '-') ?></td>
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
                            echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data presensi.</td></tr>";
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

<script>
function isiSabuk() {
  const select = document.getElementById('pilih_atlet');
  const sabuk  = select.options[select.selectedIndex].getAttribute('data-sabuk') || '';
  document.getElementById('tampil_sabuk').value = sabuk;
}
</script>
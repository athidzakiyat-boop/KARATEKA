<?php
if (isset($_GET['aksi'])) {
  $id = $_GET['id'];
  if ($_GET['aksi'] == 'verifikasi') {
    $db->save("kas_bulanan", ['status' => 'Terverifikasi'], ['id' => $id]);
  } elseif ($_GET['aksi'] == 'tolak') {
    $db->save("kas_bulanan", ['status' => 'Ditolak'], ['id' => $id]);
  } elseif ($_GET['aksi'] == 'hapus') {
    $db->del("kas_bulanan", ['id' => $id]);
  }
  echo "<script>window.location.assign('./?page=kas');</script>";
}

$data = $db->show("kas_bulanan");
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
                <h3 class="mb-0">Verifikasi Uang Kas</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Verifikasi Kas</li>
                </ol>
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
                <!-- Default box -->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Data Pembayaran Kas Atlet</h3>

                    <div class="card-tools">
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-collapse"
                        title="Collapse"
                      >
                        <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
                        <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
                      </button>
                      <button
                        type="button"
                        class="btn btn-tool"
                        data-lte-toggle="card-remove"
                        title="Remove"
                      >
                        <i class="bi bi-x-lg"></i>
                      </button>
                    </div>
                  </div>
                  <div class="card-body">
                    <table class="table table-striped align-middle">
                      <thead>
                        <tr>
                          <th>No</th>
                          <th>Nama Atlet</th>
                          <th>Caption</th>
                          <th>Tanggal</th>
                          <th>Gambar</th>
                          <th>Status</th>
                          <th>opsi</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $no = 0;
                        foreach ($data as $d) {
                          $no++;
                        ?>
                        <tr>
                          <td><?php echo $no; ?></td>
                          <td><?php echo $d['nama_atlet']; ?></td>
                          <td><?php echo $d['caption']; ?></td>
                          <td><?php echo $d['tanggal']; ?></td>
                          <td>
                            <img src="../assets/bukti_kas/<?php echo $d['bukti']; ?>" width="100" class="rounded">
                          </td>
                          <td><?php echo $d['status']; ?></td>
                          <td>
                            <a href="./?page=kas&aksi=verifikasi&id=<?php echo $d['id']; ?>" class="btn btn-success btn-sm">Verifikasi</a>
                            <a href="./?page=kas&aksi=tolak&id=<?php echo $d['id']; ?>" class="btn btn-warning btn-sm">Tolak</a>
                          </td>
                        </tr>
                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
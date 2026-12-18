<?php
$id_atlet =$_SESSION['atlet_id'];
$profil =$db->get("users", ['id' => $id_atlet]);$nama = $profil['nama'];$today = date('Y-m-d');

if (isset($_POST['csimpan'])) {
  $caption =$_POST['tcaption'];
  $tanggal =$_POST['ttanggal'];
  $bukti =$_FILES['fbukti']['name'];
  $tmp =$_FILES['fbukti']['tmp_name'];

  move_uploaded_file($tmp, "../assets/bukti_kas/" . $bukti);

  $data = [
    'nama_atlet' => $nama,
    'caption' => $caption,
    'tanggal' => $tanggal,
    'bukti' => $bukti,
    'status' => 'Menunggu Verifikasi'
  ];

  $db->insert("kas_bulanan", $data);
  echo "<script>alert('Bukti pembayaran kas berhasil dikirim!'); window.location.assign('./?page=kas');</script>";
}

$data = $db->getWhere("kas_bulanan", ['nama_atlet' => $nama]);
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
                <h3 class="mb-0">Uang Kas Bulanan</h3>
              </div>
              <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                  <li class="breadcrumb-item"><a href="./">Home</a></li>
                  <li class="breadcrumb-item active" aria-current="page">Uang Kas</li>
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
                <div class="card mb-4">
                  <div class="card-header">
                    <h3 class="card-title">Kirim Bukti Pembayaran Kas</h3>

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
                    <form method="POST" action="" enctype="multipart/form-data">
                      <table class="table">
                        <tr>
                          <td>Nama Atlet</td>
                          <td><input type="text" name="tnama" class="form-control" value="<?php echo $nama; ?>" readonly></td>
                        </tr>
                        <tr>
                          <td>Caption</td>
                          <td><textarea name="tcaption" class="form-control" rows="3" required></textarea></td>
                        </tr>
                        <tr>
                          <td>Tanggal</td>
                          <td><input type="date" name="ttanggal" class="form-control" value="<?php echo $today; ?>" readonly></td>
                        </tr>
                        <tr>
                          <td>Bukti Gambar</td>
                          <td><input type="file" name="fbukti" class="form-control" required></td>
                        </tr>
                        <tr>
                          <td></td>
                          <td><button type="submit" name="csimpan" class="btn btn-primary">Simpan</button></td>
                        </tr>
                      </table>
                    </form>
                  </div>
                  <!-- /.card-body -->
                </div>
                <!-- /.card -->

                <!-- Default box -->
                <div class="card">
                  <div class="card-header">
                    <h3 class="card-title">Riwayat Pembayaran Kas Saya</h3>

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
                          <th>Caption</th>
                          <th>Tanggal</th>
                          <th>Gambar</th>
                          <th>Status</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php
                        $no = 0;
                        foreach ($data as $d) {$no++;
                        ?>
                        <tr>
                          <td><?php echo $no; ?></td>
                          <td><?php echo $d['caption']; ?></td>
                          <td><?php echo $d['tanggal']; ?></td>
                          <td>
                            <img src="../assets/bukti_kas/<?php echo $d['bukti']; ?>" width="100" class="rounded">
                          </td>
                          <td><?php echo $d['status']; ?></td>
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
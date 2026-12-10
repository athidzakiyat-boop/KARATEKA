<?php
if (isset($_POST['csimpan'])) {
    $tjudul   = $_POST['tjudul'];
    $tisi     = $_POST['tisi'];
    $ttanggal = $_POST['ttanggal'];

    $namafile = '';
    $tfile    = $_FILES['tfile'] ?? null;

    if ($tfile && $tfile['name'] != "" && $tfile['error'] == 0) {
        if (!is_dir("../assets/img2")) {
            mkdir("../assets/img2", 0777, true);
        }
        $namafile = time() . "_" . basename($tfile['name']);
        move_uploaded_file($tfile['tmp_name'], "../assets/img2/" . $namafile);
    }

    $db->insert("pengumuman", [
        'user_id'       => $_SESSION['senpai_id'] ?? null,
        'judul'         => $tjudul,
        'isipengumuman' => $tisi,
        'tanggal'       => $ttanggal,
        'gambar'        => $namafile
    ]);

    echo "<script>window.location.assign('./?page=pengumuman');</script>";
    exit;
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Tambah Pengumuman</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Tambah Pengumuman</li>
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
              <h3 class="card-title">Tambah Pengumuman</h3>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
                <table class="table">
                  <tr>
                    <td style="width: 220px;">Judul Pengumuman</td>
                    <td>
                      <input type="text" name="tjudul" class="form-control" required>
                    </td>
                  </tr>
                  <tr>
                    <td>Isi Pengumuman</td>
                    <td>
                      <textarea class="form-control" name="tisi" rows="5" required></textarea>
                    </td>
                  </tr>
                  <tr>
                    <td>Tanggal Pengumuman</td>
                    <td>
                      <input type="date" name="ttanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Lampiran Gambar</td>
                    <td>
                      <input type="file" name="tfile" class="form-control" accept="image/*">
                    </td>
                  </tr>
                  <tr>
                    <td></td>
                    <td>
                      <input type="submit" name="csimpan" value="Simpan" class="btn btn-success">
                      <a href="./?page=pengumuman" class="btn btn-secondary">Batal</a>
                    </td>
                  </tr>
                </table>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</main>
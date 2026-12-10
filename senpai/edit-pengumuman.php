<?php
$id   = $_GET['id'] ?? '';
$data = $db->get("pengumuman", ['id' => $id]);

if (isset($_POST['csimpan'])) {
    $tjudul   = $_POST['tjudul'];
    $tisi     = $_POST['tisi'];
    $ttanggal = $_POST['ttanggal'];

    $namafile   = $data['gambar'] ?? '';
    $tfile      = $_FILES['tfile'] ?? null;
    $uploadBaru = false;

    if ($tfile && $tfile['name'] != "" && $tfile['error'] == 0) {
        if (!is_dir("../assets/img2")) {
            mkdir("../assets/img2", 0777, true);
        }
        $namafile = time() . "_" . basename($tfile['name']);
        if (move_uploaded_file($tfile['tmp_name'], "../assets/img2/" . $namafile)) {
            $uploadBaru = true;
        }
    }

    if ($uploadBaru && !empty($data['gambar'])) {
        $pathLama = "../assets/img2/" . basename($data['gambar']);
        if (is_file($pathLama)) {
            unlink($pathLama);
        }
    }

    $db->save("pengumuman", [
        'judul'         => $tjudul,
        'isipengumuman' => $tisi,
        'tanggal'       => $ttanggal,
        'gambar'        => $namafile
    ], ['id' => $id]);

    echo "<script>window.location.assign('./?page=pengumuman');</script>";
    exit;
}
?>

<main class="app-main">
  <div class="app-content-header">
    <div class="container-fluid">
      <div class="row">
        <div class="col-sm-6">
          <h1 class="mb-0 fs-3">Edit Pengumuman</h1>
        </div>
        <div class="col-sm-6">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb float-sm-end">
              <li class="breadcrumb-item"><a href="./">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Edit Pengumuman</li>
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
              <h3 class="card-title">Edit Pengumuman</h3>
            </div>
            <div class="card-body">
              <form method="post" enctype="multipart/form-data">
                <table class="table">
                  <tr>
                    <td style="width: 220px;">Judul Pengumuman</td>
                    <td>
                      <input type="text" name="tjudul" class="form-control" required
                             value="<?= htmlspecialchars($data['judul'] ?? '') ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Isi Pengumuman</td>
                    <td>
                      <textarea class="form-control" name="tisi" rows="5" required><?= htmlspecialchars($data['isipengumuman'] ?? '') ?></textarea>
                    </td>
                  </tr>
                  <tr>
                    <td>Tanggal Pengumuman</td>
                    <td>
                      <input type="date" name="ttanggal" class="form-control" required
                             value="<?= htmlspecialchars(substr($data['tanggal'] ?? date('Y-m-d'), 0, 10)) ?>">
                    </td>
                  </tr>
                  <tr>
                    <td>Lampiran Gambar</td>
                    <td>
                      <input type="file" name="tfile" class="form-control" accept="image/*">
                      <?php if (!empty($data['gambar'])): ?>
                        <small class="text-muted">File saat ini: <?= htmlspecialchars($data['gambar']) ?> (kosongkan jika tidak ingin mengganti)</small>
                      <?php endif; ?>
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
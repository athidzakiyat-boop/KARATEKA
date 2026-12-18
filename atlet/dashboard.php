<?php
//error_reporting(0)
$userId =(int)($_SESSION['atlet_id'] ?? 0);
$namaAtlet = $_SESSION['atlet_user'] ?? ($_SESSION['user'] ?? 'Atlet');
$profilAtlet= $db->get("users", ['id' => $userId]);
$namaLengkap= !empty($profilAtlet['nama']) ? $profilAtlet['nama'] : $namaAtlet;
$sabukAtlet= $profilAtlet['sabuk'] ?? 'Putih (Kyu 10)';

$jmlPengumuman = count($db->show("pengumuman"));
$jmlKomentar= $db->countWhere("pengumuman_komentar", ['user_id' => $userId]);
$jmlLike = $db->countWhere("pengumuman_like", ['user_id' => $userId]);
$jmlHadir = $db->countWhere("presensi_latihan", ['nama_atlet' => $namaLengkap, 'status' => 'Hadir']);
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
                <h1 class="mb-0 fs-3">Dashboard Atlet</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="./">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                  </ol>
                </nav>
              </div>
            </div>
            <!--end::Row-->
          </div>
          <!--end::Container-->
        </div>
        <!--end::App Content Header-->
        <div class="app-content">
          <!--begin::Container-->
          <div class="container-fluid">
            <!-- Info boxes -->
            <div class="row">
              <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                  <span class="info-box-icon text-bg-primary shadow-sm">
                    <i class="bi bi-megaphone"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Pengumuman</span>
                    <span class="info-box-number"><?= (int)$jmlPengumuman ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->

              <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                  <span class="info-box-icon text-bg-success shadow-sm">
                    <i class="bi bi-clipboard-check"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Kehadiran Latihan</span>
                    <span class="info-box-number"><?= (int)$jmlHadir ?> Sesi</span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->

              <!-- fix for small devices only -->
              <!-- <div class="clearfix hidden-md-up"></div> -->

              <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                  <span class="info-box-icon text-bg-danger shadow-sm">
                    <i class="bi bi-heart-fill"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Pengumuman Disukai</span>
                    <span class="info-box-number"><?= (int)$jmlLike ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->

              <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                  <span class="info-box-icon text-bg-info shadow-sm">
                    <i class="bi bi-chat-dots"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Komentar Saya</span>
                    <span class="info-box-number"><?= (int)$jmlKomentar ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->
            </div>
            <!-- /.row -->

            <!--begin::Row-->
            <div class="row">
              <div class="col-md-12">
                <div class="card mb-4">
                  <div class="card-header">
                    <h5 class="card-title">
                      Selamat Datang, <?= htmlspecialchars($namaLengkap) ?>!
                      <span class="badge text-bg-warning ms-2">Sabuk: <?= htmlspecialchars($sabukAtlet) ?></span>
                    </h5>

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
                    Anda login sebagai Atlet Karate, 
                    <b>jangan lupa untuk membayar KAS BULANAN</b>
                    <div class="mt-3 d-flex flex-wrap gap-2">
                      <a href="./?page=pengumuman" class="btn btn-primary">
                        <i class="bi bi-megaphone"></i> Lihat Pengumuman
                      </a>
                      <a href="./?page=presensi" class="btn btn-outline-success">
                        <i class="bi bi-clipboard-check"></i> Cek Presensi Saya
                      </a>
                    </div>
                  </div>
                  <!-- ./card-body -->
                </div>
                <!-- /.card -->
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
<?php
$jmlPengumuman = count($db->show("pengumuman"));
$jmlKomentar   = count($db->show("pengumuman_komentar"));
$jmlLike       = count($db->show("pengumuman_like"));
$jmlAtlet      = $db->countWhere("users", ['role' => 'atlet']);
$namaSenpai    = $_SESSION['senpai_user'] ?? ($_SESSION['user'] ?? 'Senpai');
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
                <h1 class="mb-0 fs-3">Dashboard Senpai</h1>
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
                  <span class="info-box-icon text-bg-success shadow-sm">
                    <i class="bi bi-people"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Total Atlet</span>
                    <span class="info-box-number"><?= (int)$jmlAtlet ?></span>
                  </div>
                  <!-- /.info-box-content -->
                </div>
                <!-- /.info-box -->
              </div>
              <!-- /.col -->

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

              <!-- fix for small devices only -->
              <!-- <div class="clearfix hidden-md-up"></div> -->

              <div class="col-12 col-sm-6 col-md-3">
                <div class="info-box">
                  <span class="info-box-icon text-bg-danger shadow-sm">
                    <i class="bi bi-heart-fill"></i>
                  </span>

                  <div class="info-box-content">
                    <span class="info-box-text">Total Like Atlet</span>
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
                    <span class="info-box-text">Komentar Atlet</span>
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
                    <h5 class="card-title">Selamat Datang, <?= htmlspecialchars($namaSenpai) ?>!</h5>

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
                    selamat datang senpai
                    <div class="mt-3 d-flex flex-wrap gap-2">
                      <a href="./?page=tambah-pengumuman" class="btn btn-primary">
                        <i class="bi bi-plus-lg"></i> Tambah Pengumuman
                      </a>
                      <a href="./?page=pengumuman" class="btn btn-outline-secondary">
                        <i class="bi bi-list-ul"></i> Kelola Pengumuman
                      </a>
                      <a href="./?page=presensi" class="btn btn-outline-success">
                        <i class="bi bi-clipboard-check"></i> Input Presensi Atlet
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
<?php
//error_reporting(0);
session_start();
date_default_timezone_set("Asia/Jakarta");

if (!isset($_SESSION['senpai'])) {
  header("location: ../");
  exit;
}
require_once '../config.php';

$db = new Database();
$namaSenpai = $_SESSION['senpai_user'] ?? ($_SESSION['user'] ?? 'Senpai');
$page = $_GET['page'] ?? 'dashboard';
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>KARATEKA | Senpai</title>
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;
        if (root.getAttribute('data-lte-color-mode') === 'off') return;
        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try { stored = localStorage.getItem(STORAGE_KEY); } catch {}
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') resolved = stored;
        else if (authored === 'dark' || authored === 'light') resolved = authored;
        else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) resolved = 'dark';
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        if (resolved !== authored) root.setAttribute('data-lte-theme-resolved', '');
      })();
    </script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <link rel="stylesheet" href="../assets/css/adminlte.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
  </head>
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <div class="app-wrapper">
      <!-- Header -->
      <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
          <ul class="navbar-nav">
            <li class="nav-item">
              <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                <i class="bi bi-list"></i>
              </a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="./" class="nav-link">Dashboard</a>
            </li>
            <li class="nav-item d-none d-md-block">
              <a href="./?page=pengumuman" class="nav-link">Pengumuman </a>
            </li>
          </ul>

          <ul class="navbar-nav ms-auto">
            <li class="nav-item">
              <a class="nav-link" href="#" data-lte-toggle="fullscreen" aria-label="Toggle fullscreen">
                <i data-lte-icon="maximize" class="bi bi-arrows-fullscreen"></i>
                <i data-lte-icon="minimize" class="bi bi-fullscreen-exit d-none"></i>
              </a>
            </li>
            <li class="nav-item dropdown user-menu">
              <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <img src="../assets/img/user2-160x160.jpg" class="user-image rounded-circle shadow" alt="User" />
                <span class="d-none d-xl-inline"><?= htmlspecialchars($namaSenpai) ?></span>
              </a>
              <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
                <li class="user-header text-bg-primary">
                  <img src="../assets/img/user2-160x160.jpg" class="rounded-circle shadow" alt="User" />
                  <p>
                    <?= htmlspecialchars($namaSenpai) ?>
                    <small>Role: Senpai (Pelatih)</small>
                  </p>
                </li>
                <li class="user-footer">
                  <a href="./" class="btn btn-outline-secondary">Dashboard</a>
                  <a href="../logout.php" class="btn btn-outline-danger float-end">Keluar</a>
                </li>
              </ul>
            </li>
          </ul>
        </div>
      </nav>

      <!-- Sidebar -->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
          <a href="./" class="brand-link">
            <img src="../assets/img/karate.png" alt="Logo" class="brand-image opacity-90 shadow" />
          </a>
        </div>
        <div class="sidebar-wrapper">
          <nav class="mt-2" aria-label="Main navigation">
            <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false" id="navigation">
              <li class="nav-item">
                <a href="./" class="nav-link <?= $page == 'dashboard' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-speedometer"></i>
                  <p>Dashboard</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=data_senpai" class="nav-link <?= $page == 'data_senpai' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-person-badge"></i>
                  <p>Data Senpai</p>
                </a>
                <li class="nav-item">
                <a href="./?page=data_atlet" class="nav-link <?= $page == 'data_atlet' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-people"></i>
                  <p>Data Atlet</p>
                </a>
              </li>
              </li>
              <li class="nav-item">
                <a href="./?page=pengumuman" class="nav-link <?= in_array($page, ['pengumuman', 'tambah-pengumuman', 'edit-pengumuman']) ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-megaphone"></i>
                  <p>Pengumuman </p>
                </a>
              </li>
              <li class="nav-item">
                <a href="./?page=presensi" class="nav-link <?= $page == 'presensi' ? 'active' : '' ?>">
                  <i class="nav-icon bi bi-clipboard-check"></i>
                  <p>Presensi Atlet</p>
                </a>
              </li>
              <li class="nav-header">AKUN</li>
              <li class="nav-item">
                <a href="../logout.php" class="nav-link">
                  <i class="nav-icon bi bi-box-arrow-right"></i>
                  <p>Logout</p>
                </a>
              </li>
            </ul>
          </nav>
        </div>
      </aside>

      <!-- App Main -->
      <?php require_once "route.php"; ?>

      <!-- Footer -->
      <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Sistem Manajemen Dojo Karate</div>
        <strong>KARATEKA &copy; <?= date('Y') ?></strong>
      </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="../assets/js/adminlte.js"></script>
    <script>
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector('.sidebar-wrapper');
        if (sidebarWrapper && globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined && window.innerWidth > 992) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: { theme: 'os-theme-light', autoHide: 'leave', clickScroll: true }
          });
        }
      });
    </script>
  </body>
</html>
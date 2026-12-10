<?php
session_start();
//error_reporting(0);

if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
  if (isset($_SESSION['admin'])) {
    header("location: ./admin");
    exit;
  } elseif (isset($_SESSION['senpai'])) {
    header("location: ./senpai");
    exit;
  } elseif (isset($_SESSION['atlet'])) {
    header("location: ./atlet");
    exit;
  }
}

require_once 'config.php';
$db = new Database();
$error = "";

if (isset($_POST['clogin'])) {
  $user = trim($_POST['tuser'] ?? '');
  $rawPass = $_POST['tpass'] ?? '';
  $passMd5 = md5($rawPass);

  $data = $db->get("users", ['user' => $user]);

  if ($data && ($data['pass'] === $passMd5 || password_verify($rawPass, $data['pass']) || $data['pass'] === $rawPass)) {
    session_regenerate_id(true);
    $role = $data['role'];
    $_SESSION['login'] = true;
    $_SESSION['user_id'] = $data['id'];
    $_SESSION['user'] = $data['user'];
    $_SESSION['nama'] = $data['nama'] ?: $data['user'];
    $_SESSION['role'] = $role;

    if ($role == "admin") {
      $_SESSION['admin'] = true;
      $_SESSION['admin_id'] = $data['id'];
      $_SESSION['admin_user'] = $data['nama'] ?: $data['user'];
      header("location: ./admin");
      exit;
    } elseif ($role == "senpai") {
      $_SESSION['senpai'] = true;
      $_SESSION['senpai_id'] = $data['id'];
      $_SESSION['senpai_user'] = $data['nama'] ?: $data['user'];
      header("location: ./senpai");
      exit;
    } elseif ($role == "atlet") {
      $_SESSION['atlet'] = true;
      $_SESSION['atlet_id'] = $data['id'];
      $_SESSION['atlet_user'] = $data['nama'] ?: $data['user'];
      header("location: ./atlet");
      exit;
    }
  } else {
    $error = "Username atau password salah!";
  }
}
?>
<!doctype html>
<html lang="id">
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>KARATEKA - Login Dojo</title>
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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="./assets/css/adminlte.css" />
  </head>
  <body class="login-page bg-body-secondary">
    <main class="login-box">
      <div class="card card-outline card-primary">
        <div class="card-header text-center py-3">
          <a href="./index.php" class="text-white text-decoration-none d-inline-flex flex-column align-items-center">
            <img src="./assets/img/karate.png" alt="Logo Karate" style="max-height: 68px; width: auto;" class="mb-2">
          </a>
        </div>
        <div class="card-body login-card-body">
          <p class="login-box-msg">Masukkan Username dan Password</p>

          <?php if ($error !== ""): ?>
            <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
          <?php endif; ?>

          <form action="" method="post">
            <div class="input-group mb-2">
              <div class="form-floating">
                <input id="loginUsername" type="text" class="form-control" placeholder="Username" name="tuser" required autofocus />
                <label for="loginUsername">Username</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-person"></span>
              </div>
            </div>
            <div class="input-group mb-3">
              <div class="form-floating">
                <input id="loginPassword" type="password" class="form-control" placeholder="Password" name="tpass" required />
                <label for="loginPassword">Password</label>
              </div>
              <div class="input-group-text">
                <span class="bi bi-lock-fill"></span>
              </div>
            </div>
            <div class="row">
              <div class="col-8 d-inline-flex align-items-center">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" />
                  <label class="form-check-label" for="flexCheckDefault">Remember Me</label>
                </div>
              </div>
              <div class="col-4">
                <div class="d-grid gap-2">
                  <input type="submit" name="clogin" class="btn btn-primary" value="Masuk">
                </div>
              </div>
            </div>
          </form>
        </div>
      </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" crossorigin="anonymous"></script>
    <script src="./assets/js/adminlte.js"></script>
  </body>
</html>
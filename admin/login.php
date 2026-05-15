<?php
// ============================================
// admin/login.php
// Halaman login administrator
// ============================================

require_once '../config/session.php';
require_once '../config/database.php';

// Jika sudah login, redirect ke dashboard
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

// Proses form login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($password)) {
        $error = 'Username dan password harus diisi.';
    } else {
        // Cari admin di database (password MD5)
        $username_safe = mysqli_real_escape_string($conn, $username);
        $password_md5  = md5($password);

        $sql    = "SELECT * FROM admin WHERE username='$username_safe' AND password='$password_md5' LIMIT 1";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) === 1) {
            $admin = mysqli_fetch_assoc($result);
            setSession($admin);
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Username atau password salah.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login Admin — SIG Futsal Ternate</title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <style>
    *,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
    :root{
      --green-900:#0a3d1f;--green-800:#145a32;--green-700:#1a7a40;
      --green-600:#1e9e4f;--green-500:#22b55c;--green-400:#2ecc71;
      --green-100:#d4f5e2;--white:#ffffff;--gray-100:#f3f4f6;
      --gray-200:#e5e7eb;--gray-400:#9ca3af;--gray-600:#4b5563;
      --gray-800:#1f2937;--font:'Plus Jakarta Sans',sans-serif;
      --red:#ef4444;
    }
    body{
      font-family:var(--font);
      background:linear-gradient(135deg,var(--green-900) 0%,var(--green-700) 60%,var(--green-500) 100%);
      min-height:100vh;display:flex;align-items:center;justify-content:center;
      padding:1.5rem;
    }
    .login-card{
      background:var(--white);border-radius:20px;padding:2.5rem 2rem;
      width:100%;max-width:400px;
      box-shadow:0 20px 60px rgba(0,0,0,.25);
    }
    .login-logo{
      text-align:center;margin-bottom:1.75rem;
    }
    .login-logo .icon{
      width:64px;height:64px;
      background:linear-gradient(135deg,var(--green-700),var(--green-500));
      border-radius:18px;display:inline-flex;align-items:center;justify-content:center;
      font-size:1.8rem;color:var(--white);margin-bottom:1rem;
      box-shadow:0 4px 16px rgba(30,158,79,.35);
    }
    .login-logo h1{font-size:1.4rem;font-weight:800;color:var(--gray-800);}
    .login-logo p{font-size:.82rem;color:var(--gray-400);margin-top:.2rem;}
    .form-group{margin-bottom:1.1rem;}
    .form-label{
      display:block;font-size:.82rem;font-weight:700;
      color:var(--gray-600);margin-bottom:.45rem;
    }
    .input-wrap{position:relative;}
    .input-wrap i{
      position:absolute;left:.9rem;top:50%;transform:translateY(-50%);
      color:var(--gray-400);font-size:.9rem;
    }
    .form-control{
      width:100%;padding:.65rem .9rem .65rem 2.5rem;
      border:1.5px solid var(--gray-200);border-radius:10px;
      font-family:var(--font);font-size:.9rem;color:var(--gray-800);
      background:var(--gray-100);outline:none;transition:border-color .2s,background .2s;
    }
    .form-control:focus{border-color:var(--green-500);background:var(--white);}
    .alert-error{
      background:#fef2f2;border:1.5px solid #fecaca;color:var(--red);
      padding:.75rem 1rem;border-radius:10px;font-size:.85rem;
      display:flex;align-items:center;gap:.5rem;margin-bottom:1.2rem;
    }
    .btn-login{
      width:100%;padding:.75rem;
      background:linear-gradient(135deg,var(--green-700),var(--green-500));
      color:var(--white);border:none;border-radius:10px;
      font-family:var(--font);font-size:.95rem;font-weight:700;
      cursor:pointer;transition:opacity .2s;
      box-shadow:0 4px 16px rgba(30,158,79,.3);
    }
    .btn-login:hover{opacity:.9;}
    .back-link{
      display:block;text-align:center;margin-top:1.2rem;
      font-size:.82rem;color:var(--gray-400);text-decoration:none;
    }
    .back-link:hover{color:var(--green-700);}
    .hint{
      background:var(--green-100);border-radius:10px;padding:.75rem 1rem;
      font-size:.78rem;color:var(--green-800);margin-top:1rem;line-height:1.5;
    }
    .hint strong{display:block;margin-bottom:.2rem;}
  </style>
</head>
<body>

<div class="login-card">
  <div class="login-logo">
    <div class="icon"><i class="fas fa-futbol"></i></div>
    <h1>Admin Panel</h1>
    <p>SIG Futsal Ternate</p>
  </div>

  <?php if (!empty($error)): ?>
  <div class="alert-error">
    <i class="fas fa-exclamation-circle"></i>
    <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <!-- Form login -->
  <form method="POST" action="">
    <div class="form-group">
      <label class="form-label">Username</label>
      <div class="input-wrap">
        <i class="fas fa-user"></i>
        <input type="text" name="username" class="form-control"
               placeholder="Masukkan username"
               value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"
               required />
      </div>
    </div>
    <div class="form-group">
      <label class="form-label">Password</label>
      <div class="input-wrap">
        <i class="fas fa-lock"></i>
        <input type="password" name="password" class="form-control"
               placeholder="Masukkan password" required />
      </div>
    </div>
    <button type="submit" class="btn-login">
      <i class="fas fa-sign-in-alt" style="margin-right:.4rem;"></i>
      Masuk
    </button>
  </form>

  <!-- Petunjuk akun default -->
  <div class="hint">
    <strong>💡 Akun Default:</strong>
    Username: <code>admin</code> &nbsp;|&nbsp; Password: <code>admin123</code>
  </div>

  <a href="../index.php" class="back-link">
    <i class="fas fa-arrow-left"></i> Kembali ke Halaman Utama
  </a>
</div>

</body>
</html>

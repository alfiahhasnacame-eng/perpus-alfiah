<!-- <?php 
    if (isset($_POST['login'])) {
        $username=$_POST['username'];
        $password=$_POST['password'];

        if ($username=="admin" && $password=="123") {
            setcookie('login', "login berhasil", time() + 3600);
            // setcookie('user', $username, time() + 3600);

            header("location:dashboard.php");

        }else{
            $pesan="
                <div class='text-danger bg-danger-subtle px-4 py-3 rounded'>
                username dan password salah
                </div>
            ";
        }
        
    }
 ?>


<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Perpustakaan digital </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
     <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcf8faff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .login-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            height: 600px;
            display: flex;
        }

        /* Sisi Kiri: Visual */
        .login-sidebar {
            background: linear-gradient(135deg, #e54688ff 0%, #ed3a85ff 100%);
            width: 50%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .login-sidebar h1 { font-weight: 800; font-size: 2.5rem; margin-bottom: 1.5rem; }
        .login-sidebar p { opacity: 0.8; line-height: 1.6; }

        /* Sisi Kanan: Form */
        .login-form-section {
            width: 50%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #f0e2e6ff;
            background-color: #f0e2e6ff;
        }

        .form-control:focus {
            background-color: white;
            border-color: #e5468eff;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }

        .btn-login {
            background: #e54690ff;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #ca3869ff;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
        }

        .input-group-text {
            background: #fcf8f9ff;
            border: 1.5px solid #f0e2eaff;
            border-right: none;
            border-radius: 12px 0 0 12px;
        }

        .form-control-with-icon {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-sidebar { display: none; }
            .login-form-section { width: 100%; padding: 40px; }
            .login-container { max-width: 400px; height: auto; }
        }
    </style> 

</head>
<body>

<div class="login-container mx-3">
    <div class="login-sidebar">
        <div class="mb-4">
            <i class="bi bi-book-half" style="font-size: 3rem;"></i>
        </div>
        <h1>Perpus <br>Digital.</h1>
        <p>Selamat datang kembali! Kelola koleksi buku, data anggota, dan transaksi perpustakaan hanya dalam satu genggaman platform modern.</p>
        
        <div class="mt-5 pt-4 border-top border-white border-opacity-25">
            <small class="opacity-75">© 2026 Perpustakaan Digital v.2.0</small>
        </div>
    </div>

    <div class="login-form-section">
        <div class="mb-5">
            <h2 class="fw-bold text-dark">Login</h2>
            <p class="text-muted">Gunakan akun untuk masuk.</p>
        </div>

        <? $pesan ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase text-muted">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" class="form-control form-control-with-icon" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock text-muted"></i></span>
                    <input type="password" id="passwordInput" class="form-control form-control-with-icon" placeholder="Masukan Password" required>
                    <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword()" style="border-radius: 0 12px 12px 0; border: 1.5px solid #e2e8f0; border-left: none;">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label small" for="rememberMe">Ingat Saya</label>
                </div>
                <a href="#" class="text-decoration-none small fw-bold" style="color: #e54673ff;">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 mb-3" name="login">
                Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> -->


<?php 
    // Inisialisasi pesan kosong
    $pesan = "";

    if (isset($_POST['login'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username == "admin" && $password == "123") {
            // Jika berhasil
            setcookie('login', "login berhasil", time() + 3600);
            
            // Menampilkan pesan sukses sebelum pindah halaman (opsional)
            // Atau langsung redirect seperti kode awalmu:
            header("location:dashboard.php");
            exit; 

        } else {
            // Jika gagal
            $pesan = "
                <div class='alert alert-danger border-0 shadow-sm mb-4'>
                    <i class='bi bi-exclamation-triangle-fill me-2'></i>
                    Username atau password salah!
                </div>
            ";
        }
    }
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Perpustakaan digital </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fcf8faff;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            overflow: hidden;
        }

        .login-container {
            background: white;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.08);
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            height: 600px;
            display: flex;
        }

        .login-sidebar {
            background: linear-gradient(135deg, #e54688ff 0%, #ed3a85ff 100%);
            width: 50%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: white;
            position: relative;
        }

        .login-sidebar h1 { font-weight: 800; font-size: 2.5rem; margin-bottom: 1.5rem; }
        .login-sidebar p { opacity: 0.8; line-height: 1.6; }

        .login-form-section {
            width: 50%;
            padding: 60px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-control {
            padding: 12px 16px;
            border-radius: 12px;
            border: 1.5px solid #f0e2e6ff;
            background-color: #f0e2e6ff;
        }

        .form-control:focus {
            background-color: white;
            border-color: #e5468eff;
            box-shadow: 0 0 0 4px rgba(229, 70, 144, 0.1);
        }

        .btn-login {
            background: #e54690ff;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #ca3869ff;
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(229, 70, 144, 0.2);
        }

        .input-group-text {
            background: #fcf8f9ff;
            border: 1.5px solid #f0e2eaff;
            border-right: none;
            border-radius: 12px 0 0 12px;
        }

        .form-control-with-icon {
            border-left: none;
            border-radius: 0 12px 12px 0;
        }

        @media (max-width: 768px) {
            .login-sidebar { display: none; }
            .login-form-section { width: 100%; padding: 40px; }
            .login-container { max-width: 400px; height: auto; }
        }
    </style> 
</head>
<body>

<div class="login-container mx-3">
    <div class="login-sidebar">
        <div class="mb-4">
            <i class="bi bi-book-half" style="font-size: 3rem;"></i>
        </div>
        <h1>Perpus <br>Digital.</h1>
        <p>Selamat datang kembali! Kelola koleksi buku, data anggota, dan transaksi perpustakaan hanya dalam satu genggaman platform modern.</p>
        
        <div class="mt-5 pt-4 border-top border-white border-opacity-25">
            <small class="opacity-75">© 2026 Perpustakaan Digital v.2.0</small>
        </div>
    </div>

    <div class="login-form-section">
        <div class="mb-4">
            <h2 class="fw-bold text-dark">Login</h2>
            <p class="text-muted">Gunakan akun untuk masuk.</p>
        </div>

        <?= $pesan; ?>

        <form action="" method="POST">
            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase text-muted">Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person text-muted"></i></span>
                    <input type="text" name="username" class="form-control form-control-with-icon" placeholder="Masukkan username" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label small fw-bold text-uppercase text-muted">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-shield-lock text-muted"></i></span>
                    <input type="password" name="password" id="passwordInput" class="form-control form-control-with-icon" placeholder="Masukan Password" required style="border-right: none;">
                    <button class="btn btn-outline-secondary border-start-0" type="button" onclick="togglePassword()" style="border-radius: 0 12px 12px 0; border: 1.5px solid #f0e2e6ff; border-left: none; background: #f0e2e6ff;">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </button>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" id="rememberMe">
                    <label class="form-check-label small" for="rememberMe">Ingat Saya</label>
                </div>
                <a href="#" class="text-decoration-none small fw-bold" style="color: #e54673ff;">Lupa Password?</a>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-3" name="login">
                Masuk Sekarang <i class="bi bi-arrow-right ms-2"></i>
            </button>
        </form>
    </div>
</div>

<script>
    function togglePassword() {
        const passwordInput = document.getElementById('passwordInput');
        const toggleIcon = document.getElementById('toggleIcon');
        
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            toggleIcon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            passwordInput.type = 'password';
            toggleIcon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
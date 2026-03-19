<?php
// Logika PHP Sederhana (Tanpa Database)
$pesan_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $password = $_POST['password'];

    // Simulasi pengecekan: Jika nama 'admin' dan password '123'
    if ($nama == "admin" && $password == "123") {
        // Jika berhasil, arahkan ke halaman dashboard/tugas nomor 2
        header("Location: dashboard.php");
        exit();
    } else {
        $pesan_error = "Nama atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kolaborasa - Login</title>
    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            background: url('https://images.unsplash.com/photo-1441974231531-c6227db76b6e?ixlib=rb-1.2.1&auto=format&fit=crop&w=1351&q=80') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        /* Navbar */
        nav {
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
            background: rgba(210, 215, 180, 0.8); /* Warna krem kehijauan */
        }

        .logo { font-weight: bold; color: #2d3e2d; font-size: 24px; }
        .nav-links a { text-decoration: none; color: #2d3e2d; margin-left: 20px; font-size: 14px; }

        /* Container Login */
        .login-container {
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-box {
            display: flex;
            width: 800px;
            height: 450px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.2);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 15px 25px rgba(0,0,0,0.2);
        }

        /* Sisi Kiri (Form) */
        .login-form {
            flex: 1;
            padding: 40px;
            color: #2d3e2d;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-form h2 { margin-bottom: 20px; }
        
        .input-group { margin-bottom: 15px; }
        .input-group label { display: block; font-size: 12px; margin-bottom: 5px; font-weight: bold; }
        .input-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }

        .btn-login {
            background-color: #94a684; /* Warna hijau sage */
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
            font-weight: bold;
            margin-top: 10px;
        }

        .btn-google {
            background-color: white;
            border: 1px solid #ccc;
            padding: 10px;
            border-radius: 5px;
            width: 100%;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            font-size: 13px;
        }

        /* Sisi Kanan (Gambar) */
        .login-image {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1502082553048-f009c37129b9?ixlib=rb-1.2.1&auto=format&fit=crop&w=1350&q=80') center/cover;
        }

        .error { color: red; font-size: 12px; margin-bottom: 10px; }
    </style>
</head>
<body>

<nav>
    <div class="logo">Kolaborasa</div>
    <div class="nav-links">
        <a href="#">Login</a>
        <a href="register.php">Sign Up</a>
    </div>
</nav>

<div class="login-container">
    <div class="login-box">
        <div class="login-form">
            <h2>Welcome Back!</h2>
            
            <?php if($pesan_error) echo "<p class='error'>$pesan_error</p>"; ?>

            <form action="" method="POST">
                <div class="input-group">
                    <label>Nama</label>
                    <input type="text" name="nama" placeholder="Enter your name" required>
                </div>
                <div class="input-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Enter your password" required>
                </div>
                
                <div style="font-size: 11px; margin-bottom: 15px;">
                    <input type="checkbox"> Remember Me
                </div>

                <button type="submit" class="btn-login">Login</button>
                
                <button type="button" class="btn-google">
                    <img src="https://www.gstatic.com/images/branding/product/1x/gsa_512dp.png" width="15" style="margin-right: 10px;">
                    Sign in with Google
                </button>

                <p style="font-size: 12px; text-align: center; margin-top: 15px;">
                    Don't have an Account? <a href="register.php" style="color: #2d3e2d; font-weight: bold;">Sign up</a>
                </p>
            </form>
        </div>
        <div class="login-image"></div>
    </div>
</div>

</body>
</html>
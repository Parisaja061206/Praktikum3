<?php
// Inisialisasi variabel untuk menampung pesan error
$namaErr = $passwordErr = "";
$nama = $password = "";

// Cek apakah form telah disubmit menggunakan metode POST [cite: 113, 148]
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Fungsi pembersihan data input [cite: 151]
    function test_input($data) {
        return htmlspecialchars(stripslashes(trim($data)));
    }

    // Validasi Nama [cite: 152, 154]
    if (empty($_POST["name"])) {
        $namaErr = "Nama harus diisi";
    } else {
        $nama = test_input($_POST["name"]);
    }

    // Validasi Password [cite: 167, 169]
    if (empty($_POST["password"])) {
        $passwordErr = "Password harus diisi";
    } else {
        $password = test_input($_POST["password"]);
    }

    // Jika tidak ada error, simulasi login berhasil [cite: 177]
    if (empty($namaErr) && empty($passwordErr)) {
        // Karena belum menggunakan database[cite: 368], kita beri respon sederhana
        echo "<script>alert('Login Berhasil! Selamat datang, $nama');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kolaborasa - Login</title>
    <style>
        /* CSS untuk meniru UI pada gambar */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: url('image_7a7823.jpg') no-repeat center center fixed;
            background-size: cover;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .navbar {
            position: absolute;
            top: 0;
            width: 100%;
            display: flex;
            justify-content: space-between;
            padding: 20px 50px;
            box-sizing: border-box;
            color: #2d3e2d;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            display: flex;
            overflow: hidden;
            width: 800px;
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
        }
        .login-form {
            padding: 40px;
            width: 50%;
            color: #2d3e2d;
        }
        .login-image {
            width: 50%;
            background: url('forest_path.jpg') center; /* Ganti dengan asset lokal */
            background-size: cover;
        }
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        .btn-login {
            background-color: #8da382;
            color: white;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 5px;
            cursor: pointer;
            margin-top: 10px;
        }
        .btn-google {
            background-color: white;
            border: 1px solid #ccc;
            padding: 10px;
            width: 100%;
            border-radius: 5px;
            margin-top: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .error { color: red; font-size: 0.8em; }
    </style>
</head>
<body>

<div class="navbar">
    <div style="font-weight: bold; font-size: 24px;">Kolaborasa</div>
    <div>Login &nbsp; Sign Up</div>
</div>

<div class="login-card">
    <div class="login-form">
        <h2>Welcome Back!</h2>
        <form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
            <label>Nama</label>
            <input type="text" name="name" placeholder="Enter your name" value="<?php echo $nama; ?>">
            <span class="error"><?php echo $namaErr; ?></span>
            
            <label>Password</label>
            <input type="password" name="password" placeholder="Enter your password">
            <span class="error"><?php echo $passwordErr; ?></span>
            
            <div style="margin: 10px 0;">
                <input type="checkbox" name="remember"> Remember Me
            </div>
            
            <button type="submit" class="btn-login">Login</button>
            
            <button type="button" class="btn-google">
                <img src="https://upload.wikimedia.org/wikipedia/commons/5/53/Google_%22G%22_Logo.svg" width="20" style="margin-right:10px;">
                Sign in with Google
            </button>
        </form>
        <p style="font-size: 0.8em; text-align: center; margin-top: 20px;">
            Don't have an Account? <a href="register.php" style="color: #2d3e2d; font-weight: bold;">Sign up</a>
        </p>
    </div>
    <div class="login-image"></div>
</div>

</body>
</html>
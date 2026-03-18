<?php
$nama_tugas = $deskripsi = $prioritas = "";
$is_submitted = false;


if ($_SERVER["REQUEST_METHOD"] == "POST") {
   
    $nama_tugas = htmlspecialchars($_POST['nama_tugas']);
    $deskripsi = htmlspecialchars($_POST['deskripsi']);
    $prioritas = htmlspecialchars($_POST['prioritas']);
    
    
    $is_submitted = true;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Project UID - Create & Read</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; line-height: 1.6; background-color: #f4f7f6; color: #333; }
        .container { max-width: 700px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        h2 { border-bottom: 2px solid #3498db; padding-bottom: 10px; color: #2c3e50; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea, select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        input[type="submit"] { background-color: #3498db; color: white; border: none; padding: 12px 20px; border-radius: 5px; cursor: pointer; font-size: 16px; }
        input[type="submit"]:hover { background-color: #2980b9; }
        .result-box { margin-top: 30px; padding: 20px; background-color: #e8f4fd; border-left: 5px solid #3498db; border-radius: 5px; }
        .badge { display: inline-block; padding: 5px 10px; background: #34495e; color: #fff; border-radius: 4px; font-size: 0.8em; }
    </style>
</head>
<body>

<div class="container">
    <header>
        <h2>Manajemen Tugas: Project UID</h2>
        <p>Gunakan formulir ini untuk mensimulasikan penambahan data ke dalam sistem.</p>
    </header>

    <section class="form-section">
        <form method="post" action="">
            <div class="form-group">
                <label for="nama_tugas">Nama Tugas:</label>
                <input type="text" id="nama_tugas" name="nama_tugas" placeholder="Contoh: Membuat Persona Dinda" required>
            </div>

            <div class="form-group">
                <label for="prioritas">Tingkat Prioritas:</label>
                <select id="prioritas" name="prioritas">
                    <option value="Tinggi">Tinggi</option>
                    <option value="Sedang">Sedang</option>
                    <option value="Rendah">Rendah</option>
                </select>
            </div>

            <div class="form-group">
                <label for="deskripsi">Deskripsi Tugas:</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Jelaskan rincian pengerjaan tugas di sini..." required></textarea>
            </div>

            <input type="submit" value="Simpan Data">
        </form>
    </section>

    <?php if ($is_submitted): ?>
        <section class="result-box">
            <h3>Data yang Berhasil Ditambahkan (Read):</h3>
            <p><strong>Nama Tugas:</strong> <?php echo $nama_tugas; ?></p>
            <p><strong>Prioritas:</strong> <span class="badge"><?php echo $prioritas; ?></span></p>
            <p><strong>Deskripsi:</strong><br><?php echo nl2br($deskripsi); ?></p>
        </section>
    <?php endif; ?>
</div>

</body>
</html>
<?php 
session_start();
require_once 'config.php';

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$error = '';

if (isset($_POST['save'])) {
    $nim    = mysqli_real_escape_string($conn, $_POST['nim']);
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $prodi  = mysqli_real_escape_string($conn, $_POST['prodi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);

    $check_nim = mysqli_query($conn, "SELECT nim FROM mahasiswa WHERE nim='$nim'");
    
    if (mysqli_num_rows($check_nim) > 0) {
        $error = "NIM <strong>$nim</strong> sudah terdaftar! Gunakan NIM lain.";
    } else {
        if(isset($_FILES['gambar']['name']) && $_FILES['gambar']['name'] != "") {
            $foto   = $_FILES['gambar']['name'];
            $tmp    = $_FILES['gambar']['tmp_name'];
            $namaBaru = time() . "_" . $foto;

            move_uploaded_file($tmp, "uploads/" . $namaBaru);
        } else {
            $namaBaru = "default.jpg";
        }

        $sql = "INSERT INTO mahasiswa (nim, nama, prodi, alamat, gambar) VALUES (
            '$nim', '$nama', '$prodi', '$alamat', '$namaBaru'
        )";

        if(mysqli_query($conn, $sql)){
            header("Location: index.php?message=tambah_sukses");
            exit;
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data - SIKA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .card {
            width: 500px;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        }
        h2 {
            color: #667eea;
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 5px;
            font-weight: 600;
            color: #333;
        }
        input, select, textarea {
            width: 100%;
            padding: 10px;
            margin: 7px 0;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        button {
            background: #667eea;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            width: 100%;
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            margin-top: 20px;
            transition: all 0.3s;
        }
        button:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .back {
            display: inline-block;
            margin-bottom: 10px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .back:hover {
            text-decoration: underline;
        }
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #f5c6cb;
            margin-bottom: 15px;
        }
        .required {
            color: red;
        }
    </style>
</head>
<body>

<div class="card">
    <a href="index.php" class="back">Kembali</a>
    <h2 align="center"> Tambah Data Mahasiswa</h2>

    <?php if (!empty($error)): ?>
        <div class="alert-error">
             <?= $error ?>
        </div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        
        <label>NIM <span class="required">*</span></label>
        <input type="text" name="nim" required placeholder="">

        <label>Nama Lengkap <span class="required">*</span></label>
        <input type="text" name="nama" required placeholder="">

        <label>Program Studi <span class="required">*</span></label>
        <select name="prodi" required>
            <option value="">--Pilih Prodi--</option>
            <option value="Teknik Informatika">TI</option>
            <option value="Sistem Informasi">SI</option>
            <option value="Teknik Komputer">RPL</option>
        </select>

        <label>Alamat <span class="required">*</span></label>
        <textarea name="alamat" required placeholder=""></textarea>

        <label>Foto Mahasiswa (Opsional)</label>
        <input type="file" name="gambar" accept="image/*">
        <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, JPEG, PNG, GIF</small>

        <button type="submit" name="save"> Simpan Data</button>
    </form>

</div>

</body>
</html>
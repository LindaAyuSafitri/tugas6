<?php
session_start();
require_once 'config.php';

// Cek authentikasi
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$nim = isset($_GET['nim']) ? mysqli_real_escape_string($conn, $_GET['nim']) : '';

if (empty($nim)) {
    header('Location: index.php');
    exit;
}

$data = mysqli_query($conn, "SELECT * FROM mahasiswa WHERE nim='$nim'");
$mhs  = mysqli_fetch_assoc($data);

if (!$mhs) {
    die("Data tidak ditemukan");
}

if (isset($_POST['update'])) {
    $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
    $prodi  = mysqli_real_escape_string($conn, $_POST['prodi']);
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $gambar_lama = $mhs['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != '') {
        $namaFile = time() . "_" . $_FILES['gambar']['name'];
        move_uploaded_file($_FILES['gambar']['tmp_name'], "uploads/" . $namaFile);
        if ($gambar_lama != 'default.jpg' && file_exists("uploads/" . $gambar_lama)) {
            unlink("uploads/" . $gambar_lama);
        }
    } else {
        $namaFile = $gambar_lama;
    }

    $query = "UPDATE mahasiswa SET 
                nama='$nama', 
                prodi='$prodi', 
                alamat='$alamat',
                gambar='$namaFile'
              WHERE nim='$nim'";

    if (mysqli_query($conn, $query)) {
        header("Location: index.php?message=edit_sukses");
        exit;
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data SIKA</title>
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
            background: white; 
            padding: 30px; 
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
            margin: 6px 0; 
            border-radius: 8px; 
            border: 2px solid #e0e0e0;
            font-size: 14px;
            transition: border 0.3s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        input[disabled] {
            background: #f5f5f5;
            cursor: not-allowed;
        }
        textarea {
            min-height: 80px;
            resize: vertical;
        }
        .img-preview {
            border-radius: 8px; 
            margin: 10px 0;
            border: 2px solid #e0e0e0;
        }
        button {
            padding: 12px 24px; 
            border: none; 
            border-radius: 8px; 
            background: #667eea; 
            color: white; 
            cursor: pointer;
            font-size: 16px;
            font-weight: 600;
            width: 100%;
            margin-top: 20px;
            transition: all 0.3s;
        }
        button:hover {
            background: #5568d3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .back-link {
            display: inline-block;
            margin-bottom: 15px;
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }
        .back-link:hover {
            text-decoration: underline;
        }
        .required {
            color: red;
        }
    </style>
</head>
<body>

<div class="card">
    <a href="index.php" class="back-link"> Kembali ke Dashboard</a>
    <h2> Edit Data Mahasiswa</h2>

    <form method="POST" enctype="multipart/form-data">

        <label>NIM</label>
        <input type="text" value="<?= htmlspecialchars($mhs['nim']); ?>" disabled>
        <small style="color: #666; display: block; margin-top: 5px;">NIM tidak dapat diubah</small>

        <label>Nama Lengkap <span class="required">*</span></label>
        <input type="text" name="nama" value="<?= htmlspecialchars($mhs['nama']); ?>" required>

        <label>Program Studi <span class="required">*</span></label>
        <select name="prodi" required>
            <option value="">--Pilih Prodi--</option>
            <option value="Teknik Informatika" <?= ($mhs['prodi']=="Teknik Informatika")?"selected":"" ?>>Teknik Informatika</option>
            <option value="Sistem Informasi" <?= ($mhs['prodi']=="Sistem Informasi")?"selected":"" ?>>Sistem Informasi</option>
            <option value="Teknik Komputer" <?= ($mhs['prodi']=="Teknik Komputer")?"selected":"" ?>>Teknik Komputer</option>
        </select>

        <label>Alamat <span class="required">*</span></label>
        <textarea name="alamat" required><?= htmlspecialchars($mhs['alamat']); ?></textarea>

        <label>Foto Saat Ini</label>
        <?php 
        $img_path = "uploads/" . ($mhs['gambar'] ? $mhs['gambar'] : 'default.jpg');
        if (file_exists($img_path)):
        ?>
            <img src="<?= $img_path ?>" width="150" class="img-preview">
        <?php else: ?>
            <img src="uploads/default.jpg" width="150" class="img-preview">
        <?php endif; ?>

        <label>Ganti Foto (Opsional)</label>
        <input type="file" name="gambar" accept="image/*">
        <small style="color: #666; display: block; margin-top: 5px;">Format: JPG, JPEG, PNG, GIF (Kosongkan jika tidak ingin mengubah)</small>

        <button type="submit" name="update"> Simpan Perubahan</button>
    </form>
</div>

</body>
</html>
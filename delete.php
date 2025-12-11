<?php
session_start();
require_once 'config.php';
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

$nim = isset($_GET['nim']) ? mysqli_real_escape_string($conn, $_GET['nim']) : '';

if (empty($nim)) {
    header('Location: index.php?message=error');
    exit;
}
$query = "SELECT gambar FROM mahasiswa WHERE nim = '$nim'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 0) {
    header('Location: index.php?message=error');
    exit;
}

$data = mysqli_fetch_assoc($result);
$delete_query = "DELETE FROM mahasiswa WHERE nim = '$nim'";

if (mysqli_query($conn, $delete_query)) {
    if ($data['gambar'] != 'default.jpg' && file_exists('uploads/' . $data['gambar'])) {
        unlink('uploads/' . $data['gambar']);
    }
    
    header('Location: index.php?message=hapus_sukses');
} else {
    header('Location: index.php?message=error');
}

mysqli_close($conn);
exit;
?>
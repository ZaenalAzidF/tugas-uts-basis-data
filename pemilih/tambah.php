<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $status = $_POST['status'];

    if ($conn_a) {
        $stmt = $conn_a->prepare("INSERT INTO pemilih (nik, nama, status) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $nik, $nama, $status);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Pemilih Berhasil Ditambahkan");
            exit();
        } else {
            $error_msg = "Gagal menyimpan data: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Tambah Pemilih</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Tambah Pemilih</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <form method="POST" class="form-group">
            <input type="text" name="nik" placeholder="NIK" required style="flex-basis: 100%;">
            <input type="text" name="nama" placeholder="Nama Lengkap" required style="flex-basis: 100%;">
            <select name="status" required style="flex-basis: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="Belum">Belum Memilih</option>
                <option value="Sudah">Sudah Memilih</option>
            </select>
            <button type="submit" name="simpan" class="btn btn-primary" style="margin-top: 10px;">Simpan</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>

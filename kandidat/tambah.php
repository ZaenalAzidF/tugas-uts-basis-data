<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $nomor_urut = $_POST['nomor_urut'];
    $nama = $_POST['nama'];
    $visi_misi = $_POST['visi_misi'];

    if ($conn_b) {
        $stmt = $conn_b->prepare("INSERT INTO kandidat (nomor_urut, nama, visi_misi) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $nomor_urut, $nama, $visi_misi);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Kandidat Berhasil Ditambahkan");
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
    <title>Tambah Kandidat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Tambah Kandidat</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <form method="POST" class="form-group">
            <input type="number" name="nomor_urut" placeholder="Nomor Urut" required style="flex-basis: 100%;">
            <input type="text" name="nama" placeholder="Nama Calon" required style="flex-basis: 100%;">
            <textarea name="visi_misi" placeholder="Visi Misi" required style="flex-basis: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px;"></textarea>
            <button type="submit" name="simpan" class="btn btn-primary" style="margin-top: 10px;">Simpan</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>

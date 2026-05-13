<?php
include '../koneksi.php';

if (isset($_POST['simpan'])) {
    $id_tps = $_POST['id_tps'];
    $id_calon = $_POST['id_calon'];
    $jumlah_suara = $_POST['jumlah_suara'];

    if ($conn_c) {
        $stmt = $conn_c->prepare("INSERT INTO rekap_suara (id_tps, id_calon, jumlah_suara) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $id_tps, $id_calon, $jumlah_suara);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Rekap Berhasil Ditambahkan");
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
    <title>Tambah Rekap Suara</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Tambah Rekap Suara</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <form method="POST" class="form-group">
            <input type="number" name="id_tps" placeholder="ID TPS" required style="flex-basis: 100%;">
            <input type="number" name="id_calon" placeholder="ID Calon" required style="flex-basis: 100%;">
            <input type="number" name="jumlah_suara" placeholder="Jumlah Suara" required style="flex-basis: 100%;">
            <button type="submit" name="simpan" class="btn btn-primary" style="margin-top: 10px;">Simpan</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
    </div>
</div>
</body>
</html>

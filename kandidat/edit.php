<?php
include '../koneksi.php';

if (isset($_GET['nomor_urut'])) {
    $nomor_urut = $_GET['nomor_urut'];
    if ($conn_b) {
        $stmt = $conn_b->prepare("SELECT nomor_urut, nama, visi_misi FROM kandidat WHERE nomor_urut = ?");
        $stmt->bind_param("i", $nomor_urut);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
    }
}

if (isset($_POST['update'])) {
    $nomor_urut_baru = $_POST['nomor_urut_baru'];
    $nama = $_POST['nama'];
    $visi_misi = $_POST['visi_misi'];
    $nomor_urut_lama = $_POST['nomor_urut_lama'];

    if ($conn_b) {
        $stmt = $conn_b->prepare("UPDATE kandidat SET nomor_urut = ?, nama = ?, visi_misi = ? WHERE nomor_urut = ?");
        $stmt->bind_param("issi", $nomor_urut_baru, $nama, $visi_misi, $nomor_urut_lama);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Kandidat Berhasil Diupdate");
            exit();
        } else {
            $error_msg = "Gagal mengupdate data: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Kandidat</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Edit Kandidat</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <?php if (isset($data)) { ?>
        <form method="POST" class="form-group">
            <input type="hidden" name="nomor_urut_lama" value="<?php echo htmlspecialchars($data['nomor_urut']); ?>">
            <input type="number" name="nomor_urut_baru" value="<?php echo htmlspecialchars($data['nomor_urut']); ?>" required style="flex-basis: 100%;">
            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required style="flex-basis: 100%;">
            <textarea name="visi_misi" required style="flex-basis: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; min-height: 100px;"><?php echo htmlspecialchars($data['visi_misi']); ?></textarea>
            <button type="submit" name="update" class="btn btn-primary" style="margin-top: 10px;">Update</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
        <?php } else { echo "<p>Data tidak ditemukan.</p>"; } ?>
    </div>
</div>
</body>
</html>

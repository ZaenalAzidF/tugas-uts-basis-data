<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($conn_c) {
        $stmt = $conn_c->prepare("SELECT id, id_tps, id_calon, jumlah_suara FROM rekap_suara WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
    }
}

if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $id_tps = $_POST['id_tps'];
    $id_calon = $_POST['id_calon'];
    $jumlah_suara = $_POST['jumlah_suara'];

    if ($conn_c) {
        $stmt = $conn_c->prepare("UPDATE rekap_suara SET id_tps = ?, id_calon = ?, jumlah_suara = ? WHERE id = ?");
        $stmt->bind_param("iiii", $id_tps, $id_calon, $jumlah_suara, $id);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Rekap Berhasil Diupdate");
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
    <title>Edit Rekap Suara</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Edit Rekap Suara</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <?php if (isset($data)) { ?>
        <form method="POST" class="form-group">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($data['id']); ?>">
            <input type="number" name="id_tps" value="<?php echo htmlspecialchars($data['id_tps']); ?>" required style="flex-basis: 100%;">
            <input type="number" name="id_calon" value="<?php echo htmlspecialchars($data['id_calon']); ?>" required style="flex-basis: 100%;">
            <input type="number" name="jumlah_suara" value="<?php echo htmlspecialchars($data['jumlah_suara']); ?>" required style="flex-basis: 100%;">
            <button type="submit" name="update" class="btn btn-primary" style="margin-top: 10px;">Update</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
        <?php } else { echo "<p>Data tidak ditemukan.</p>"; } ?>
    </div>
</div>
</body>
</html>

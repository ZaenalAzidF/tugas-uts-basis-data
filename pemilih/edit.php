<?php
include '../koneksi.php';

if (isset($_GET['nik'])) {
    $nik = $_GET['nik'];
    if ($conn_a) {
        $stmt = $conn_a->prepare("SELECT nik, nama, status FROM pemilih WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        $stmt->execute();
        $result = $stmt->get_result();
        $data = $result->fetch_assoc();
        $stmt->close();
    }
}

if (isset($_POST['update'])) {
    $nik = $_POST['nik'];
    $nama = $_POST['nama'];
    $status = $_POST['status'];
    $nik_lama = $_POST['nik_lama'];

    if ($conn_a) {
        $stmt = $conn_a->prepare("UPDATE pemilih SET nik = ?, nama = ?, status = ? WHERE nik = ?");
        $stmt->bind_param("ssss", $nik, $nama, $status, $nik_lama);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Pemilih Berhasil Diupdate");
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
    <title>Edit Pemilih</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
<div class="container">
    <div class="card">
        <h2>Edit Pemilih</h2>
        <?php if (isset($error_msg)) echo "<p class='error'>" . htmlspecialchars($error_msg) . "</p>"; ?>
        <?php if (isset($data)) { ?>
        <form method="POST" class="form-group">
            <input type="hidden" name="nik_lama" value="<?php echo htmlspecialchars($data['nik']); ?>">
            <input type="text" name="nik" value="<?php echo htmlspecialchars($data['nik']); ?>" required style="flex-basis: 100%;">
            <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required style="flex-basis: 100%;">
            <select name="status" required style="flex-basis: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px;">
                <option value="Belum" <?php if($data['status']=='Belum') echo 'selected'; ?>>Belum Memilih</option>
                <option value="Sudah" <?php if($data['status']=='Sudah') echo 'selected'; ?>>Sudah Memilih</option>
            </select>
            <button type="submit" name="update" class="btn btn-primary" style="margin-top: 10px;">Update</button>
            <a href="../index.php" class="btn btn-warning" style="margin-top: 10px;">Kembali</a>
        </form>
        <?php } else { echo "<p>Data tidak ditemukan.</p>"; } ?>
    </div>
</div>
</body>
</html>

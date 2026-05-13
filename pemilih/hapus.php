<?php
include '../koneksi.php';

if (isset($_GET['nik'])) {
    $nik = $_GET['nik'];

    if ($conn_a) {
        $stmt = $conn_a->prepare("DELETE FROM pemilih WHERE nik = ?");
        $stmt->bind_param("s", $nik);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Pemilih Berhasil Dihapus");
            exit();
        } else {
            echo "Gagal menghapus data: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<?php
include '../koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($conn_c) {
        $stmt = $conn_c->prepare("DELETE FROM rekap_suara WHERE id = ?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Rekap Berhasil Dihapus");
            exit();
        } else {
            echo "Gagal menghapus data: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

<?php
include '../koneksi.php';

if (isset($_GET['nomor_urut'])) {
    $nomor_urut = $_GET['nomor_urut'];

    if ($conn_b) {
        $stmt = $conn_b->prepare("DELETE FROM kandidat WHERE nomor_urut = ?");
        $stmt->bind_param("i", $nomor_urut);
        if ($stmt->execute()) {
            header("Location: ../index.php?pesan=Data Kandidat Berhasil Dihapus");
            exit();
        } else {
            echo "Gagal menghapus data: " . $stmt->error;
        }
        $stmt->close();
    }
}
?>

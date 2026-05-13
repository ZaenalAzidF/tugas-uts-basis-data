<?php

// ===============================
// KONFIGURASI HOST
// ===============================

$host_a = "192.168.1.10"; // Server Pemilih
$host_b = "192.168.1.11"; // Server Calon
$host_c = "localhost";    // Server Pemantau

$user = "root";
$pass = "";



// ===============================
// KONEKSI SERVER PEMILIH
// ===============================

$conn_a = mysqli_connect(
    $host_a,
    $user,
    $pass,
    "db_pemilih"
);



// ===============================
// KONEKSI SERVER CALON
// ===============================

$conn_b = mysqli_connect(
    $host_b,
    $user,
    $pass,
    "db_calon"
);



// ===============================
// KONEKSI SERVER PEMANTAU
// ===============================

$conn_c = mysqli_connect(
    $host_c,
    $user,
    $pass,
    "db_pantau"
);



// ===============================
// CEK KONEKSI
// ===============================

if (!$conn_a) {
    echo "Koneksi Server Pemilih Gagal <br>";
}

if (!$conn_b) {
    echo "Koneksi Server Calon Gagal <br>";
}

if (!$conn_c) {
    die("Koneksi Server Pemantau Gagal");
}

echo "Server Pemantau Aktif";

?>
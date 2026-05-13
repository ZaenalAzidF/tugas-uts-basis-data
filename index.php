<?php 
include 'koneksi.php'; 

// Fetch Summary Stats
$total_pemilih = 0;
$sudah_memilih = 0;
$total_kandidat = 0;

if ($conn_a) {
    $res = $conn_a->query("SELECT COUNT(*) as tot, SUM(IF(status='Sudah', 1, 0)) as sudah FROM pemilih");
    if ($res) {
        $row = $res->fetch_assoc();
        $total_pemilih = $row['tot'];
        $sudah_memilih = $row['sudah'] ? $row['sudah'] : 0;
    }
}

if ($conn_b) {
    $res = $conn_b->query("SELECT COUNT(*) as tot FROM kandidat");
    if ($res) {
        $row = $res->fetch_assoc();
        $total_kandidat = $row['tot'];
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pilkades Terdistribusi</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="script.js"></script>
</head>
<body>

<nav class="navbar fade-in">
    <div class="nav-brand"><i class="fa-solid fa-check-to-slot"></i> Pilkades Dashboard</div>
    <ul class="nav-links">
        <li><a href="#pemilih">Pemilih</a></li>
        <li><a href="#kandidat">Kandidat</a></li>
        <li><a href="#rekap">Rekap Suara</a></li>
    </ul>
</nav>

<div class="header fade-in">
    <h1>Sistem Basis Data Terdistribusi</h1>
    <p>Dashboard Pusat Pemilihan Kepala Desa</p>
</div>

<!-- Toast Notification -->
<?php if (isset($_GET['pesan'])): ?>
    <div class="toast-notification" id="toast">
        <i class="fa-solid fa-circle-check"></i> <?php echo htmlspecialchars($_GET['pesan']); ?>
    </div>
<?php endif; ?>

<div class="container">
    
    <!-- Summary Widgets -->
    <div class="summary-wrapper fade-in">
        <div class="summary-card">
            <div class="icon-box bg-blue"><i class="fa-solid fa-users"></i></div>
            <div class="info">
                <h3><?php echo $total_pemilih; ?></h3>
                <p>Total Pemilih</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="icon-box bg-green"><i class="fa-solid fa-user-check"></i></div>
            <div class="info">
                <h3><?php echo $sudah_memilih; ?></h3>
                <p>Sudah Memilih</p>
            </div>
        </div>
        <div class="summary-card">
            <div class="icon-box bg-orange"><i class="fa-solid fa-user-tie"></i></div>
            <div class="info">
                <h3><?php echo $total_kandidat; ?></h3>
                <p>Total Kandidat</p>
            </div>
        </div>
    </div>

    <!-- Bagian Server A -->
    <div class="card fade-in" id="pemilih">
        <div class="card-header">
            <h2><i class="fa-solid fa-users"></i> Data Pemilih (Server A)</h2>
            <a href="pemilih/tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
        </div>
        <table>
            <tr><th>NIK</th><th>Nama</th><th>Status</th><th>Aksi</th></tr>
            <?php 
            if ($conn_a) {
                $stmt = $conn_a->prepare("SELECT nik, nama, status FROM pemilih");
                $stmt->execute();
                $result = $stmt->get_result();
                while ($d = $result->fetch_assoc()) {
                    $badgeClass = ($d['status'] == 'Sudah') ? 'badge-success' : 'badge-danger';
                    echo "<tr>
                            <td>" . htmlspecialchars($d['nik']) . "</td>
                            <td>" . htmlspecialchars($d['nama']) . "</td>
                            <td><span class='badge {$badgeClass}'>" . htmlspecialchars($d['status']) . "</span></td>
                            <td>
                                <a href='pemilih/edit.php?nik=" . $d['nik'] . "' class='btn-action btn-warning' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <button onclick=\"konfirmasiHapus('pemilih/hapus.php?nik=" . $d['nik'] . "')\" class='btn-action btn-danger' title='Hapus'><i class='fa-solid fa-trash'></i></button>
                            </td>
                          </tr>";
                }
                $stmt->close();
            }
            ?>
        </table>
    </div>

    <!-- Bagian Server B -->
    <div class="card fade-in" id="kandidat">
        <div class="card-header">
            <h2><i class="fa-solid fa-user-tie"></i> Kandidat Kades (Server B)</h2>
            <a href="kandidat/tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Tambah</a>
        </div>
        <table>
            <tr><th>No Urut</th><th>Nama Calon</th><th>Visi Misi</th><th>Aksi</th></tr>
            <?php 
            if ($conn_b) {
                $stmt = $conn_b->prepare("SELECT nomor_urut, nama, visi_misi FROM kandidat");
                $stmt->execute();
                $result = $stmt->get_result();
                while ($d = $result->fetch_assoc()) {
                    echo "<tr>
                            <td><span class='badge badge-primary'>#" . htmlspecialchars($d['nomor_urut']) . "</span></td>
                            <td><strong>" . htmlspecialchars($d['nama']) . "</strong></td>
                            <td>" . htmlspecialchars($d['visi_misi']) . "</td>
                            <td>
                                <a href='kandidat/edit.php?nomor_urut=" . $d['nomor_urut'] . "' class='btn-action btn-warning' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <button onclick=\"konfirmasiHapus('kandidat/hapus.php?nomor_urut=" . $d['nomor_urut'] . "')\" class='btn-action btn-danger' title='Hapus'><i class='fa-solid fa-trash'></i></button>
                            </td>
                          </tr>";
                }
                $stmt->close();
            }
            ?>
        </table>
    </div>

    <!-- Bagian Server C -->
    <div class="card fade-in" id="rekap">
        <div class="card-header">
            <h2><i class="fa-solid fa-chart-simple"></i> Rekapitulasi Suara (Server C)</h2>
            <a href="rekap/tambah.php" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Input Rekap</a>
        </div>
        <table>
            <tr><th>ID</th><th>ID TPS</th><th>ID Calon</th><th>Hasil Suara</th><th>Aksi</th></tr>
            <?php 
            if ($conn_c) {
                $stmt = $conn_c->prepare("SELECT id, id_tps, id_calon, jumlah_suara FROM rekap_suara");
                $stmt->execute();
                $result = $stmt->get_result();
                while ($d = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($d['id']) . "</td>
                            <td>" . htmlspecialchars($d['id_tps']) . "</td>
                            <td>" . htmlspecialchars($d['id_calon']) . "</td>
                            <td><strong>" . htmlspecialchars($d['jumlah_suara']) . "</strong> Suara</td>
                            <td>
                                <a href='rekap/edit.php?id=" . $d['id'] . "' class='btn-action btn-warning' title='Edit'><i class='fa-solid fa-pen'></i></a>
                                <button onclick=\"konfirmasiHapus('rekap/hapus.php?id=" . $d['id'] . "')\" class='btn-action btn-danger' title='Hapus'><i class='fa-solid fa-trash'></i></button>
                            </td>
                          </tr>";
                }
                $stmt->close();
            }
            ?>
        </table>
    </div>

</div>
</body>
</html>

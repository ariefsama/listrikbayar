<?php
/**
 * Halaman Daftar Pelanggan
 *
 * Menampilkan semua pelanggan beserta informasi daya, dengan fitur pencarian,
 * serta opsi untuk menambah, mengedit data atau mengubah status pelanggan (aktif/nonaktif).
 *
 * @package   listrikbayar/admin
 * @author    Arief_sama <muhariffi@gmail.com>
 * @version   1.0
 */

include '../config/koneksi.php';

// Ambil semua data pelanggan & info daya dari tabel tarif
$cari = isset($_GET['cari']) ? trim($_GET['cari']) : '';

$query = "SELECT p.*, t.daya FROM pelanggan p
          JOIN tarif t ON p.id_tarif = t.id_tarif";

if (!empty($cari)) {
    $query .= " WHERE 
        p.username LIKE '%$cari%' OR 
        p.nomor_kwh LIKE '%$cari%' OR 
        p.nama_pelanggan LIKE '%$cari%'";
}

$result = mysqli_query($koneksi, $query);
?>

<?php include 'header.php'; ?>
<?php if (isset($_SESSION['pesan'])): ?>
    <div class="alert alert-<?= $_SESSION['jenis'] ?? 'info' ?> alert-dismissible fade show" role="alert">
        <?= $_SESSION['pesan'] ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php unset($_SESSION['pesan'], $_SESSION['jenis']); ?>
<?php endif; ?>


<h3 class="mb-4">👥 Data Pelanggan</h3>
<div class="row mb-3 align-items-center">
    <!-- Kiri: Tambah Pelanggan -->
    <div class="col-md-6">
        <a href="pelanggan_tambah.php" class="btn btn-success btn-sm">
            ➕ Tambah Pelanggan
        </a>
    </div>

    <!-- Kanan: Form Pencarian -->
    <div class="col-md-6 text-end">
        <form method="GET" class="d-flex justify-content-end">
            <input type="text" name="cari" class="form-control form-control-sm me-2"
                placeholder="Cari nama / username / KWH"
                value="<?= isset($_GET['cari']) ? htmlspecialchars($_GET['cari']) : '' ?>">
            <button type="submit" class="btn btn-primary btn-sm">🔍</button>
        </form>
    </div>
</div>


<!-- Tabel Pelanggan -->
<div class="table-responsive">
    <table class="table table-bordered table-striped table-sm">
        <thead class="table-dark text-center">
            <tr>
                <th>No</th>
                <th>Username</th>
                <th>Nomor KWH</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Daya (VA)</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1;
            while ($row = mysqli_fetch_assoc($result)) { ?>
                <tr>
                    <td class="text-center"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($row['username']) ?></td>
                    <td><?= $row['nomor_kwh'] ?></td>
                    <td><?= htmlspecialchars($row['nama_pelanggan']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td class="text-end"><?= number_format($row['daya']) ?> VA</td>
                    <td class="text-center"><?= ucfirst($row['status']) ?></td>
                    <td class="text-center">
                        <a href="pelanggan_edit.php?id=<?= $row['id_pelanggan'] ?>"
                            class="btn btn-warning btn-sm btn-sm py-0 px-2" title="Edit">
                            ✏️
                        </a>

                        <?php if ($row['status'] === 'aktif') { ?>
                            <a href="../proses/proses_pelanggan_status.php?id=<?= $row['id_pelanggan'] ?>&aksi=nonaktif"
                                class="btn btn-outline-danger btn-sm py-0 px-2"
                                onclick="return confirm('Nonaktifkan pelanggan ini?')" title="Nonaktifkan">
                                ❌
                            </a>
                        <?php } else { ?>
                            <a href="../proses/proses_pelanggan_status.php?id=<?= $row['id_pelanggan'] ?>&aksi=aktif"
                                class="btn btn-outline-success btn-sm py-0 px-2"
                                onclick="return confirm('Aktifkan kembali pelanggan ini?')" title="Aktifkan">
                                ✔️
                            </a>
                        <?php } ?>

                        <!-- Tombol Hapus -->
                        <a href="../proses/proses_pelanggan_hapus.php?id=<?= $row['id_pelanggan'] ?>"
                            class="btn btn-danger btn-sm py-0 px-2"
                            onclick="return confirm('⚠️ Yakin ingin menghapus akun pelanggan ini BESERTA semua data penggunaan dan tagihannya? Tindakan ini permanen.')"
                            title="Hapus Semua Data Pelanggan">
                            🗑️
                        </a>
                    </td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</div>

<a href="dashboard.php" class="btn btn-secondary mt-3">← Kembali ke Dashboard</a>

<?php include 'footer.php'; ?>
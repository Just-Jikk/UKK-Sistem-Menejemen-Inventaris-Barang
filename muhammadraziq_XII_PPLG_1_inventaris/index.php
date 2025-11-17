<?php
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_item'])) {
    $errors = [];

    $nama_barang = trim($_POST['nama_barang']);
    $kategori_id = $_POST['kategori_id'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = trim($_POST['satuan']);
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? null;

    if (empty($nama_barang)) $errors[] = "Nama barang harus diisi";
    if (empty($kategori_id)) $errors[] = "Kategori harus dipilih";
    if (!is_numeric($harga) || $harga < 0) $errors[] = "Harga harus berupa angka positif";
    if (!is_numeric($stok) || $stok < 0) $errors[] = "Stok harus berupa angka positif";
    if (empty($satuan)) $errors[] = "Satuan harus diisi";

    if (empty($errors)) {
        if ($tanggal_masuk) {
            $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, kategori_id, harga, stok, satuan, created_at) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nama_barang, $kategori_id, $harga, $stok, $satuan, $tanggal_masuk]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, kategori_id, harga, stok, satuan) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$nama_barang, $kategori_id, $harga, $stok, $satuan]);
        }
        header("Location: index.php?success=add");
        exit;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_item'])) {
    $errors_edit = [];

    $id = $_POST['id'];
    $nama_barang = trim($_POST['nama_barang']);
    $kategori_id = $_POST['kategori_id'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $satuan = trim($_POST['satuan']);
    $tanggal_masuk = $_POST['tanggal_masuk'] ?? null;

    if (empty($nama_barang)) $errors_edit[] = "Nama barang harus diisi";
    if (empty($kategori_id)) $errors_edit[] = "Kategori harus dipilih";
    if (!is_numeric($harga) || $harga < 0) $errors_edit[] = "Harga harus berupa angka positif";
    if (!is_numeric($stok) || $stok < 0) $errors_edit[] = "Stok harus berupa angka positif";
    if (empty($satuan)) $errors_edit[] = "Satuan harus diisi";

    if (empty($errors_edit)) {
        if ($tanggal_masuk) {
            $stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, kategori_id = ?, harga = ?, stok = ?, satuan = ?, created_at = ? WHERE id = ?");
            $stmt->execute([$nama_barang, $kategori_id, $harga, $stok, $satuan, $tanggal_masuk, $id]);
        } else {
            $stmt = $pdo->prepare("UPDATE barang SET nama_barang = ?, kategori_id = ?, harga = ?, stok = ?, satuan = ? WHERE id = ?");
            $stmt->execute([$nama_barang, $kategori_id, $harga, $stok, $satuan, $id]);
        }
        header("Location: index.php?success=edit");
        exit;
    }
}

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM barang WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: index.php?success=delete");
    exit;
}

$stmt = $pdo->query("
    SELECT b.*, k.nama_kategori
    FROM barang b
    LEFT JOIN kategori k ON b.kategori_id = k.id
    ORDER BY b.created_at DESC
");
$barang = $stmt->fetchAll();

$stmt_kategori = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori");
$kategori = $stmt_kategori->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">📦 Inventory System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.php">Barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categories.php">Kategori</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <?php if (isset($_GET['success'])): ?>
            <?php if ($_GET['success'] === 'add'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✓ Barang berhasil ditambahkan!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['success'] === 'edit'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✓ Barang berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php elseif ($_GET['success'] === 'delete'): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    ✓ Barang berhasil dihapus!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error Tambah Barang:</strong>
                <ul class="mb-0">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors_edit)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error Edit Barang:</strong>
                <ul class="mb-0">
                    <?php foreach ($errors_edit as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0">Daftar Barang</h4>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addItemModal">
                    + Tambah Barang
                </button>
            </div>

            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Satuan</th>
                            <th>Tanggal Masuk</th>
                            <th>Diperbarui</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($barang)): ?>
                            <tr>
                                <td colspan="10" class="text-center">Belum ada data barang</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($barang as $index => $item): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td><?= htmlspecialchars($item['nama_barang']) ?></td>
                                    <td><?= htmlspecialchars($item['nama_kategori'] ?? '-') ?></td>
                                    <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                    <td><?= $item['stok'] ?></td>
                                    <td><?= htmlspecialchars($item['satuan']) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['created_at'])) ?></td>
                                    <td><?= date('d/m/Y H:i', strtotime($item['updated_at'])) ?></td>
                                    <td>
                                        <?php if ($item['stok'] < 10): ?>
                                            <span class="badge badge-stock-low">Stok Rendah</span>
                                        <?php else: ?>
                                            <span class="badge badge-stock-ok">Stok Aman</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-primary" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editItemModal"
                                                data-id="<?= $item['id'] ?>"
                                                data-nama="<?= htmlspecialchars($item['nama_barang']) ?>"
                                                data-kategori="<?= $item['kategori_id'] ?>"
                                                data-harga="<?= $item['harga'] ?>"
                                                data-stok="<?= $item['stok'] ?>"
                                                data-satuan="<?= htmlspecialchars($item['satuan']) ?>"
                                                data-created="<?= date('d/m/Y H:i', strtotime($item['created_at'])) ?>"
                                                data-updated="<?= date('d/m/Y H:i', strtotime($item['updated_at'])) ?>">
                                            Edit
                                        </button>
                                        <a href="index.php?delete=<?= $item['id'] ?>" 
                                           class="btn btn-sm btn-danger" 
                                           onclick="return confirm('Yakin ingin menghapus barang ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal fade" id="addItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Barang Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="index.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" required>
                        </div>

                        <div class="mb-3">
                            <label for="kategori_id" class="form-label">Kategori</label>
                            <select class="form-select" id="kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="harga" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="harga" name="harga" required min="0">
                        </div>

                        <div class="mb-3">
                            <label for="stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="stok" name="stok" required min="0">
                        </div>

                        <div class="mb-3">
                            <label for="satuan" class="form-label">Satuan</label>
                            <input type="text" class="form-control" id="satuan" name="satuan" placeholder="pcs, kg, liter, dll" required>
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_masuk" class="form-label">Tanggal Masuk (Opsional)</label>
                            <input type="datetime-local" class="form-control" id="tanggal_masuk" name="tanggal_masuk">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="add_item" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" id="editItemModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Barang</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="index.php">
                    <input type="hidden" id="edit_id" name="id">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="edit_nama_barang" class="form-label">Nama Barang</label>
                            <input type="text" class="form-control" id="edit_nama_barang" name="nama_barang" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_kategori_id" class="form-label">Kategori</label>
                            <select class="form-select" id="edit_kategori_id" name="kategori_id" required>
                                <option value="">Pilih Kategori</option>
                                <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id'] ?>"><?= htmlspecialchars($kat['nama_kategori']) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="edit_harga" class="form-label">Harga</label>
                            <input type="number" class="form-control" id="edit_harga" name="harga" required min="0">
                        </div>

                        <div class="mb-3">
                            <label for="edit_stok" class="form-label">Stok</label>
                            <input type="number" class="form-control" id="edit_stok" name="stok" required min="0">
                        </div>

                        <div class="mb-3">
                            <label for="edit_satuan" class="form-label">Satuan</label>
                            <input type="text" class="form-control" id="edit_satuan" name="satuan" placeholder="pcs, kg, liter, dll" required>
                        </div>

                        <div class="mb-3">
                            <label for="edit_tanggal_masuk" class="form-label">Tanggal Masuk</label>
                            <input type="datetime-local" class="form-control" id="edit_tanggal_masuk" name="tanggal_masuk">
                        </div>

                        <hr>

                        <div class="mb-3">
                            <label class="form-label">Terakhir Diubah</label>
                            <div class="alert alert-info mb-0">
                                <small id="edit_updated_display"></small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="edit_item" class="btn btn-primary">Update</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        <?php if (!empty($errors)): ?>
        var addModal = new bootstrap.Modal(document.getElementById('addItemModal'));
        addModal.show();

        <?php if (isset($_POST['nama_barang'])): ?>
        document.getElementById('nama_barang').value = "<?= htmlspecialchars($_POST['nama_barang']) ?>";
        <?php endif; ?>
        <?php if (isset($_POST['kategori_id'])): ?>
        document.getElementById('kategori_id').value = "<?= htmlspecialchars($_POST['kategori_id']) ?>";
        <?php endif; ?>
        <?php if (isset($_POST['harga'])): ?>
        document.getElementById('harga').value = "<?= htmlspecialchars($_POST['harga']) ?>";
        <?php endif; ?>
        <?php if (isset($_POST['stok'])): ?>
        document.getElementById('stok').value = "<?= htmlspecialchars($_POST['stok']) ?>";
        <?php endif; ?>
        <?php if (isset($_POST['satuan'])): ?>
        document.getElementById('satuan').value = "<?= htmlspecialchars($_POST['satuan']) ?>";
        <?php endif; ?>
        <?php endif; ?>

        <?php if (!empty($errors_edit)): ?>
        var editModal = new bootstrap.Modal(document.getElementById('editItemModal'));
        editModal.show();
        
        document.getElementById('edit_id').value = "<?= htmlspecialchars($_POST['id']) ?>";
        document.getElementById('edit_nama_barang').value = "<?= htmlspecialchars($_POST['nama_barang']) ?>";
        document.getElementById('edit_kategori_id').value = "<?= htmlspecialchars($_POST['kategori_id']) ?>";
        document.getElementById('edit_harga').value = "<?= htmlspecialchars($_POST['harga']) ?>";
        document.getElementById('edit_stok').value = "<?= htmlspecialchars($_POST['stok']) ?>";
        document.getElementById('edit_satuan').value = "<?= htmlspecialchars($_POST['satuan']) ?>";
        <?php endif; ?>

        var editModal = document.getElementById('editItemModal');
        editModal.addEventListener('show.bs.modal', function (event) {
            var button = event.relatedTarget;

            var id = button.getAttribute('data-id');
            var nama = button.getAttribute('data-nama');
            var kategori = button.getAttribute('data-kategori');
            var harga = button.getAttribute('data-harga');
            var stok = button.getAttribute('data-stok');
            var satuan = button.getAttribute('data-satuan');
            var created = button.getAttribute('data-created');
            var updated = button.getAttribute('data-updated');

            document.getElementById('edit_id').value = id;
            document.getElementById('edit_nama_barang').value = nama;
            document.getElementById('edit_kategori_id').value = kategori;
            document.getElementById('edit_harga').value = harga;
            document.getElementById('edit_stok').value = stok;
            document.getElementById('edit_satuan').value = satuan;

            var createdDate = new Date(created.replace(/(\d+)\/(\d+)\/(\d+)\s(\d+):(\d+)/, '$3-$2-$1T$4:$5'));
            document.getElementById('edit_tanggal_masuk').value = createdDate.toISOString().slice(0, 16);

            document.getElementById('edit_updated_display').textContent = updated;
        });
    </script>
</body>
</html>
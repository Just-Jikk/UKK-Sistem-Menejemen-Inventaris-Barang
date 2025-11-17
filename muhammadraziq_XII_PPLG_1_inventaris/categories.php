<?php
require 'config.php';
$stmt = $pdo->query("SELECT k.*, (SELECT COUNT(*) FROM barang b WHERE b.kategori_id = k.id) as item_count FROM kategori k ORDER BY k.nama_kategori ASC");
$categories = $stmt->fetchAll();
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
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
                        <a class="nav-link" href="index.php">Barang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="categories.php">Kategori</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

  <div class="container mt-4">
    <a href="index.php" class="btn-back">Kembali ke Beranda</a>
    
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php if ($_GET['success'] === 'add'): ?>
                ✓ Kategori berhasil ditambahkan!
            <?php elseif ($_GET['success'] === 'edit'): ?>
                ✓ Kategori berhasil diperbarui!
            <?php elseif ($_GET['success'] === 'delete'): ?>
                ✓ Kategori berhasil dihapus!
            <?php endif; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            ✗ Terjadi kesalahan saat menghapus kategori!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    
    <div class="card p-4">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Daftar Kategori</h4>
        <a class="btn btn-success" href="add_category.php">+ Tambah Kategori</a>
      </div>
      
      <div class="table-responsive">
        <table class="table table-striped table-hover">
          <thead>
            <tr>
              <th>No</th>
              <th>Nama Kategori</th>
              <th>Deskripsi</th>
              <th>Jumlah Barang</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($categories): $i=1; foreach($categories as $k): ?>
              <tr>
                <td><?=$i++?></td>
                <td><?=htmlspecialchars($k['nama_kategori'])?></td>
                <td><?=htmlspecialchars($k['deskripsi'] ?? '-')?></td>
                <td><span class="badge bg-info"><?= (int)$k['item_count'] ?> barang</span></td>
                <td>
                  <a class="btn btn-sm btn-primary" href="edit_category.php?id=<?=$k['id']?>">Edit</a>
                  <a class="btn btn-sm btn-danger" href="delete_category.php?id=<?=$k['id']?>" onclick="return confirm('Hapus kategori ini? Barang yang menggunakan kategori ini akan menjadi tanpa kategori.')">Hapus</a>
                </td>
              </tr>
            <?php endforeach; else: ?>
              <tr><td colspan="5" class="text-center">Tidak ada kategori</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
  
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
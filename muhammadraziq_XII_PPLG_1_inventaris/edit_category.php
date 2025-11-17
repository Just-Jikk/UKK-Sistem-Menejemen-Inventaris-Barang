<?php
require 'config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if (!$id) { 
    header('Location: categories.php'); 
    exit; 
}

$stmt = $pdo->prepare("SELECT * FROM kategori WHERE id = ?");
$stmt->execute([$id]);
$cat = $stmt->fetch();

if (!$cat) { 
    header('Location: categories.php'); 
    exit; 
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    
    if ($name === '') $errors[] = 'Nama kategori tidak boleh kosong.';
    if (!$errors) {
        try {
            $stmt = $pdo->prepare("UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?");
            $stmt->execute([$name, $deskripsi, $id]);
            header('Location: categories.php?success=edit');
            exit;
        } catch(PDOException $e) {
            $errors[] = 'Gagal mengupdate kategori: ' . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Kategori</title>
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
        <a href="categories.php" class="btn-back">Kembali</a>
        
        <div class="card p-4">
            <h5>Edit Kategori</h5>
            <?php if($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0">
                    <?php foreach($errors as $e) echo '<li>'.htmlspecialchars($e).'</li>'; ?>
                </ul>
            </div>
            <?php endif; ?>
            
            <form method="post">
                <div class="mb-3">
                    <label class="form-label">Nama Kategori</label>
                    <input name="name" class="form-control" value="<?=htmlspecialchars($_POST['name'] ?? $cat['nama_kategori'])?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi (Opsional)</label>
                    <textarea name="deskripsi" class="form-control" rows="3"><?=htmlspecialchars($_POST['deskripsi'] ?? $cat['deskripsi'] ?? '')?></textarea>
                </div>
                <button class="btn btn-primary">Simpan</button> 
                <a class="btn btn-secondary" href="categories.php">Batal</a>
            </form>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
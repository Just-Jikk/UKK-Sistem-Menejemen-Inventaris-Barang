<?php
require 'config.php';

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    
    try {
        $stmt = $pdo->prepare("UPDATE barang SET kategori_id = NULL WHERE kategori_id = ?");
        $stmt->execute([$id]);
        
        $stmt = $pdo->prepare("DELETE FROM kategori WHERE id = ?");
        $stmt->execute([$id]);
        
        header('Location: categories.php?success=delete');
        exit;
    } catch(PDOException $e) {
        header('Location: categories.php?error=delete');
        exit;
    }
} else {
    header('Location: categories.php');
    exit;
}
?>
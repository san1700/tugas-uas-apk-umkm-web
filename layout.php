<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>UMKM App</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="index.php">UMKM App</a>
        <div class="d-flex">
            <a href="index.php?action=tambah" class="btn btn-outline-light">+ Tambah Produk</a>
        </div>
    </div>
</nav>

<div class="container">

<?php if (isset($_SESSION['admin'])): ?>
    <div class="text-end p-3">
        <span class="me-2">👋 Halo, <?= $_SESSION['admin'] ?></span>
        <a href="logout.php" class="btn btn-outline-danger btn-sm">Logout</a>
    </div>
<?php endif; ?>

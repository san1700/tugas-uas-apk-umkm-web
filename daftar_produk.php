<?php include 'view/layout.php'; ?>

<?php if (isset($_SESSION['success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?= $_SESSION['success']; unset($_SESSION['success']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<h2 class="mb-3">Daftar Produk</h2>

<!-- 🔍 Form Filter dan Pencarian -->
<form class="row g-3 mb-4" method="GET" action="index.php">
    <input type="hidden" name="action" value="index">
    <div class="col-md-4">
        <input type="text" class="form-control" name="search" placeholder="Cari nama produk..." value="<?= $_GET['search'] ?? '' ?>">
    </div>
    <div class="col-md-3">
        <select class="form-select" name="jenis">
            <option value="">Semua Jenis</option>
            <option value="makanan" <?= (($_GET['jenis'] ?? '') === 'makanan') ? 'selected' : '' ?>>Makanan</option>
            <option value="kerajinan" <?= (($_GET['jenis'] ?? '') === 'kerajinan') ? 'selected' : '' ?>>Kerajinan</option>
        </select>
    </div>
    <div class="col-md-2">
        <button type="submit" class="btn btn-outline-primary">Filter</button>
    </div>
    <div class="col-md-2">
        <a href="index.php" class="btn btn-outline-secondary">Reset</a>
    </div>
</form>

<!-- 📋 Tabel Produk -->
<table class="table table-bordered table-striped align-middle text-center">
    <thead class="table-dark">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Harga</th>
            <th>Jenis</th>
            <th>Deskripsi</th>
            <th>Gambar</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($this->produkList as $i => $produk): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= $produk->nama ?></td>
            <td>Rp<?= number_format($produk->harga) ?></td>
            <td><?= $produk instanceof Makanan ? 'Tahu' : ($produk instanceof Kerajinan ? 'Kerajinan' : 'Lainnya') ?></td>
            <td><?= $produk->deskripsi ?: '-' ?></td>
            <td>
                <?php if ($produk->gambar): ?>
                    <img src="<?= $produk->gambar ?>" alt="Gambar" width="100" class="img-thumbnail">
                <?php else: ?>
                    <span class="text-muted">Tidak ada</span>
                <?php endif; ?>
            </td>
            <td>
                <a href="index.php?action=edit&id=<?= $produk->id ?>" class="btn btn-sm btn-warning me-1">Edit</a>
                <a href="index.php?action=hapus&id=<?= $produk->id ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
            </td>
            </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php if ($totalPages > 1): ?>
<nav>
    <ul class="pagination justify-content-center">
        <?php for ($p = 1; $p <= $totalPages; $p++): ?>
            <li class="page-item <?= ($p == $currentPage) ? 'active' : '' ?>">
                <a class="page-link"
                   href="index.php?search=<?= urlencode($_GET['search'] ?? '') ?>&jenis=<?= urlencode($_GET['jenis'] ?? '') ?>&page=<?= $p ?>">
                   <?= $p ?>
                </a>
            </li>
        <?php endfor; ?>
    </ul>
</nav>
<?php endif; ?>

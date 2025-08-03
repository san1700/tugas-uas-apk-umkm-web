<?php include 'view/layout.php'; ?>

<div class="card shadow mb-5">
    <div class="card-header bg-warning text-dark">
        <h4 class="mb-0">Edit Produk</h4>
    </div>
    <div class="card-body">
        <form action="index.php?action=edit&id=<?= $produk['id'] ?>" method="post" enctype="multipart/form-data">
            <input type="hidden" name="gambar_lama" value="<?= $produk['gambar'] ?>">
            
            <div class="mb-3">
                <label for="nama" class="form-label">Nama Produk</label>
                <input type="text" class="form-control" name="nama" id="nama" value="<?= $produk['nama'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga Produk</label>
                <input type="number" class="form-control" name="harga" id="harga" value="<?= $produk['harga'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis Produk</label>
                <select name="jenis" id="jenis" class="form-select">
                    <option value="makanan" <?= $produk['jenis'] === 'makanan' ? 'selected' : '' ?>>Makanan</option>
                    <option value="kerajinan" <?= $produk['jenis'] === 'kerajinan' ? 'selected' : '' ?>>Kerajinan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" name="deskripsi" id="deskripsi" rows="3"><?= $produk['deskripsi'] ?></textarea>
            </div>

            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar Produk</label><br>
                <?php if ($produk['gambar']): ?>
                    <img src="<?= $produk['gambar'] ?>" alt="Gambar Produk" width="150" class="img-thumbnail mb-2"><br>
                <?php else: ?>
                    <span class="text-muted">Tidak ada gambar</span><br>
                <?php endif; ?>
                <input class="form-control" type="file" name="gambar" id="gambar" accept="image/*">
                <div class="form-text">Kosongkan jika tidak ingin mengubah gambar.</div>
            </div>

            <div class="d-flex justify-content-between">
                <a href="index.php" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-warning">Perbarui Produk</button>
            </div>
        </form>
    </div>
</div>

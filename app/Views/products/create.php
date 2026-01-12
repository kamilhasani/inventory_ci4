<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card shadow">
    <div class="card-body">
        <h3><?= isset($product) ? 'Edit Produk' : 'Tambah Produk' ?></h3>
        <form action="<?= isset($product) ? '/products/update/'.$product['id'] : '/products/store' ?>" method="post">
            <div class="mb-3">
                <label>Nama</label>
                <input type="text" name="name" class="form-control" value="<?= $product['name'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
                <label>Stock</label>
                <input type="number" name="stock" class="form-control" value="<?= $product['stock'] ?? '' ?>" required>
            </div>
            <div class="mb-3">
                <label>Harga</label>
                <input type="number" name="price" step="0.01" class="form-control" value="<?= $product['price'] ?? '' ?>" required>
            </div>
            <button type="submit" class="btn btn-primary"><?= isset($product) ? 'Update' : 'Simpan' ?></button>
            <a href="/products" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

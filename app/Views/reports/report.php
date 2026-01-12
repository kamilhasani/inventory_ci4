<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Laporan Inventaris</h2>

<!-- Form Filter Bulan & Tahun -->
<form method="get" class="row g-3 mb-3">
    <div class="col-auto">
        <label>Bulan</label>
        <select name="month" class="form-select">
            <?php for($m=1;$m<=12;$m++): ?>
                <option value="<?= $m ?>" <?= $m==$month?'selected':'' ?>>
                    <?= date('F', mktime(0,0,0,$m,1)) ?>
                </option>
            <?php endfor; ?>
        </select>
    </div>
    <div class="col-auto">
        <label>Tahun</label>
        <input type="number" name="year" class="form-control" value="<?= $year ?>">
    </div>
    <div class="col-auto align-self-end">
        <button class="btn btn-primary">Filter</button>
    </div>
</form>

<!-- Tombol Download PDF -->
<a href="/report/download?month=<?= $month ?>&year=<?= $year ?>" class="btn btn-success mb-3">Download PDF</a>

<!-- Table -->
<table id="inventoryTable" class="table table-striped table-bordered">
    <thead class="table-primary">
        <tr>
            <th>ID</th>
            <th>Nama Produk</th>
            <th>Stock</th>
            <th>Harga</th>
            <th>Tanggal Masuk</th>
        </tr>
    </thead>
    <tbody>
        <?php if(count($products) > 0): ?>
            <?php foreach($products as $p): ?>
                <tr>
                    <td><?= $p['id'] ?></td>
                    <td><?= $p['name'] ?></td>
                    <td><?= $p['stock'] ?></td>
                    <td><?= $p['price'] ?></td>
                    <td><?= $p['sold_at'] ?></td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr><td colspan="5" class="text-center">Tidak ada data</td></tr>
        <?php endif; ?>
    </tbody>
</table>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$(document).ready(function(){
    $('#inventoryTable').DataTable({
        "order": [[2, "desc"]] // default sort berdasarkan kolom stock DESC
    });
});
</script>
<?= $this->endSection() ?>

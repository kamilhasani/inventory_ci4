<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<h2>Dashboard Inventaris</h2>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="card text-white bg-primary mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Produk</h5>
                <p class="card-text fs-3"><?= $totalProducts ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-success mb-3">
            <div class="card-body">
                <h5 class="card-title">Total Stock</h5>
                <p class="card-text fs-3"><?= $totalStock ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-warning mb-3">
            <div class="card-body">
                <h5 class="card-title">Stok Terbanyak</h5>
                <p class="card-text fs-5"><?= $maxStockProduct['name'] ?> (<?= $maxStockProduct['stock'] ?>)</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-white bg-danger mb-3">
            <div class="card-body">
                <h5 class="card-title">Stok Tersedikit</h5>
                <p class="card-text fs-5"><?= $minStockProduct['name'] ?> (<?= $minStockProduct['stock'] ?>)</p>
            </div>
        </div>
    </div>
</div>

<!-- Chart Stok Produk -->
<div class="card mb-4">
    <div class="card-body">
        <canvas id="stockChart" height="100"></canvas>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('stockChart').getContext('2d');
const stockChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?= $labels ?>,
        datasets: [{
            label: 'Stock Produk',
            data: <?= $dataStock ?>,
            backgroundColor: 'rgba(54, 162, 235, 0.6)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        scales: {
            y: { beginAtZero: true }
        }
    }
});
</script>
<?= $this->endSection() ?>

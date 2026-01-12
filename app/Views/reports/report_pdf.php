<!DOCTYPE html>
<html>
<head>
    <title>Laporan Inventaris</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        h2, h4 { text-align: center; margin: 0; }
        .total { font-weight: bold; }
    </style>
</head>
<body>
    <h2>Laporan Inventaris</h2>
    <h4>Bulan <?= date('F', mktime(0,0,0,$month,1)) ?> <?= $year ?></h4>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama Produk</th>
                <th>Stock</th>
                <th>Harga</th>
                <th>Tanggal Masuk</th>
            </tr>
        </thead>
        <tbody>
            <?php $totalStock = 0; ?>
            <?php if(count($products) > 0): ?>
                <?php foreach($products as $p): ?>
                    <?php $totalStock += $p['stock']; ?>
                    <tr>
                        <td><?= $p['id'] ?></td>
                        <td><?= $p['name'] ?></td>
                        <td><?= $p['stock'] ?></td>
                        <td><?= number_format($p['price'],0,',','.') ?></td>
                        <td><?= $p['sold_at'] ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr class="total">
                    <td colspan="2">Total Stock</td>
                    <td><?= $totalStock ?></td>
                    <td colspan="2"></td>
                </tr>
            <?php else: ?>
                <tr><td colspan="5" style="text-align:center;">Tidak ada data</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>

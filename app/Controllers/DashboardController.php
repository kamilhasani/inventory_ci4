<?php
namespace App\Controllers;
use App\Models\ProductModel;

class DashboardController extends BaseController {

    public function index() {
        $model = new ProductModel();

        // Total produk
        $totalProducts = $model->countAllResults();

        // Total stock
        $totalStock = $model->selectSum('stock')->first();
        $totalStock = $totalStock['stock'];

        // Produk dengan stok terbanyak
        $maxStockProduct = $model->orderBy('stock', 'DESC')->first();

        // Produk dengan stok paling sedikit
        $minStockProduct = $model->orderBy('stock', 'ASC')->first();

        // Data untuk chart (nama produk & stock)
        $products = $model->findAll();
        $labels = array_column($products, 'name');
        $dataStock = array_column($products, 'stock');

        return view('dashboard/index', [
            'totalProducts' => $totalProducts,
            'totalStock' => $totalStock,
            'maxStockProduct' => $maxStockProduct,
            'minStockProduct' => $minStockProduct,
            'labels' => json_encode($labels),
            'dataStock' => json_encode($dataStock)
        ]);
    }
}

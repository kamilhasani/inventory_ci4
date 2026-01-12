<?php
namespace App\Controllers;
use App\Models\ProductModel;
use Dompdf\Dompdf;

class ReportController extends BaseController {

    public function report() {
        $model = new ProductModel();

        $month = $this->request->getGet('month') ?? date('m');
        $year  = $this->request->getGet('year') ?? date('Y');

        // Ambil semua produk di bulan & tahun tertentu
        $products = $model->where("MONTH(sold_at)", $month)
                          ->where("YEAR(sold_at)", $year)
                          ->findAll();

        return view('reports/report', [
            'products' => $products,
            'month' => $month,
            'year' => $year
        ]);
    }

    public function download() {
        $model = new ProductModel();
        $month = $this->request->getGet('month') ?? date('m');
        $year  = $this->request->getGet('year') ?? date('Y');

        $products = $model->where("MONTH(sold_at)", $month)
                          ->where("YEAR(sold_at)", $year)
                          ->findAll();

        $html = view('reports/report_pdf', [
            'products' => $products,
            'month' => $month,
            'year' => $year
        ]);

        $dompdf = new Dompdf();
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4','portrait');
        $dompdf->render();
        $dompdf->stream("laporan_inventaris_{$month}_{$year}.pdf", ['Attachment'=>1]);
    }
}

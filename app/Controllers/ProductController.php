<?php 
namespace App\Controllers;
use App\Models\ProductModel;

class ProductController extends BaseController {
    
    public function index() {
        $model = new ProductModel();
        $data['products'] = $model->findAll();
        return view('products/index', $data);
    }

    public function create() {
        return view('products/create');
    }

    public function store() {
        $model = new ProductModel();
        $model->save([
            'name' => $this->request->getVar('name'),
            'stock' => $this->request->getVar('stock'),
            'price' => $this->request->getVar('price')
        ]);
        return redirect()->to('/products');

        
    }

    public function edit($id) {
        $model = new ProductModel();
        $data['product'] = $model->find($id);
        return view('products/edit', $data);
    }

    public function update($id) {
        $model = new ProductModel();
        $model->update($id, [
            'name' => $this->request->getVar('name'),
            'stock' => $this->request->getVar('stock'),
            'price' => $this->request->getVar('price')
        ]);
        return redirect()->to('/products');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        if ($model->find($id)) {
            $model->delete($id);
            session()->setFlashdata('success', 'Produk berhasil dihapus!');
        } else {
            session()->setFlashdata('error', 'Produk tidak ditemukan!');
        }
        return redirect()->to('/products');
    }
    
}

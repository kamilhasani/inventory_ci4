function openAddModal() {
    document.getElementById('productForm').action = '/products/store';
    document.getElementById('productModalLabel').innerText = 'Tambah Produk';
    document.getElementById('productId').value = '';
    document.getElementById('productName').value = '';
    document.getElementById('productStock').value = '';
    document.getElementById('productPrice').value = '';
    document.getElementById('productDate').value = '';
}

function openEditModal(product) {
    document.getElementById('productForm').action = '/products/update/' + product.id;
    document.getElementById('productModalLabel').innerText = 'Edit Produk';
    document.getElementById('productId').value = product.id;
    document.getElementById('productName').value = product.name;
    document.getElementById('productStock').value = product.stock;
    document.getElementById('productPrice').value = product.price;
    document.getElementById('productDate').value = product.sold_at;
    var myModal = new bootstrap.Modal(document.getElementById('productModal'));
    myModal.show();
}

function openDeleteModal(product) {
    document.getElementById('deleteProductName').innerText = product.name;
    document.getElementById('deleteForm').action = '/products/delete/' + product.id;
    var myModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    myModal.show();
}

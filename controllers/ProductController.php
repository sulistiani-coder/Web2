<?php
require_once __DIR__ . '/../models/ProductModel.php';

class ProductController {
    private $model;

    public function __construct() {
        $this->model = new ProductModel();
    }

    public function index() {
        $products = $this->model->getAllProducts();
        include 'views/product_list.php';
    }

    public function create() {
        include 'views/product_form.php';
    }

    public function store() {
        $this->model->addProduct($_POST['name'], $_POST['price']);
        header("Location: index.php?action=index");
    }

    public function edit($id) {
        $product = $this->model->getProductById($id);
        include 'views/product_form.php';
    }

    public function update($id) {
        $this->model->updateProduct($id, $_POST['name'], $_POST['price']);
        header("Location: index.php?action=index");
    }

    public function delete($id) {
        $this->model->deleteProduct($id);
        header("Location: index.php?action=index");
    }
}
?>
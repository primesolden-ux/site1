<?php
require_once '../../../core/Controller.php';
require_once '../models/Admin.php';

class AdminProductsController extends Controller {
    private $adminModel;
    
    public function __construct() {
        $this->adminModel = new Admin();
    }
    
    public function index() {
        $products = $this->adminModel->getAllProducts();
        
        $this->render('products', [
            'products' => $products,
            'title' => 'Управление товарами'
        ]);
    }
    
    public function create() {
        if ($_POST) {
            $productId = $this->adminModel->createProduct($_POST, $_FILES);
            
            if ($productId) {
                $this->redirect('/admin/products?success=1');
            } else {
                $this->redirect('/admin/products/create?error=1');
            }
        }
        
        $categories = $this->adminModel->getCategories();
        $this->render('product_form', [
            'categories' => $categories,
            'title' => 'Добавить товар'
        ]);
    }
    
    public function edit($id) {
        $product = $this->adminModel->getProduct($id);
        
        if (!$product) {
            $this->redirect('/admin/products');
            return;
        }
        
        if ($_POST) {
            $success = $this->adminModel->updateProduct($id, $_POST, $_FILES);
            
            if ($success) {
                $this->redirect('/admin/products?success=1');
            } else {
                $this->redirect("/admin/products/edit/{$id}?error=1");
            }
        }
        
        $categories = $this->adminModel->getCategories();
        $this->render('product_form', [
            'product' => $product,
            'categories' => $categories,
            'title' => 'Редактировать товар'
        ]);
    }
    
    public function delete($id) {
        $this->adminModel->deleteProduct($id);
        $this->redirect('/admin/products?success=1');
    }
}
?> 

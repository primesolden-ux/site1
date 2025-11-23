<?php
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../models/Product.php';

class CatalogController extends Controller {
    private $productModel;
    
    public function __construct() {
        $this->productModel = new Product();
    }
    
    public function index() {
        $products = $this->productModel->getFeaturedProducts();
        $this->render('products', ['products' => $products, 'title' => 'Главная - AutoParts']);
    }
    
    public function category($id) {
        $products = $this->productModel->getByCategory($id);
        $this->render('products', ['products' => $products, 'title' => 'Категория']);
    }
    
    public function product($id) {
        if (!is_numeric($id) || $id <= 0) {
            http_response_code(404);
            $this->render('product', [
                'product' => null, 
                'error' => 'Неверный ID товара',
                'title' => 'Товар не найден'
            ]);
            return;
        }
        
        $product = $this->productModel->find($id);
        
        if (!$product) {
            http_response_code(404);
            $this->render('product', [
                'product' => null, 
                'error' => 'Товар не найден в БД',
                'title' => 'Товар не найден'
            ]);
            return;
        }
        
        if ($product['status'] !== 'active') {
            http_response_code(404);
            $this->render('product', [
                'product' => null, 
                'error' => 'Товар неактивен',
                'title' => 'Товар не найден'
            ]);
            return;
        }
        
        $this->render('product', [
            'product' => $product, 
            'error' => null,
            'title' => $product['name']
        ]);
    }
}
?>
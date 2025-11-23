<?php
require_once __DIR__ . '/../../../core/Controller.php';
require_once __DIR__ . '/../models/SparePart.php';
require_once __DIR__ . '/../models/SupplierOffer.php';

class SparePartsController extends Controller {
    private $sparePartModel;
    private $supplierOfferModel;
    
    public function __construct() {
        $this->sparePartModel = new SparePart();
        $this->supplierOfferModel = new SupplierOffer();
    }
    
    public function search() {
        $query = $_GET['q'] ?? '';
        $results = [];
        
        if (!empty($query)) {
            $results = $this->sparePartModel->search($query);
        }
        
        $this->render('search', [
            'query' => $query,
            'results' => $results,
            'title' => 'Поиск запчастей'
        ]);
    }
    
    public function detail($oem) {
        $sparePart = $this->sparePartModel->getByOem($oem);
        
        if (!$sparePart) {
            http_response_code(404);
            echo "Запчасть не найдена";
            return;
        }
        
        $offers = $this->supplierOfferModel->getOffers($sparePart['id']);
        
        $this->render('detail', [
            'sparePart' => $sparePart,
            'offers' => $offers,
            'title' => $sparePart['name']
        ]);
    }
    
    public function apiSearch() {
        $query = $_GET['q'] ?? '';
        $results = $this->sparePartModel->search($query);
        
        $this->json($results);
    }
}
?>
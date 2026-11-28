<?php
require_once '../../config.php';
require_once DOCUMENT_ROOT.'server/business/ProductBusiness.php';
require_once DOCUMENT_ROOT.'server/utils/String.php';

header("Content-Type: application/json; charset=utf-8");

try {
    $business = new ProductBusiness();
    // sesq posts the product list as a bare JSON array.
    $products = json_decode($_POST['data'], true);
    if (!is_array($products)) {
        http_response_code(400);
        echo json_encode(['error' => 'data must be a JSON array of products']);
        exit;
    }
    $result = $business->updateProductsPricing($products);
    echo json_encode(convertObjectToCamelCase($result));
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

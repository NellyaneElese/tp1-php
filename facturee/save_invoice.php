<?php
require_once 'config.php';
check_session();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);

    if ($data) {
        $invoices = get_json_data(INVOICES_FILE);
        $invoices[] = $data;

        if (save_json_data(INVOICES_FILE, $invoices)) {
            // Mettre à jour le stock des produits
            $products = get_json_data(PRODUCTS_FILE);

            foreach ($data['items'] as $item) {
                foreach ($products as &$product) {
                    if ($product['id'] === $item['id']) {
                        $product['quantity'] -= $item['quantity'];
                        break;
                    }
                }
            }

            save_json_data(PRODUCTS_FILE, $products);

            echo json_encode(['success' => true]);
        } else {
            echo json_encode(['success' => false, 'error' => 'Erreur de sauvegarde']);
        }
    }
}
?>

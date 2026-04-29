<?php
require_once 'config.php';

// Produits de démonstration avec codes-barres simples
$demo_products = [
    [
        'id' => uniqid(),
        'barcode' => '123456789',
        'name' => 'Lait demi-écrémé 1L',
        'price' => 1.45,
        'quantity' => 50
    ],
    [
        'id' => uniqid(),
        'barcode' => '987654321',
        'name' => 'Fromage emmental 200g',
        'price' => 2.99,
        'quantity' => 30
    ],
    [
        'id' => uniqid(),
        'barcode' => '111111111',
        'name' => 'Pâtes spaghetti 500g',
        'price' => 0.89,
        'quantity' => 100
    ],
    [
        'id' => uniqid(),
        'barcode' => '222222222',
        'name' => 'Huile d\'olive 500ml',
        'price' => 7.99,
        'quantity' => 20
    ],
    [
        'id' => uniqid(),
        'barcode' => '333333333',
        'name' => 'Pain complet',
        'price' => 1.20,
        'quantity' => 40
    ],
    [
        'id' => uniqid(),
        'barcode' => '444444444',
        'name' => 'Œufs fermiers x6',
        'price' => 2.50,
        'quantity' => 60
    ],
    [
        'id' => uniqid(),
        'barcode' => '555555555',
        'name' => 'Beurre 250g',
        'price' => 3.45,
        'quantity' => 35
    ],
    [
        'id' => uniqid(),
        'barcode' => '666666666',
        'name' => 'Lait chocolaté 1L',
        'price' => 1.85,
        'quantity' => 45
    ]
];

// Sauvegarder les produits
if (save_json_data(PRODUCTS_FILE, $demo_products)) {
    $message = '✅ Produits de démo créés avec succès!';
    $success = true;
} else {
    $message = '❌ Erreur lors de la création des produits';
    $success = false;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Initialisation - Facturation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            text-align: center;
        }
        h1 { color: #333; margin-bottom: 20px; }
        .message {
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
            font-size: 16px;
        }
        .success {
            background: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }
        .error {
            background: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }
        .products-list {
            text-align: left;
            background: #f5f5f5;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            max-height: 300px;
            overflow-y: auto;
        }
        .product-item {
            background: white;
            padding: 10px;
            margin-bottom: 8px;
            border-radius: 5px;
            border-left: 4px solid #667eea;
        }
        .product-code {
            font-family: monospace;
            color: #667eea;
            font-weight: bold;
        }
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        a:hover {
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏪 Initialisation</h1>
        
        <div class="message <?php echo $success ? 'success' : 'error'; ?>">
            <?php echo $message; ?>
        </div>

        <?php if ($success): ?>
            <h3>📦 Produits créés :</h3>
            <div class="products-list">
                <?php foreach ($demo_products as $product): ?>
                    <div class="product-item">
                        <strong><?php echo $product['name']; ?></strong><br>
                        Code: <span class="product-code"><?php echo $product['barcode']; ?></span> | 
                        Prix: <strong><?php echo $product['price']; ?>€</strong>
                    </div>
                <?php endforeach; ?>
            </div>

            <p style="color: #666; margin-bottom: 20px;">
                📝 Note: Utilisez les codes ci-dessus pour tester le scanner.<br>
                Vous pouvez les taper manuellement ou créer des codes QR à scanner.
            </p>
        <?php endif; ?>

        <a href="index.php">← Retour au Login</a>
    </div>
</body>
</html>

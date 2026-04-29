<?php
require_once 'config.php';
check_session();

$products = get_json_data(PRODUCTS_FILE);
$message = '';
$message_type = '';

// Traiter l'ajout d'un produit depuis le formulaire manuel
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'add_product') {
    // Vérifier le rôle
    if ($_SESSION['role'] !== 'manager' && $_SESSION['role'] !== 'admin') {
        $message = '❌ Vous n\'avez pas la permission d\'ajouter des produits';
        $message_type = 'error';
    } else {
        $barcode = isset($_POST['barcode']) ? trim($_POST['barcode']) : '';
        $name = isset($_POST['name']) ? trim($_POST['name']) : '';
        $price = isset($_POST['price']) ? floatval($_POST['price']) : 0;
        $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;

        if (empty($barcode) || empty($name) || $price <= 0 || $quantity < 0) {
            $message = '❌ Veuillez remplir tous les champs correctement';
            $message_type = 'error';
        } else {
            // Vérifier si le code-barres existe déjà
            $barcode_exists = false;
            foreach ($products as $p) {
                if ($p['barcode'] === $barcode) {
                    $barcode_exists = true;
                    break;
                }
            }

            if ($barcode_exists) {
                $message = '❌ Ce code-barres existe déjà';
                $message_type = 'error';
            } else {
                $products[] = [
                    'id' => uniqid(),
                    'barcode' => $barcode,
                    'name' => $name,
                    'price' => $price,
                    'quantity' => $quantity
                ];

                if (save_json_data(PRODUCTS_FILE, $products)) {
                    $message = '✅ Produit ajouté avec succès';
                    $message_type = 'success';
                } else {
                    $message = '❌ Erreur lors de la sauvegarde';
                    $message_type = 'error';
                }
            }
        }
    }
}

// Traiter la suppression d'un produit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete_product') {
    if ($_SESSION['role'] !== 'manager' && $_SESSION['role'] !== 'admin') {
        $message = '❌ Vous n\'avez pas la permission de supprimer des produits';
        $message_type = 'error';
    } else {
        $product_id = isset($_POST['product_id']) ? trim($_POST['product_id']) : '';
        $products = array_filter($products, function($p) use ($product_id) {
            return $p['id'] !== $product_id;
        });
        $products = array_values($products);

        if (save_json_data(PRODUCTS_FILE, $products)) {
            $message = '✅ Produit supprimé avec succès';
            $message_type = 'success';
        } else {
            $message = '❌ Erreur lors de la suppression';
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Facturation</title>
    <script src="https://cdn.jsdelivr.net/npm/quagga@0.12.1/dist/quagga.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f5f5f5;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 20px;
            font-weight: bold;
        }

        .navbar-user {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 14px;
        }

        .role-badge {
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-logout {
            background: #ff6b6b;
            padding: 8px 15px;
            border: none;
            border-radius: 5px;
            color: white;
            cursor: pointer;
            font-size: 13px;
            text-decoration: none;
            display: inline-block;
        }

        .btn-logout:hover {
            background: #ff5252;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 15px;
        }

        .alert {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        .alert-error {
            background-color: #fee;
            border: 1px solid #fcc;
            color: #c33;
        }

        .alert-success {
            background-color: #efe;
            border: 1px solid #cfc;
            color: #3c3;
        }

        .tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
        }

        .tab-btn {
            background: transparent;
            border: none;
            padding: 12px 20px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            color: #666;
            border-bottom: 3px solid transparent;
            transition: all 0.3s;
        }

        .tab-btn.active {
            color: #667eea;
            border-bottom-color: #667eea;
        }

        .tab-content {
            display: none;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
        }

        .tab-content.active {
            display: block;
        }

        .scanner-container {
            text-align: center;
        }

        #scanner {
            width: 100%;
            max-width: 500px;
            margin: 0 auto 20px;
            border-radius: 8px;
            border: 2px solid #667eea;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #333;
            font-weight: 600;
            font-size: 14px;
        }

        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        input[type="text"]:focus,
        input[type="number"]:focus {
            outline: none;
            border-color: #667eea;
        }

        .cart {
            margin-top: 20px;
        }

        .cart-items {
            background: white;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-info {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            color: #333;
        }

        .item-price {
            color: #666;
            font-size: 12px;
        }

        .item-quantity {
            margin: 0 20px;
            font-weight: 600;
            color: #667eea;
        }

        .item-subtotal {
            font-weight: 600;
            color: #333;
            min-width: 80px;
            text-align: right;
        }

        .item-remove {
            background: #ff6b6b;
            border: none;
            color: white;
            padding: 5px 10px;
            border-radius: 3px;
            cursor: pointer;
            font-size: 12px;
            margin-left: 10px;
        }

        .item-remove:hover {
            background: #ff5252;
        }

        .cart-summary {
            background: white;
            border-radius: 8px;
            padding: 20px;
            border-top: 2px solid #e0e0e0;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .summary-row.total {
            font-size: 18px;
            font-weight: bold;
            color: #667eea;
            border-top: 2px solid #e0e0e0;
            padding-top: 12px;
            margin-top: 12px;
        }

        .btn {
            background: #667eea;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 600;
            transition: background 0.3s;
        }

        .btn:hover {
            background: #5568d3;
        }

        .btn-secondary {
            background: #6c757d;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .btn-success {
            background: #28a745;
        }

        .btn-success:hover {
            background: #218838;
        }

        .btn-danger {
            background: #dc3545;
        }

        .btn-danger:hover {
            background: #c82333;
        }

        .products-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        .products-table th {
            background: #f5f5f5;
            padding: 12px;
            text-align: left;
            font-weight: 600;
            color: #333;
            border-bottom: 2px solid #e0e0e0;
        }

        .products-table td {
            padding: 12px;
            border-bottom: 1px solid #e0e0e0;
        }

        .products-table tr:hover {
            background: #f9f9f9;
        }

        .btn-group {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 30px;
        }

        .hidden-form {
            display: none;
        }

        .scanner-status {
            padding: 10px;
            background: #e3f2fd;
            border: 1px solid #90caf9;
            border-radius: 5px;
            margin-bottom: 15px;
            font-size: 13px;
            color: #1976d2;
        }

        .quantity-input {
            width: 100px;
            padding: 8px;
            border: 2px solid #e0e0e0;
            border-radius: 5px;
            font-size: 14px;
        }

        .button-controls {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">🏪 Système de Facturation</div>
        <div class="navbar-user">
            <span>👤 <?php echo escape($_SESSION['username']); ?></span>
            <span class="role-badge"><?php echo escape($_SESSION['role']); ?></span>
            <a href="logout.php" class="btn-logout">Déconnexion</a>
        </div>
    </div>

    <div class="container">
        <?php if (!empty($message)): ?>
            <div class="alert alert-<?php echo $message_type === 'success' ? 'success' : 'error'; ?>">
                <?php echo escape($message); ?>
            </div>
        <?php endif; ?>

        <div class="tabs">
            <button class="tab-btn active" onclick="switchTab('scanner')">📱 Scanner</button>
            <button class="tab-btn" onclick="switchTab('cart')">🛒 Panier</button>
            <?php if ($_SESSION['role'] === 'manager' || $_SESSION['role'] === 'admin'): ?>
                <button class="tab-btn" onclick="switchTab('products')">📦 Gestion Produits</button>
            <?php endif; ?>
        </div>

        <!-- Tab Scanner -->
        <div id="scanner" class="tab-content active">
            <h2>Scanner de Codes QR/Code-barres</h2>
            <p style="color: #666; margin: 15px 0;">Utilisez votre caméra pour scanner les produits</p>

            <div class="scanner-container">
                <div id="scanner-video" style="width: 100%; max-width: 500px; margin: 0 auto; border-radius: 8px; border: 2px solid #667eea;"></div>
                <p id="scanner-status" class="scanner-status" style="margin-top: 15px;">
                    ⏳ Initialisation du scanner...
                </p>
            </div>

            <div style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px;">
                <h3>Ou entrez manuellement le code-barres :</h3>
                <div class="form-group">
                    <input type="text" id="barcode-input" placeholder="Code-barres" style="margin-top: 10px;">
                </div>
            </div>
        </div>

        <!-- Tab Panier -->
        <div id="cart" class="tab-content">
            <h2>🛒 Panier</h2>
            
            <div class="cart-items" id="cart-items-container">
                <p style="text-align: center; color: #999; padding: 30px;">Le panier est vide</p>
            </div>

            <div class="cart-summary">
                <div class="summary-row">
                    <span>Sous-total :</span>
                    <span id="subtotal">0.00 €</span>
                </div>
                <div class="summary-row">
                    <span>TVA (18%) :</span>
                    <span id="tax">0.00 €</span>
                </div>
                <div class="summary-row total">
                    <span>Total TTC :</span>
                    <span id="total">0.00 €</span>
                </div>
                <div class="button-controls">
                    <button class="btn btn-success" onclick="finalizeInvoice()">✅ Valider la Facture</button>
                    <button class="btn btn-secondary" onclick="clearCart()">🔄 Vider le Panier</button>
                </div>
            </div>
        </div>

        <!-- Tab Gestion Produits (Admin/Manager seulement) -->
        <?php if ($_SESSION['role'] === 'manager' || $_SESSION['role'] === 'admin'): ?>
            <div id="products" class="tab-content">
                <h2>📦 Gestion des Produits</h2>

                <div style="background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
                    <h3>Ajouter un Produit</h3>
                    <form method="POST" style="margin-top: 15px;">
                        <input type="hidden" name="action" value="add_product">
                        
                        <div class="form-group">
                            <label>Code-barres/QR</label>
                            <input type="text" name="barcode" required>
                        </div>

                        <div class="form-group">
                            <label>Nom du produit</label>
                            <input type="text" name="name" required>
                        </div>

                        <div class="form-group">
                            <label>Prix (€)</label>
                            <input type="number" name="price" step="0.01" min="0.01" required>
                        </div>

                        <div class="form-group">
                            <label>Quantité en stock</label>
                            <input type="number" name="quantity" min="0" required>
                        </div>

                        <button type="submit" class="btn">➕ Ajouter le Produit</button>
                    </form>
                </div>

                <div style="background: white; padding: 20px; border-radius: 8px;">
                    <h3>Liste des Produits (<?php echo count($products); ?>)</h3>
                    
                    <?php if (empty($products)): ?>
                        <p style="color: #999; text-align: center; padding: 30px;">Aucun produit enregistré</p>
                    <?php else: ?>
                        <table class="products-table">
                            <thead>
                                <tr>
                                    <th>Code-barres</th>
                                    <th>Nom</th>
                                    <th>Prix</th>
                                    <th>Stock</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($products as $product): ?>
                                    <tr>
                                        <td><code><?php echo escape($product['barcode']); ?></code></td>
                                        <td><?php echo escape($product['name']); ?></td>
                                        <td><?php echo number_format($product['price'], 2, ',', ' '); ?> €</td>
                                        <td><?php echo $product['quantity']; ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;">
                                                <input type="hidden" name="action" value="delete_product">
                                                <input type="hidden" name="product_id" value="<?php echo escape($product['id']); ?>">
                                                <button type="submit" class="item-remove" onclick="return confirm('Êtes-vous sûr ?');">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        let cart = [];
        const products = <?php echo json_encode($products); ?>;

        // Initialiser le scanner avec QuaggaJS
        function initScanner() {
            const container = document.getElementById('scanner-video');
            
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: container,
                    constraints: {
                        facingMode: "environment"
                    }
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "qr_reader"
                    ]
                }
            }, function(err) {
                if (err) {
                    console.error("Erreur init scanner:", err);
                    updateScannerStatus('❌ Erreur caméra: ' + err.message);
                    return;
                }
                console.log("Scanner initialisé");
                Quagga.start();
                updateScannerStatus('✅ Scanner actif - Présentez un code-barres');

                // Écouter les détections
                Quagga.onDetected(function(result) {
                    if (result.codeResult.code) {
                        handleBarcode(result.codeResult.code);
                    }
                });
            });
        }

        function updateScannerStatus(message) {
            document.getElementById('scanner-status').textContent = message;
        }

        function handleBarcode(barcode) {
            barcode = barcode.trim();
            console.log('Code-barres détecté:', barcode);

            const product = products.find(p => p.barcode === barcode);
            
            if (!product) {
                updateScannerStatus('❌ Produit non trouvé: ' + barcode);
                return;
            }

            // Ajouter au panier avec quantité 1 par défaut
            addToCart(product, 1);
            updateScannerStatus('✅ ' + product.name + ' ajouté au panier');
            
            // Faire clignoter le panier
            const cartBtn = document.querySelector('[onclick="switchTab(\'cart\')"]');
            if (cartBtn) {
                cartBtn.style.background = '#28a745';
                setTimeout(() => {
                    cartBtn.style.background = '';
                }, 500);
            }
        }

        function switchTab(tabName) {
            // Masquer tous les onglets
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Afficher l'onglet sélectionné
            document.getElementById(tabName).classList.add('active');
            event.target.classList.add('active');
        }

        function addToCart(product, quantity = 1) {
            // Vérifier si le produit est déjà dans le panier
            const existingItem = cart.find(item => item.id === product.id);
            
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                cart.push({
                    id: product.id,
                    barcode: product.barcode,
                    name: product.name,
                    price: product.price,
                    quantity: quantity
                });
            }

            updateCart();
        }

        function updateCart() {
            const container = document.getElementById('cart-items-container');
            
            if (cart.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #999; padding: 30px;">Le panier est vide</p>';
            } else {
                let html = '';
                cart.forEach((item, index) => {
                    const subtotal = item.price * item.quantity;
                    html += `
                        <div class="cart-item">
                            <div class="item-info">
                                <div class="item-name">${escapeHtml(item.name)}</div>
                                <div class="item-price">${item.price.toFixed(2)} € x 
                                    <input type="number" class="quantity-input" value="${item.quantity}" 
                                        onchange="updateQuantity(${index}, this.value)" min="1">
                                </div>
                            </div>
                            <div class="item-subtotal">${subtotal.toFixed(2)} €</div>
                            <button class="item-remove" onclick="removeFromCart(${index})">✕</button>
                        </div>
                    `;
                });
                container.innerHTML = html;
            }

            calculateTotal();
        }

        function updateQuantity(index, quantity) {
            quantity = parseInt(quantity);
            if (quantity > 0) {
                cart[index].quantity = quantity;
                updateCart();
            }
        }

        function removeFromCart(index) {
            cart.splice(index, 1);
            updateCart();
        }

        function calculateTotal() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.18;
            const total = subtotal + tax;

            document.getElementById('subtotal').textContent = subtotal.toFixed(2) + ' €';
            document.getElementById('tax').textContent = tax.toFixed(2) + ' €';
            document.getElementById('total').textContent = total.toFixed(2) + ' €';
        }

        function clearCart() {
            if (confirm('Êtes-vous sûr de vouloir vider le panier ?')) {
                cart = [];
                updateCart();
            }
        }

        function finalizeInvoice() {
            if (cart.length === 0) {
                alert('Le panier est vide');
                return;
            }

            const confirmation = confirm(`Total TTC: ${document.getElementById('total').textContent}\n\nConfirmer la facture ?`);
            if (confirmation) {
                // Sauvegarder la facture
                saveInvoice();
                alert('✅ Facture enregistrée avec succès');
                cart = [];
                updateCart();
                switchTab('scanner');
            }
        }

        function saveInvoice() {
            const now = new Date();
            const invoice = {
                id: 'FAC-' + now.getFullYear() + String(now.getMonth() + 1).padStart(2, '0') + String(now.getDate()).padStart(2, '0') + '-' + Math.random().toString(36).substr(2, 9).toUpperCase(),
                date: now.toISOString().split('T')[0],
                time: now.toTimeString().split(' ')[0],
                cashier: '<?php echo escape($_SESSION['username']); ?>',
                items: cart,
                subtotal: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0),
                tax: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 0.18,
                total: cart.reduce((sum, item) => sum + (item.price * item.quantity), 0) * 1.18
            };

            // Envoyer au serveur pour sauvegarder
            fetch('save_invoice.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(invoice)
            });
        }

        function escapeHtml(text) {
            const map = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };
            return text.replace(/[&<>"']/g, m => map[m]);
        }

        // Gérer l'input manuel du code-barres
        document.addEventListener('DOMContentLoaded', function() {
            const barcodeInput = document.getElementById('barcode-input');
            if (barcodeInput) {
                barcodeInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        handleBarcode(this.value);
                        this.value = '';
                    }
                });
            }

            // Initialiser le scanner
            initScanner();
        });
    </script>
</body>
</html>

Travail réalisé par:
ELESE LOMPELE NELLYANE
MADWZA BELOVED BELOVED
KASENDA ESTHER ESTHER

# 🏪 Système de Facturation Supermarché

Application PHP procédurale avec scanner de codes-barres via caméra web.

## 🚀 Installation rapide

### 1. Téléchargez tous les fichiers dans votre dossier `htdocs`:
```
C:\xampp\htdocs\facturation\
├── index.php
├── config.php
├── dashboard.php
├── save_invoice.php
├── logout.php
├── init.php
└── data/
```

### 2. Accédez à l'initialisation:
```
http://localhost/facturation/init.php
```
Cela créera 8 produits de démo.

### 3. Connectez-vous:
```
URL: http://localhost/facturation/
Utilisateur: admin
Mot de passe: admin123
```

Les autres comptes de test:
- **manager** / manager123
- **cashier** / cashier123

## 📱 Utilisation du Scanner

### Option 1: Scanner Automatique (Caméra)
1. Allez à l'onglet "📱 Scanner"
2. Accordez l'accès à votre caméra
3. Placez un code-barres devant la caméra
4. Le produit s'ajoute automatiquement au panier

### Option 2: Saisie Manuelle
1. Allez à l'onglet "📱 Scanner"
2. Entrez le code-barres dans le champ "Ou entrez manuellement"
3. Appuyez sur ENTRÉE

## 💰 Processus de Facturation

1. **Scanner les produits** → Onglet "Scanner"
2. **Voir le panier** → Onglet "Panier" avec:
   - Liste des articles
   - Quantités modifiables
   - Sous-total
   - TVA 18%
   - **Total TTC à payer**
3. **Valider** → Bouton "✅ Valider la Facture"
4. **Nouveau scan** → Panier vide, prêt pour le client suivant

## 📦 Codes-barres de Test

Entrez l'un de ces codes dans le scanner:

| Code | Produit | Prix |
|------|---------|------|
| 123456789 | Lait demi-écrémé 1L | 1.45€ |
| 987654321 | Fromage emmental 200g | 2.99€ |
| 111111111 | Pâtes spaghetti 500g | 0.89€ |
| 222222222 | Huile d'olive 500ml | 7.99€ |
| 333333333 | Pain complet | 1.20€ |
| 444444444 | Œufs fermiers x6 | 2.50€ |
| 555555555 | Beurre 250g | 3.45€ |
| 666666666 | Lait chocolaté 1L | 1.85€ |

## 🔑 Fonctionnalités par Rôle

### 👤 Caissier (cashier)
- ✅ Scanner les produits
- ✅ Créer des factures
- ❌ Pas d'accès à la gestion des produits

### 🏢 Manager (manager)
- ✅ Scanner les produits
- ✅ Créer des factures
- ✅ Ajouter/supprimer des produits
- ✅ Voir la liste des produits

### 👨‍💼 Admin (admin)
- ✅ Accès complet à tout
- ✅ Tous les droits du Manager et Caissier

## 🗄️ Stockage des Données

Les données sont sauvegardées en JSON:
- `data/users.json` → Utilisateurs et mots de passe
- `data/products.json` → Produits et codes-barres
- `data/invoices.json` → Factures historiques

## 🔐 Sécurité

✅ Mots de passe hachés (BCRYPT)
✅ Sessions PHP avec vérification
✅ Protection XSS (htmlspecialchars)
✅ Validation des entrées serveur
✅ Contrôle d'accès par rôle

## 🐛 Dépannage

### La caméra ne fonctionne pas?
1. Vérifiez les permissions navigateur
2. Essayez la saisie manuelle du code-barres
3. Vérifiez que HTTPS est activé (navigateurs modernes)

### "Produit non trouvé"?
1. Vérifiez que vous avez lancé `init.php` pour créer les produits
2. Vérifiez que vous entrez le bon code-barres

### La session expire?
La session dure 1 heure. Reconnectez-vous après ce délai.

## 📝 Architecture

```
PHP procédural (pas d'OOP, pas de framework)
↓
Sessions PHP sécurisées
↓
Données JSON (file_get_contents/file_put_contents)
↓
JavaScript QuaggaJS pour le scanner
↓
Interface HTML/CSS simple et responsive
```

## 🎨 Personnalisation

### Changer les codes-barres:
Dans `init.php`, modifiez le tableau `$demo_products`

### Ajouter des utilisateurs:
Connectez-vous en admin → page Gestion Produits (Admin/Manager)

### Changer les prix:
Dans l'onglet Gestion Produits, supprimez et recréez le produit

---

**Besoin d'aide?** Vérifiez la console du navigateur (F12) pour les erreurs.

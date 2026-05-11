# 🌿 Ante Gaspi — Guide d'installation

> **"Anticiper aujourd'hui pour ne plus gaspiller demain"**
> Plateforme B2B de réduction du gaspillage alimentaire par IA.

---

## 📁 Structure du projet

```
ante-gaspi/
│
├── app/
│   ├── Console/Commands/
│   │   └── RefreshPredictions.php   ← Commande cron rafraîchissement IA
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php       ← Page d'accueil publique
│   │   │   ├── AuthController.php       ← Connexion / déconnexion
│   │   │   ├── DashboardController.php  ← Tableau de bord client
│   │   │   ├── PredictionController.php ← Prédictions IA + commandes
│   │   │   ├── StockController.php      ← Gestion des stocks
│   │   │   ├── CalendarController.php   ← Calendrier commandes
│   │   │   ├── SupportController.php    ← Page support / contact
│   │   │   ├── ImportController.php     ← Import CSV / Excel
│   │   │   └── Admin/
│   │   │       ├── AdminUserController.php   ← CRUD utilisateurs
│   │   │       └── AdminStoreController.php  ← CRUD magasins
│   │   └── Middleware/
│   │       └── SetLocale.php            ← Gestion FR / EN
│   ├── Imports/
│   │   ├── ProductsImport.php       ← Import produits CSV/Excel
│   │   ├── SalesImport.php          ← Import historique ventes
│   │   └── StockImport.php          ← Import niveaux de stock
│   ├── Models/
│   │   ├── User.php                 ← Utilisateur (HasRoles Spatie)
│   │   ├── Store.php                ← Magasin
│   │   ├── Product.php              ← Produit
│   │   ├── Stock.php                ← Stock par produit/magasin
│   │   ├── Sale.php                 ← Historique ventes (entrée IA)
│   │   ├── Prediction.php           ← Prédictions IA (cache)
│   │   ├── Order.php                ← Commandes passées
│   │   ├── OrderItem.php            ← Lignes de commande
│   │   └── SupportTicket.php        ← Tickets support
│   └── Services/
│       └── PredictionService.php    ← Appels IA + cache + fallback
│
├── ai_service/
│   ├── app.py                       ← Microservice Python (Prophet/LSTM)
│   └── requirements.txt             ← Dépendances Python
│
├── database/
│   ├── migrations/
│   │   ├── 000001_create_stores_table.php
│   │   ├── 000002_create_users_table.php
│   │   └── 000003_create_business_tables.php
│   └── seeders/
│       └── DatabaseSeeder.php       ← Données de démo + rôles
│
├── public/
│   ├── css/
│   │   └── ante-gaspi.css           ← 🎨 TOUT LE STYLE ICI (variables CSS)
│   └── templates/
│       ├── template_produits.csv    ← Modèle import produits
│       ├── template_ventes.csv      ← Modèle import ventes
│       └── template_stock.csv       ← Modèle import stock
│
├── resources/
│   ├── lang/
│   │   ├── fr/messages.php          ← Traductions françaises
│   │   └── en/messages.php          ← Traductions anglaises
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php        ← Layout principal (navbar + sidebar)
│       ├── home/index.blade.php     ← Page d'accueil publique
│       ├── auth/login.blade.php     ← Page de connexion
│       ├── dashboard/index.blade.php← Tableau de bord
│       ├── predictions/
│       │   ├── index.blade.php      ← Liste produits + recommandations
│       │   ├── show.blade.php       ← Graphique Chart.js par produit
│       │   └── history.blade.php    ← Historique des commandes
│       ├── stock/
│       │   ├── index.blade.php      ← Liste stocks
│       │   ├── show.blade.php       ← Édition stock d'un produit
│       │   └── orders.blade.php     ← Commandes en cours
│       ├── calendar/index.blade.php ← Calendrier FullCalendar
│       ├── support/index.blade.php  ← Formulaire contact + réseaux
│       ├── import/index.blade.php   ← Upload CSV/Excel
│       └── admin/
│           ├── users/
│           │   ├── index.blade.php  ← Liste utilisateurs
│           │   ├── create.blade.php ← Créer utilisateur
│           │   └── edit.blade.php   ← Modifier utilisateur
│           └── stores/
│               ├── index.blade.php  ← Liste magasins
│               ├── create.blade.php ← Créer magasin
│               ├── edit.blade.php   ← Modifier magasin
│               └── overview.blade.php ← Vue super-admin globale
│
├── routes/
│   ├── web.php                      ← Toutes les routes
│   └── console.php                  ← Tâches planifiées
│
├── bootstrap/app.php                ← Config middleware + rôles Spatie
├── .env.example                     ← Variables d'environnement
└── composer.json                    ← Dépendances PHP
```

---

## ⚙️ Installation — étape par étape

### Prérequis
- PHP 8.2+
- Composer
- PostgreSQL
- Node.js (optionnel, pour assets)
- Python 3.10+ (pour le microservice IA)

---

### 1. Cloner / décompresser le projet

```bash
cd /var/www
unzip ante-gaspi.zip -d ante-gaspi
cd ante-gaspi
```

### 2. Installer les dépendances PHP

```bash
composer install
```

### 3. Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Ouvrez `.env` et renseignez :
```env
DB_DATABASE=ante_gaspi
DB_USERNAME=postgres
DB_PASSWORD=votre_mot_de_passe

MAIL_HOST=votre_serveur_smtp
MAIL_FROM_ADDRESS=contact@antegaspi.fr

AI_SERVICE_URL=http://localhost:8001
AI_SERVICE_TOKEN=un-token-secret-fort
```

### 4. Créer la base de données PostgreSQL

```bash
psql -U postgres -c "CREATE DATABASE ante_gaspi;"
```

### 5. Lancer les migrations et le seeder

```bash
php artisan migrate --seed
```

Comptes de démo créés :
| Email | Mot de passe | Rôle |
|---|---|---|
| superadmin@antegaspi.fr | Password123! | super-admin |
| admin@antegaspi.fr | Password123! | admin |
| gestionnaire@antegaspi.fr | Password123! | gestionnaire |

### 6. Publier la config Spatie Permission

```bash
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
```

### 7. Démarrer le serveur Laravel

```bash
php artisan serve
# → http://localhost:8000
```

---

## 🤖 Microservice IA Python (Prophet)

### Installation

```bash
cd ai_service
python -m venv venv
source venv/bin/activate          # Windows : venv\Scripts\activate
pip install -r requirements.txt
```

### Démarrage

```bash
AI_SERVICE_TOKEN=un-token-secret-fort uvicorn app:app --host 0.0.0.0 --port 8001
```

> ⚠️ Le même token doit être dans `.env` (`AI_SERVICE_TOKEN`) et la commande Python.

Si le microservice est indisponible, l'application bascule automatiquement sur une **prédiction de secours** (moyenne mobile).

---

## 🎨 Personnaliser le style

**Tout le style est centralisé dans une seule variable CSS** dans `public/css/ante-gaspi.css` :

```css
:root {
    --ag-primary:       #00cbcc;   /* Couleur principale cyan */
    --ag-primary-light: #00e5e5;
    --ag-primary-pale:  #00ffff;
    --ag-grey:          #666666;
    --ag-grey-light:    #8c8c8c;
    --font-title:       'Arial', sans-serif;
    --font-product:     'Times New Roman', serif;
    --font-body:        'Aptos Narrow', sans-serif;
}
```

Changer `--ag-primary` suffit à recolorer tout le site.

---

## 📥 Import CSV

Téléchargez les modèles depuis l'interface (`/import`) :

| Fichier | Colonnes |
|---|---|
| `template_produits.csv` | sku, nom, categorie, unite, prix_unitaire, dlc_jours |
| `template_ventes.csv` | sku, date, quantite_vendue, chiffre_affaires |
| `template_stock.csv` | sku, quantite, seuil_min, seuil_max |

---

## ⏰ Tâche planifiée (Cron)

Ajoutez dans votre crontab pour rafraîchir les prédictions chaque nuit :

```bash
crontab -e
# Ajouter :
* * * * * cd /var/www/ante-gaspi && php artisan schedule:run >> /dev/null 2>&1
```

Ou lancez manuellement :
```bash
php artisan predictions:refresh
```

---

## 🌍 Internationalisation

Le site est disponible en **Français** et **Anglais**.  
Basculer via les boutons `FR` / `EN` dans la navbar, ou modifier `APP_LOCALE=fr` dans `.env`.

Les fichiers de traduction sont dans `resources/lang/fr/messages.php` et `resources/lang/en/messages.php`.

---

## 🔒 Rôles & Permissions

| Rôle | Accès |
|---|---|
| `gestionnaire` | Dashboard, prédictions, stock, calendrier, support, import |
| `admin` | Tout ci-dessus + gestion utilisateurs et magasin |
| `super-admin` | Tout + vue globale multi-magasins |



📦 Import Produits
ColonneSignificationExempleskuCode unique du produit — c'est l'identifiant qui relie les 3 fichiers entre eux. Inventez un code court et logique.VEG-001nomNom complet du produit tel qu'il apparaîtra dans l'applicationTomates cerisescategorieFamille du produit — libre, sert à regrouper dans les listesLégumesuniteUnité de mesure utilisée pour le stock et les commandeskg ou L ou pièceprix_unitairePrix d'achat d'une unité, en euros, avec un point comme séparateur décimal3.50dlc_joursDurée de vie en jours — combien de jours le produit est consommable après réception7
Exemple de fichier CSV produits :
sku,nom,categorie,unite,prix_unitaire,dlc_jours
VEG-001,Tomates cerises,Légumes,kg,3.50,7
BOU-001,Pain de campagne,Boulangerie,pièce,2.80,3
LAI-001,Lait entier,Laitier,L,1.20,14
VIA-001,Poulet entier,Viandes,kg,8.90,5

📈 Import Ventes
ColonneSignificationExempleskuCode du produit — doit correspondre exactement à un SKU déjà importé dans ProduitsVEG-001dateDate de la vente au format année-mois-jour obligatoirement2024-03-15quantite_vendueQuantité vendue ce jour-là, dans l'unité du produit12.5chiffre_affairesRecette générée par ce produit ce jour-là, en euros. Peut être laissé vide.43.75
Exemple de fichier CSV ventes :
sku,date,quantite_vendue,chiffre_affaires
VEG-001,2024-03-15,12.5,43.75
VEG-001,2024-03-16,9.0,31.50
BOU-001,2024-03-15,8,22.40
LAI-001,2024-03-15,15,18.00

⚠️ C'est ce fichier qui alimente l'IA — plus vous avez d'historique (idéalement 3 mois), plus les prédictions seront précises.


🗃️ Import Stocks
ColonneSignificationExempleskuCode du produit — doit correspondre exactement à un SKU déjà importé dans ProduitsVEG-001quantiteStock actuel en ce moment dans votre entrepôt, dans l'unité du produit45.5seuil_minSeuil d'alerte minimum — en dessous de cette quantité, le stock apparaît en rouge10seuil_maxCapacité maximale de stockage — sert à afficher la barre de niveau en %100
Exemple de fichier CSV stocks :
sku,quantite,seuil_min,seuil_max
VEG-001,45.5,10,100
BOU-001,20,5,50
LAI-001,60,15,120
VIA-001,8,5,40

💡 Règle d'or — ordre d'import
Toujours importer dans cet ordre :
1. Produits en premier   ← crée les références SKU
2. Stocks ensuite        ← utilise les SKU
3. Ventes en dernier     ← utilise les SKU + alimente l'IA
Si vous importez Ventes ou Stocks avant Produits, les lignes seront ignorées car les SKU n'existent pas encore.
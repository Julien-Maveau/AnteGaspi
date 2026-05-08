# 🌿 Ante Gaspi — Guide d'installation complet

> **Important** : Le ZIP contient uniquement le **code métier** du projet.
> Il faut d'abord créer un projet Laravel vierge, puis copier ces fichiers dessus.
> Les scripts `install.sh` (Linux/Mac) et `install.bat` (Windows) font tout automatiquement.

---

## ⚡ Installation automatique (recommandée)

### Sur Linux / Mac

```bash
# 1. Placez install.sh et le dossier ante-gaspi/ dans le même répertoire
# 2. Rendez le script exécutable
chmod +x install.sh

# 3. Lancez-le
bash install.sh

# 4. Une fois terminé, démarrez le serveur
cd ante-gaspi-app && php artisan serve
```

### Sur Windows

```
1. Placez install.bat et le dossier ante-gaspi\ dans le même répertoire
2. Double-cliquez sur install.bat (en tant qu'Administrateur)
3. Suivez les instructions à l'écran
```

---

## 🔧 Installation manuelle étape par étape

Si vous préférez tout faire vous-même :

### Étape 1 — Créer un Laravel vierge

```bash
composer create-project laravel/laravel ante-gaspi-app
cd ante-gaspi-app
```

### Étape 2 — Copier les fichiers Ante Gaspi par-dessus

```bash
# Depuis le dossier qui contient ante-gaspi/ et ante-gaspi-app/
cp -r ante-gaspi/app/*               ante-gaspi-app/app/
cp -r ante-gaspi/database/*          ante-gaspi-app/database/
cp -r ante-gaspi/resources/views/*   ante-gaspi-app/resources/views/
cp -r ante-gaspi/resources/lang      ante-gaspi-app/resources/
cp -r ante-gaspi/routes/*            ante-gaspi-app/routes/
cp -r ante-gaspi/public/css          ante-gaspi-app/public/
cp -r ante-gaspi/public/templates    ante-gaspi-app/public/
cp    ante-gaspi/bootstrap/app.php   ante-gaspi-app/bootstrap/app.php
cp    ante-gaspi/config/services.php ante-gaspi-app/config/services.php
cp -r ante-gaspi/ai_service          ante-gaspi-app/
```

### Étape 3 — Installer les dépendances spécifiques

```bash
cd ante-gaspi-app
composer require spatie/laravel-permission:^6.0
composer require maatwebsite/excel:^3.1
composer require guzzlehttp/guzzle:^7.0
```

### Étape 4 — Configurer l'environnement

```bash
cp .env.example .env
php artisan key:generate
```

Ouvrez `.env` et modifiez :
```env
APP_NAME="Ante Gaspi"
APP_LOCALE=fr

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=ante_gaspi
DB_USERNAME=postgres          ← votre utilisateur PostgreSQL
DB_PASSWORD=votre_mot_de_passe

MAIL_FROM_ADDRESS=contact@antegaspi.fr

AI_SERVICE_URL=http://localhost:8001
AI_SERVICE_TOKEN=un-token-secret-fort
```

### Étape 5 — Créer la base de données

```bash
psql -U postgres -c "CREATE DATABASE ante_gaspi;"
```

### Étape 6 — Publier la config des rôles

```bash
php artisan vendor:publish \
  --provider="Spatie\Permission\PermissionServiceProvider"
```

### Étape 7 — Créer les tables et les données de démo

```bash
php artisan migrate --seed
```

Comptes créés automatiquement :

| Email | Mot de passe | Rôle |
|---|---|---|
| superadmin@antegaspi.fr | Password123! | super-admin |
| admin@antegaspi.fr | Password123! | admin |
| gestionnaire@antegaspi.fr | Password123! | gestionnaire |

### Étape 8 — Lancer le serveur

```bash
php artisan serve
# → http://localhost:8000
```

---

## 🤖 Microservice IA Python (optionnel)

Sans lui, l'application fonctionne avec une prédiction de secours automatique.

```bash
cd ante-gaspi-app/ai_service
python -m venv venv
source venv/bin/activate        # Windows : venv\Scripts\activate
pip install -r requirements.txt
uvicorn app:app --host 0.0.0.0 --port 8001
```

> Le `AI_SERVICE_TOKEN` dans `.env` doit être identique à celui passé au microservice.

---

## 📁 Ce que contient le dossier ante-gaspi/

```
ante-gaspi/
│
├── app/
│   ├── Console/Commands/RefreshPredictions.php  ← Cron IA
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php           ← Accueil public
│   │   │   ├── AuthController.php           ← Connexion
│   │   │   ├── DashboardController.php      ← Tableau de bord
│   │   │   ├── PredictionController.php     ← Prédictions + commandes
│   │   │   ├── StockController.php          ← Gestion stocks
│   │   │   ├── CalendarController.php       ← Calendrier
│   │   │   ├── SupportController.php        ← Contact
│   │   │   ├── ImportController.php         ← Import CSV/Excel
│   │   │   └── Admin/
│   │   │       ├── AdminUserController.php  ← CRUD utilisateurs
│   │   │       └── AdminStoreController.php ← CRUD magasins
│   │   └── Middleware/SetLocale.php         ← FR / EN
│   ├── Imports/
│   │   ├── ProductsImport.php               ← Import produits
│   │   ├── SalesImport.php                  ← Import ventes
│   │   └── StockImport.php                  ← Import stocks
│   ├── Models/
│   │   ├── User.php, Store.php, Product.php
│   │   ├── Stock.php, Sale.php, Prediction.php
│   │   ├── Order.php, OrderItem.php, SupportTicket.php
│   │   └── BusinessModels.php
│   └── Services/PredictionService.php       ← Appels IA + cache
│
├── ai_service/
│   ├── app.py                               ← API Python Prophet/LSTM
│   └── requirements.txt
│
├── database/
│   ├── migrations/                          ← 3 fichiers de migration
│   └── seeders/DatabaseSeeder.php           ← Données de démo
│
├── public/
│   ├── css/ante-gaspi.css                   ← 🎨 Tout le style ici
│   └── templates/                           ← Modèles CSV
│
├── resources/
│   ├── lang/fr/ et en/                      ← Traductions
│   └── views/
│       ├── layouts/app.blade.php            ← Layout principal
│       ├── home/, auth/, dashboard/
│       ├── predictions/, stock/, calendar/
│       ├── support/, import/
│       └── admin/users/ et stores/
│
├── routes/web.php                           ← Toutes les routes
├── routes/console.php                       ← Tâches planifiées
├── bootstrap/app.php                        ← Middleware + rôles
└── config/services.php                      ← Config IA
```

---

## 🎨 Personnaliser le style

Tout le style est centralisé dans `public/css/ante-gaspi.css`.
Modifier uniquement les variables CSS en haut du fichier :

```css
:root {
    --ag-primary:       #00cbcc;   /* ← Changer cette couleur change tout le site */
    --ag-primary-light: #00e5e5;
    --ag-grey:          #666666;
    --font-title:       'Arial', sans-serif;
    --font-product:     'Times New Roman', serif;
    --font-body:        'Aptos Narrow', sans-serif;
}
```

---

## ⏰ Cron — Rafraîchissement automatique des prédictions

```bash
crontab -e
# Ajouter :
* * * * * cd /chemin/vers/ante-gaspi-app && php artisan schedule:run >> /dev/null 2>&1
```

Ou manuellement :
```bash
php artisan predictions:refresh
```

---

## 🔒 Rôles & accès

| Rôle | Accès |
|---|---|
| gestionnaire | Dashboard, prédictions, stock, calendrier, support, import |
| admin | Tout + gestion utilisateurs et magasin |
| super-admin | Tout + vue globale multi-magasins |

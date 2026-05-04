# 🚀 GUIDE D'INSTALLATION RAPIDE - TAXI DUE

## ⚡ Installation en 5 minutes

### Étape 1: Créer la base de données
Ouvrez phpMyAdmin (via Laragon) et exécutez :
```sql
CREATE DATABASE taxidue;
```

### Étape 2: Configurer Laravel
Si vous n'avez pas encore Laravel installé, dans le dossier `c:\laragon\www\`, exécutez :
```bash
composer create-project laravel/laravel taxidue-app
```

### Étape 3: Copier les fichiers
Copiez TOUS les fichiers de ce projet dans le dossier `taxidue-app`

### Étape 4: Configuration .env
Modifiez le fichier `.env` :
```
DB_DATABASE=taxidue
DB_USERNAME=root
DB_PASSWORD=
```

### Étape 5: Exécuter les commandes
Dans le terminal (dossier du projet) :
```bash
php artisan key:generate
php artisan migrate
```

### Étape 6: Copier les assets
Copiez les dossiers suivants dans `public/` :
- `css/`
- `js/`
- `image/`

### Étape 7: Lancer le serveur
```bash
php artisan serve
```

## 🌐 Accéder à l'application

- **Page d'accueil**: http://localhost:8000
- **Page estimation**: http://localhost:8000/estimation
- **Page admin**: http://localhost:8000/admin

## ✅ Vérification

1. Allez sur http://localhost:8000
2. Remplissez le formulaire de réservation
3. Cliquez sur "ENVOYER MA DEMANDE"
4. Allez sur http://localhost:8000/admin
5. Vous devriez voir votre réservation dans le tableau !

## 🎯 Structure MVC Laravel 11

### Models (app/Models/)
- `Reservation.php` - Modèle pour les réservations

### Controllers (app/Http/Controllers/)
- `HomeController.php` - Page d'accueil
- `ReservationController.php` - Gestion des réservations
- `EstimationController.php` - Page d'estimation
- `AdminController.php` - Page admin

### Views (resources/views/)
- `index.blade.php` - Page d'accueil avec formulaire
- `estimation.blade.php` - Page d'estimation
- `admin.blade.php` - Page admin professionnelle
- `layouts/app.blade.php` - Layout principal

### Routes (routes/web.php)
```php
GET  /              -> Page d'accueil
GET  /estimation    -> Page estimation
GET  /admin         -> Page admin (affiche TOUTES les réservations)
POST /reservations  -> Enregistrer une réservation
```

### Migration (database/migrations/)
- `2024_01_01_000000_create_reservations_table.php`

## 📊 Base de données

Table: `reservations`
- id (auto-increment)
- name (varchar)
- phone (varchar)
- pickup (varchar)
- destination (varchar)
- datetime (datetime)
- message (text, nullable)
- created_at (timestamp)
- updated_at (timestamp)

## 🎨 Fonctionnalités

### Page d'accueil
✅ Formulaire de réservation fonctionnel
✅ Validation Laravel
✅ Enregistrement en base de données
✅ Message de succès
✅ Design responsive

### Page Admin
✅ Affichage de TOUTES les réservations
✅ Statistiques en temps réel
✅ Design professionnel avec Tailwind CSS
✅ Tableau détaillé avec toutes les informations
✅ Responsive

## 🔧 Commandes utiles

```bash
# Voir les routes
php artisan route:list

# Créer une migration
php artisan make:migration create_table_name

# Exécuter les migrations
php artisan migrate

# Rollback migrations
php artisan migrate:rollback

# Créer un contrôleur
php artisan make:controller NomController

# Créer un modèle
php artisan make:model NomModel

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

## ❓ Problèmes courants

### Erreur "Base de données introuvable"
→ Créez la base de données `taxidue` dans phpMyAdmin

### Erreur "Class not found"
→ Exécutez `composer dump-autoload`

### Erreur "APP_KEY not set"
→ Exécutez `php artisan key:generate`

### Les assets ne se chargent pas
→ Vérifiez que les dossiers css/, js/, image/ sont dans public/

### La page admin est vide
→ Créez d'abord une réservation via le formulaire

## 📞 Contact
Taxi DUE - Service 24/7
Téléphone: +33 7 58 04 05 94
Email: contact@taxidue.fr

---
✨ Projet créé avec Laravel 11 - Architecture MVC professionnelle

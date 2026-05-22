# EdneSchool — RentACar

Projet de location de voitures développé avec **Laravel** et **Vite**.

---

##  Lancer le projet

### 1. Configurer l'environnement

Crée un fichier `.env` à la racine du dossier `laravel/` en copiant le fichier d'exemple :

```bash
cp .env.example .env
```

Ouvre ensuite le `.env` et configure la connexion à ta base de données MySQL :

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ton_nom_de_base
DB_USERNAME=ton_utilisateur
DB_PASSWORD=ton_mot_de_passe
```

> Par défaut, `DB_CONNECTION` est défini sur `sqlite` — pense bien à le changer en `mysql`.

---

### 2. Installer les dépendances

```bash
# Installe toutes les dépendances PHP du projet
composer install
```

---

### 3. Générer la clé d'application

```bash
php artisan key:generate
```

> La clé générée sera automatiquement insérée à la ligne `APP_KEY=` de ton `.env`.

---

### 4. (Optionnel) Vider le cache

```bash
php artisan cache:clear
```

---

### 5. Crée la base de donnée 

```bash
php artisan migrate
```

---
### 6. Importé les données dans la base de donnée

> Copier le code qui se trouve dans le fichier `db/` et dans le fichier `data-fixtures.sql` et le coller dans sa base de donnée

---

### 7. Lancer le projet

```bash
npm install 
```

```bash
npm run dev 
```
```bash
php artisan serve
```
> Se rendre sur l'url http://127.0.0.1:8000

---


##  Dépendances

| Package | Version |
|---|---|
| PHP | `^8.3` |
| laravel/framework | `^13.7` |
| laravel/tinker | `^3.0` |
| fakerphp/faker | `^1.23` |
| laravel/pail | `^1.2.5` |
| laravel/pao | `^1.0.6` |
| laravel/pint | `^1.27` |
| mockery/mockery | `^1.6` |
| nunomaduro/collision | `^8.6` |
| phpunit/phpunit | `^12.5.12` |

---

##  Arborescence du projet

```
EdneSchool-RentACar/
│
├── db/                          # Scripts et schéma de la base de données (MySQL)
│
├── laravel/                     # Application Laravel principale
│   ├── app/
│   │   ├── Http/
│   │   │   ├── Controllers/
│   │   │   │   ├── CarController.php
│   │   │   │   └── Controller.php
│   │   │   └── Middleware/
│   │   ├── Models/
│   │   └── Providers/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── node_modules/
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── script/
│   ├── storage/
│   ├── tests/
│   ├── vendor/
│   │
│   ├── .env
│   ├── .env.example
│   ├── .gitignore
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   ├── package.json
│   ├── package-lock.json
│   ├── phpunit.xml
│   ├── vite.config.js
│   └── README.md
│
└── cahier-des-charges.pdf
```
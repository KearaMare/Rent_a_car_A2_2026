# 📦 Scripts Batch pour Laravel - EdneSchool-RentACar

## ⚠️ IMPORTANT : Comment utiliser les scripts

**Tous les scripts doivent être exécutés depuis le dossier racine du projet !**

### ✅ Méthode recommandée :
```batch
cd G:\Buro\Dossier\Html\Repo\EdneSchool-RentACar\laravel
script\init-project.bat
```

OU depuis n'importe quel dossier :
```batch
cd G:\Buro\Dossier\Html\Repo\EdneSchool-RentACar\laravel
script\init-project.bat
```

---

## 🚀 Scripts Disponibles

### 1. `init-project.bat` - Initialisation complète
Initialise tout le projet Laravel du début :
- ✅ Vérification de l'installation de Composer
- ✅ Installation des dépendances PHP (`composer install`)
- ✅ Installation des dépendances Node.js (`npm install`)
- ✅ Création du lien de stockage (`storage:link`)
- ✅ Génération de la clé d'application (`key:generate`)
- ✅ Configuration des permissions

**Usage :**
```batch
script\init-project.bat
```

---

### 2. `migrate.bat` - Migration de la base de données
Efface et recrée la base de données avec les migrations :
- ✅ Lancement des migrations fraîches (`migrate:fresh`)
- ✅ Exécution des seeders (`--seed`)
- ✅ Initialisation des données de test

**Usage :**
```batch
script\migrate.bat
```

---

### 3. `run-tests.bat` - Exécution des tests
Lance tous les tests PHPUnit :
- ✅ Exécution complète des tests
- ✅ Rapport des échecs et succès

**Usage :**
```batch
script\run-tests.bat
```

---

### 4. `build.bat` - Build des assets frontend
Compile et optimise les assets Vite :
- ✅ Vérification de l'installation de Node.js
- ✅ Installation des dépendances npm
- ✅ Build des assets (`npm run build`)
- ✅ Option d'optimisation supplémentaire

**Usage :**
```batch
script\build.bat
```

---

### 5. `clear-cache.bat` - Nettoyage du cache
Nettoie tous les caches Laravel :
- ✅ Cache de configuration
- ✅ Cache de routes
- ✅ Cache des views
- ✅ Cache d'optimisation

**Usage :**
```batch
script\clear-cache.bat
```

---

### 6. `serve.bat` - Lancement du serveur de développement
Démarrage du serveur PHP local :
- ✅ Serveur sur `http://127.0.0.1:8000`
- ✅ Hot Reload automatique

**Usage :**
```batch
script\serve.bat
```

---

### 7. `backup.bat` - Sauvegarde du projet
Crée une sauvegarde compressée du projet :
- ✅ Compression en `.zip`
- ✅ Exclusion des fichiers sensibles (`.env`, `vendor/`, etc.)

**Usage :**
```batch
script\backup.bat
```

---

## 📋 Workflow Recommandé

### 🆕 Première installation du projet :
```batch
script\init-project.bat
script\migrate.bat
script\build.bat
```

### 🔄 Développement quotidien :
```batch
script\serve.bat
```

### 🧹 Après modifications importantes :
```batch
script\clear-cache.bat
script\build.bat
```

### ✅ Tests réguliers :
```batch
script\run-tests.bat
```

### 💾 Sauvegarde :
```batch
script\backup.bat
```

---

## ⚙️ Prérequis

- ✅ **PHP** 8.1+
- ✅ **Composer**
- ✅ **Node.js** 16+
- ✅ **npm**

---

## 📝 Notes Importantes

1. **Fichier `.env`** : Modifiez toujours le fichier `.env` avant de lancer les migrations
2. **Permissions** : Assurez-vous que le dossier `storage/` a les bonnes permissions
3. **Base de données** : Configurez vos informations de connexion dans `.env`
4. **Exécution des scripts** : Tous les scripts changent automatiquement dans le dossier racine du projet

---

## 🔧 Commandes Laravel Utiles

Vous pouvez aussi utiliser directement ces commandes :

```batch
php artisan migrate:fresh --seed
php artisan storage:link
php artisan key:generate
php artisan serve --host=127.0.0.1 --port=8000
npm run dev
npm run build
```

---

## 🐛 Dépannage

### "Fichier composer.json non trouvé"
Exécutez le script depuis le dossier racine du projet :
```batch
cd G:\Buro\Dossier\Html\Repo\EdneSchool-RentACar\laravel
script\init-project.bat
```

### "Node.js n'est pas installé"
Installez Node.js depuis https://nodejs.org/

### "Composer n'est pas installé"
Installez Composer depuis https://getcomposer.org/download/

---

**Développé pour EdneSchool-RentACar Laravel Project**

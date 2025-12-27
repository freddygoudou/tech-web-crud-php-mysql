# TP CRUD PHP/MySQL

Application d'apprentissage des opérations CRUD en PHP avec MySQL en 3 étapes.

## Installation avec Docker

```bash
docker compose up -d
```

Accéder à l'application : `http://localhost:8081/etape1/`

## Installation locale (Ubuntu)

```bash
# Installer les dépendances
sudo apt install -y apache2 php php-mysql php-pdo mysql-server

# Créer la base de données
mysql -u root -p < database.sql

# Configurer config.php avec vos paramètres MySQL
# Copier les fichiers dans /var/www/html/
```

## Les 3 étapes

- **Étape 1** : CRUD avec fichiers séparés (`etape1/`)
- **Étape 2** : CRUD dans un seul fichier (`etape2/`)
- **Étape 3** : CRUD avec AJAX et API REST (`etape3/`)

## Données de test

- Email : `admin@example.com` / Mot de passe : `password123`
- Email : `author@example.com` / Mot de passe : `password123`
- Email : `editor@example.com` / Mot de passe : `password123`
- Email : `guest@example.com` / Mot de passe : `password123`

## Commandes Docker utiles

```bash
docker compose logs          # Voir les logs
docker compose down          # Arrêter
docker compose restart       # Redémarrer
docker compose exec db mysql -u root -prootpassword tp_crud_php  # Accéder à MySQL
```

## Structure de la base de données

Table `users` :

- `id` : INT PRIMARY KEY AUTO_INCREMENT
- `email` : VARCHAR(255) UNIQUE NOT NULL
- `password` : VARCHAR(255) NOT NULL (bcrypt)
- `role` : ENUM('guest', 'admin', 'author', 'editor')
- `created_at` : TIMESTAMP
- `updated_at` : TIMESTAMP

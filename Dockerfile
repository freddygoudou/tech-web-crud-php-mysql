
FROM php:8.2-apache

# ============================================
# MÉTADONNÉES
# ============================================
LABEL maintainer="TP CRUD PHP/MySQL"
LABEL description="Application CRUD PHP/MySQL avec 3 étapes d'apprentissage"

# ============================================
# INSTALLATION DES DÉPENDANCES SYSTÈME
# ============================================

# Mise à jour de la liste des paquets
RUN apt-get update

# Installation des outils et bibliothèques nécessaires
RUN apt-get install -y \
    # Outils de base
    curl \
    wget \
    # Bibliothèques pour les extensions PHP
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    libzip-dev \
    # Outils de développement (pour compiler les extensions)
    build-essential \
    # Utilitaires
    git \
    vim \
    && rm -rf /var/lib/apt/lists/*

# ============================================
# INSTALLATION DES EXTENSIONS PHP
# ============================================

# Installation de l'extension PDO MySQL
# Cette extension est nécessaire pour se connecter à MySQL/MariaDB
RUN docker-php-ext-install pdo pdo_mysql

# Installation de l'extension GD (optionnel, pour le traitement d'images)
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install gd

# Installation de l'extension ZIP (optionnel)
RUN docker-php-ext-install zip

# ============================================
# CONFIGURATION D'APACHE
# ============================================

# Activation du module de réécriture d'URL (mod_rewrite)
# Utile si vous voulez utiliser des URLs propres
RUN a2enmod rewrite

# Configuration Apache personnalisée
# Permet l'exécution de PHP dans tous les répertoires
RUN echo '<Directory /var/www/html>' > /etc/apache2/conf-available/docker-php.conf \
    && echo '    Options Indexes FollowSymLinks' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '    AllowOverride All' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '    Require all granted' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '</Directory>' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '<FilesMatch \.php$>' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '    SetHandler application/x-httpd-php' >> /etc/apache2/conf-available/docker-php.conf \
    && echo '</FilesMatch>' >> /etc/apache2/conf-available/docker-php.conf \
    && a2enconf docker-php

# ============================================
# CONFIGURATION PHP
# ============================================

# Augmentation de la limite de taille des fichiers uploadés
# Utile si vous voulez permettre l'upload de fichiers
RUN echo 'upload_max_filesize = 10M' >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo 'post_max_size = 10M' >> /usr/local/etc/php/conf.d/uploads.ini

# Configuration de l'affichage des erreurs (pour le développement)
# En production, mettre display_errors = Off
RUN echo 'display_errors = On' >> /usr/local/etc/php/conf.d/errors.ini \
    && echo 'error_reporting = E_ALL' >> /usr/local/etc/php/conf.d/errors.ini

# ============================================
# COPIE DES FICHIERS DE L'APPLICATION
# ============================================

# Définir le répertoire de travail
WORKDIR /var/www/html

# Copier tous les fichiers de l'application
# Le contexte de build doit être le répertoire contenant ce Dockerfile
COPY . /var/www/html/

# Définir les permissions appropriées
# www-data est l'utilisateur utilisé par Apache
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html

# ============================================
# EXPOSITION DU PORT
# ============================================

# Apache écoute sur le port 80 par défaut
EXPOSE 80

# ============================================
# COMMANDE PAR DÉFAUT
# ============================================

# Démarrer Apache en mode foreground
# -D FOREGROUND : garde Apache en premier plan (nécessaire pour Docker)
CMD ["apache2-foreground"]


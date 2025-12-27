-- ============================================
-- Script d'initialisation MySQL pour Docker
-- ============================================
-- Ce script autorise les connexions depuis le réseau Docker
-- et crée les utilisateurs nécessaires

-- Autoriser root à se connecter depuis n'importe quel hôte du réseau
-- '%' signifie n'importe quel hôte
CREATE USER IF NOT EXISTS 'root'@'%' IDENTIFIED BY 'rootpassword';
GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' WITH GRANT OPTION;

-- Créer l'utilisateur tp_user s'il n'existe pas déjà
CREATE USER IF NOT EXISTS 'tp_user'@'%' IDENTIFIED BY 'tp_password';
GRANT ALL PRIVILEGES ON tp_crud_php.* TO 'tp_user'@'%';

-- Appliquer les changements
FLUSH PRIVILEGES;


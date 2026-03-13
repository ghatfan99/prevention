#!/bin/bash
set -e

# Variables (adapt or pass as arguments)
DB_NAME="prevention_db"
DB_USER="prevention_user"
read -s -p "Enter DB password for $DB_USER: " DB_PASSWORD
echo
SQL_FILE="create_db.sql"
SCHEMA_NAME="prevention"
LOG_FILE="db_setup_$(date +%Y%m%d_%H%M%S).log"
# *** *** *** #

# Log all actions and errors
exec > >(tee -a "$LOG_FILE") 2>&1

# Function to check if a role exists
role_exists() {
  sudo -u postgres psql -tAc "SELECT 1 FROM pg_roles WHERE rolname='$1'" | grep -q 1
}

# Function to check if a database exists
db_exists() {
  sudo -u postgres psql -tAc "SELECT 1 FROM pg_database WHERE datname='$1'" | grep -q 1
}

# 1. Forcer la déconnexion (only if db exists)
if db_exists "$DB_NAME"; then
  echo "Déconnexion des utilisateurs de la base $DB_NAME..."
  sudo -u postgres psql -c "SELECT pg_terminate_backend(pid) FROM pg_stat_activity WHERE datname = '$DB_NAME' AND pid <> pg_backend_pid();"
fi

# 2. Supprimer la base (only if exists)
if db_exists "$DB_NAME"; then
  echo "Suppression de la base $DB_NAME..."
  sudo -u postgres psql -c "DROP DATABASE $DB_NAME;"
fi

# 3. Réattribuer et supprimer les objets du rôle (only if role exists)
if role_exists "$DB_USER"; then
  echo "Nettoyage des objets liés au rôle $DB_USER..."
  sudo -u postgres psql -c "REASSIGN OWNED BY $DB_USER TO postgres;"
  sudo -u postgres psql -c "DROP OWNED BY $DB_USER;"
fi

# 4. Supprimer le rôle (only if exists)
if role_exists "$DB_USER"; then
  echo "Suppression du rôle $DB_USER..."
  sudo -u postgres psql -c "DROP ROLE $DB_USER;"
fi

# 5. Recréer l'utilisateur
echo "Création du rôle $DB_USER..."
sudo -u postgres psql -c "CREATE USER $DB_USER WITH PASSWORD '$DB_PASSWORD';"

# 6. Recréer la base
echo "Création de la base $DB_NAME"
sudo -u postgres psql -c "CREATE DATABASE $DB_NAME ENCODING 'UTF8' OWNER $DB_USER;"

# 7. Créer le schéma
echo "Création du schéma $SCHEMA_NAME..."
sudo -u postgres psql -d "$DB_NAME" -c "CREATE SCHEMA IF NOT EXISTS $SCHEMA_NAME AUTHORIZATION $DB_USER;"

# 8. Exécuter le script SQL
if [ -f "$SQL_FILE" ]; then
  echo "Exécution du script $SQL_FILE..."
  sudo -u postgres psql -d "$DB_NAME" -f "$SQL_FILE"
else
  echo "Erreur : Le fichier $SQL_FILE n'existe pas dans le dossier courant."
  exit 1
fi

# 9. Configurer les privilèges et le search_path
echo "Configuration des privilèges et du search_path pour $DB_USER..."
sudo -u postgres psql -d "$DB_NAME" -c "GRANT ALL PRIVILEGES ON SCHEMA $SCHEMA_NAME TO $DB_USER;"
sudo -u postgres psql -d "$DB_NAME" -c "GRANT ALL PRIVILEGES ON ALL TABLES IN SCHEMA $SCHEMA_NAME TO $DB_USER;"
sudo -u postgres psql -d "$DB_NAME" -c "ALTER USER $DB_USER SET search_path TO $SCHEMA_NAME, public;"

# *** *** *** #

echo "----------------------------------------------------"
echo "Succès : Base de données recréée et configurée."
echo "Utilisateur : $DB_USER | Base : $DB_NAME | Schéma : $SCHEMA_NAME"
echo "Log disponible dans $LOG_FILE"
echo "----------------------------------------------------"
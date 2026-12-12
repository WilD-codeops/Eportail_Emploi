# Docker — EPortail Emploi

Ce guide explique comment lancer l'application PHP et MySQL avec Docker Compose.

## Prérequis

- Docker Desktop avec Docker Compose
- Git

## Installation

Exécutez les commandes depuis la racine du projet, là où se trouve `compose.yaml`.

### 1. Créer le fichier du mot de passe MySQL

Docker Compose lit le secret depuis `db/password.txt` sur votre machine. Ce fichier est ignoré par Git : chaque personne qui installe le projet doit le créer localement avant de démarrer les conteneurs.

**Windows — PowerShell :**

```powershell
New-Item -ItemType Directory -Force db | Out-Null
$password = Read-Host "Mot de passe MySQL root" -AsSecureString
$plainPassword = [System.Net.NetworkCredential]::new("", $password).Password
[System.IO.File]::WriteAllText(
    (Join-Path $PWD "db\password.txt"),
    $plainPassword,
    [System.Text.UTF8Encoding]::new($false)
)
Remove-Variable password, plainPassword
```

**Linux / macOS — Bash :**

```bash
mkdir -p db
read -rsp "Mot de passe MySQL root : " DB_PASSWORD
printf '\n'
printf '%s' "$DB_PASSWORD" > db/password.txt
unset DB_PASSWORD
```

Le fichier doit contenir uniquement le mot de passe, sur une ligne. Ne le partagez pas et ne le forcez jamais dans Git. Vous pouvez vérifier qu'il est ignoré avec :

```bash
git check-ignore db/password.txt
```

### 2. Démarrer l'application

```bash
docker compose up --build
```

- Application : <http://localhost:9000>
- MySQL depuis la machine hôte : `localhost:3306`

Pour lancer les conteneurs en arrière-plan, utilisez `docker compose up --build -d`.

## Fonctionnement du secret

Le chemin `db/password.txt` est celui du fichier sur votre machine, relativement à `compose.yaml`. Compose le rend accessible aux services déclarés dans `compose.yaml` sous le chemin `/run/secrets/db-password`, à l'intérieur de leurs conteneurs.

Le conteneur MySQL utilise `MYSQL_ROOT_PASSWORD_FILE` pour lire le mot de passe. L'application PHP reçoit `DB_PASSWORD_FILE` et le lit dans `config/database.php`. Docker ne crée ni ne modifie de fichier `.env`.

Le secret évite d'écrire le mot de passe dans le dépôt ou directement dans le fichier Compose. Le fichier source reste toutefois présent en clair sur la machine hôte : protégez son accès et utilisez un gestionnaire de secrets adapté pour un déploiement en production.

## Commandes utiles

```bash
# Voir l'état des conteneurs
docker compose ps

# Afficher les journaux
docker compose logs -f

# Arrêter les conteneurs (les données MySQL sont conservées)
docker compose down
```

Le volume `mysql-data` conserve les données de MySQL après l'arrêt. **Ne lancez pas `docker compose down -v` sauf si vous souhaitez aussi supprimer ces données.**

## Dépannage

- **Le secret est introuvable** : vérifiez que `db/password.txt` existe à la racine du projet avant de lancer Compose.
- **MySQL ou l'application refuse la connexion** : vérifiez que le secret contient le bon mot de passe et qu'il n'y a pas d'espace ajouté avant ou après.
- **Vous avez changé le mot de passe mais l'ancien est toujours utilisé** : le volume MySQL conserve les identifiants initialisés lors de sa création. Changer le fichier secret ne modifie pas automatiquement le mot de passe d'une base déjà initialisée.

Pour repartir de zéro, supprimer le volume efface également toutes les données MySQL. Sauvegardez-les avant toute suppression.

## Documentation du projet

- [README.md](README.md) : installation classique avec WAMP et présentation du projet
- [ARCHITECTURE.md](ARCHITECTURE.md) : architecture et documentation technique

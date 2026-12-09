# GUIDE D'INSTALLATION ET DE COLLABORATION
## Projet Hotelintsika — FlightPHP, SQLite et GitHub

---

# 1. Présentation du projet

**Nom :** Hotelintsika  
**Dépôt GitHub :** https://github.com/FyCarine/Hotelintsika

Technologies utilisées :
- PHP 8.2
- FlightPHP
- Composer
- SQLite
- PDO
- HTML / CSS / JavaScript
- Twig

Chaque membre doit avoir un environnement fonctionnel et travailler sur sa propre branche Git.

# 2. Prérequis à installer

Avant de commencer, chaque membre doit disposer des outils suivants :

| Outil | Version recommandée |
|---|---|
| PHP | 8.2 ou supérieur |
| Composer | Version récente |
| Git | Version récente |
| GitHub Desktop | Version récente |
| Visual Studio Code | Version récente |

## Vérifier les installations

Ouvrir PowerShell et exécuter :

```powershell
php -v
composer --version
git --version
```

## Vérifier les extensions PHP

```powershell
php -m
```

Vérifier particulièrement la présence de :

- PDO
- pdo_sqlite
- sqlite3
- zip

Si une extension manque, vérifier le fichier `php.ini` de l'installation PHP utilisée par le terminal.

# 3. Récupérer le projet depuis GitHub

## Première installation

1. Ouvrir GitHub Desktop.
2. Cliquer sur `File` puis `Clone repository`.
3. Sélectionner l'onglet `URL`.
4. Coller l'adresse :

```text
https://github.com/FyCarine/Hotelintsika.git
```

5. Choisir le dossier local dans lequel enregistrer le projet.
6. Cliquer sur `Clone`.

Exemple de dossier :

```text
D:\Fy\S5\web\Hotelintsika
```

## Si le projet est déjà présent sur l'ordinateur

Dans GitHub Desktop :

1. Ouvrir le dépôt Hotelintsika.
2. Sélectionner la branche `develop`.
3. Cliquer sur `Fetch origin`.
4. Si le bouton `Pull origin` apparaît, cliquer dessus.

# 4. Installer les dépendances du projet

Ouvrir le dossier Hotelintsika dans Visual Studio Code.

Ouvrir le terminal PowerShell à la racine du projet.

Exécuter :

```powershell
composer install
```

Cette commande installe les dépendances définies dans `composer.lock`.

**Important :** utiliser `composer install` et non `composer update` pour conserver les mêmes versions de dépendances que le reste de l'équipe.

# 5. Configurer les fichiers locaux

Le projet utilise des fichiers de configuration locaux qui ne sont pas envoyés sur GitHub.

À la racine du projet, exécuter :

```powershell
Copy-Item .env.example .env
```

Puis :

```powershell
Copy-Item .\app\config\config_sample.php .\app\config\config.php
```

Si les fichiers `.env` ou `config.php` existent déjà, ne pas les écraser.

## Configurer la base de données

Ouvrir :

```text
app/config/config.php
```

Vérifier la configuration SQLite :

```php
'database' => [
    'driver' => 'sqlite',
    'host' => 'localhost',
    'dbname' => '',
    'user' => '',
    'password' => '',
    'file_path' => __DIR__ . '/../../database/database.sqlite',
    'charset' => 'utf8mb4',
],
```

Le chemin doit pointer vers le fichier :

```text
database/database.sqlite
```

# 6. Créer la base de données

À la racine du projet, exécuter :

```powershell
php database/create_database.php
```

Cette commande crée la base SQLite à partir des scripts SQL du projet.

Ensuite, vérifier les tables :

```powershell
php database/check_database.php
```

Les tables attendues sont :

- roles
- users
- customers
- categories
- products
- orders
- order_lines

La base contient également des données de démonstration.

# 7. Lancer l'application

À la racine du projet, exécuter :

```powershell
php -S localhost:8000 -t public
```

Ouvrir le navigateur et accéder à :

```text
http://localhost:8000
```

Pour tester la connexion à la base de données :

```text
http://localhost:8000/test-db
```

Si les produits de démonstration apparaissent au format JSON, la connexion à SQLite fonctionne.

Pour arrêter le serveur :

```text
Ctrl + C
```

# 8. Organisation des branches Git

Le projet utilise plusieurs branches afin que les deux membres puissent travailler sans modifier directement le travail de l'autre.

| Branche | Utilisation |
|---|---|
| main | Version stable du projet |
| develop | Branche commune de développement |
| feature/clients | Développement du module Clients |
| feature/auth | Développement de l'authentification |

## Répartition du travail

**Membre 1 :** travaille sur `feature/clients`.

Responsabilités :
- Gestion des clients
- Liste des clients
- Pagination
- Détails d'un client
- Ajout d'un client
- Modification d'un client
- Suppression d'un client

**Membre 2 :** travaille sur `feature/auth`.

Responsabilités :
- Inscription
- Connexion
- Déconnexion
- Gestion des sessions
- Gestion des rôles
- Protection des routes selon les permissions

# 9. Règles de collaboration avec GitHub Desktop

## A. Avant de commencer à travailler

Chaque membre doit récupérer les dernières modifications de `develop`.

Dans GitHub Desktop :

1. Sélectionner la branche `develop`.
2. Cliquer sur `Fetch origin`.
3. Cliquer sur `Pull origin` si nécessaire.
4. Sélectionner sa propre branche.

Exemple pour le membre qui travaille sur les clients :

```text
develop → feature/clients
```

Exemple pour le membre qui travaille sur l'authentification :

```text
develop → feature/auth
```

## B. Fusionner develop dans sa branche

Il est conseillé de récupérer régulièrement les modifications de `develop`.

Dans GitHub Desktop :

1. Sélectionner sa branche de travail.
2. Ouvrir le menu `Branch`.
3. Cliquer sur `Merge into current branch`.
4. Choisir `develop`.
5. Cliquer sur `Create a merge commit`.

Si des conflits apparaissent, les résoudre avant de continuer.

## C. Enregistrer son travail

Après avoir terminé une partie du développement :

1. Ouvrir l'onglet `Changes`.
2. Vérifier les fichiers modifiés.
3. Écrire un message de commit clair.
4. Cliquer sur `Commit to feature/clients` ou `Commit to feature/auth`.

Exemples de messages :

```text
feat: create customer model
feat: add customer list
feat: implement customer creation
fix: correct customer validation
```

## D. Envoyer son travail sur GitHub

Après le commit :

1. Vérifier que la bonne branche est sélectionnée.
2. Cliquer sur `Push origin`.

Cela envoie les commits locaux vers GitHub.

## E. Fusionner le travail dans develop

Lorsque le module est suffisamment avancé :

1. Ouvrir GitHub dans le navigateur.
2. Accéder au dépôt Hotelintsika.
3. Créer une Pull Request.
4. Choisir la branche source (`feature/clients` ou `feature/auth`).
5. Choisir `develop` comme branche de destination.
6. Vérifier les modifications.
7. Valider la Pull Request après vérification.

**Important :** ne jamais développer directement sur `main` ou `develop`. Chaque membre travaille sur sa branche dédiée.

# 10. Commandes Git PowerShell utiles

Ces commandes sont utiles pour vérifier et gérer le dépôt depuis le terminal.

## Vérifier la branche actuelle

```powershell
git branch
```

## Vérifier l'état du dépôt

```powershell
git status
```

## Récupérer les dernières informations du dépôt distant

```powershell
git fetch origin
```

## Changer de branche

```powershell
git switch develop
```

## Mettre à jour develop

```powershell
git pull origin develop
```

## Revenir sur sa branche

```powershell
git switch feature/clients
```

Ou pour le membre responsable de l'authentification :

```powershell
git switch feature/auth
```

## Fusionner develop dans sa branche

```powershell
git merge develop
```

## Envoyer les modifications sur GitHub

```powershell
git push origin feature/clients
```

Ou :

```powershell
git push origin feature/auth
```

## Voir les derniers commits

```powershell
git log --oneline -5
```

# 11. Fichiers à ne pas envoyer sur GitHub

Certains fichiers sont personnels ou générés automatiquement.

Ne pas envoyer :

- `vendor/`
- `.env`
- `app/config/config.php`
- `database/database.sqlite`
- Les fichiers de cache et de logs

Le fichier `composer.lock`, en revanche, doit rester suivi par Git.

# 12. Bonnes pratiques de travail

1. Toujours vérifier sa branche avant de modifier le code.
2. Toujours récupérer les dernières modifications de `develop` avant de commencer une nouvelle tâche.
3. Faire des commits réguliers et compréhensibles.
4. Ne pas modifier directement le travail de l'autre membre sur sa branche.
5. Ne pas envoyer les fichiers de configuration personnels.
6. Tester son code avant de créer une Pull Request.
7. Vérifier que l'application fonctionne après chaque fusion.
8. Ne pas utiliser `composer update` sans décision commune de l'équipe.

# 13. Résumé du fonctionnement de l'équipe

```text
                  main
                   |
                develop
                /     \
               /       \
     feature/clients   feature/auth
           |                |
       Membre 1          Membre 2
           |                |
         Push             Push
           |                |
       Pull Request     Pull Request
           \                /
            \              /
               develop
```

**Objectif :** chaque membre développe indépendamment son module, puis les deux modules sont intégrés progressivement dans `develop`. Une fois le projet testé et stable, `develop` pourra être fusionnée dans `main`.

---

**Fin du guide — Projet Hotelintsika**
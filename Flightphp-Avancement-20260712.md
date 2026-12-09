# Suivi d'avancement du binôme

> Fichier à remplir au fil du projet et à rendre au format Markdown.
> Garder la structure telle quelle : remplacer uniquement les champs `…` et cocher les cases `[x]`.

## Identité du binôme

| Champ | Valeur |
|---|---|
| Membre 1 (nom, prénom) | TiaryXD |
| ETU 1 (numéro étudiant du membre 1) | 4254 |
| Membre 2 (nom, prénom) | FyCarine |
| ETU 2 (numéro étudiant du membre 2) | 2804 |
| Contexte choisi (gargote, papeterie, autre) | gargote |
| Nom du projet | Hotelintsika |
| Adresse du dépôt Git | https://github.com/FyCarine/Hotelintsika |

**Légende des statuts :** `À faire` · `En cours` · `Terminé` · `Bloqué`

---

## Vue d'ensemble

| # | Étape | Statut | Date de fin |
|---|---|---|---|
| 1 | Organisation du binôme | Terminé | 07/12/2026 |
| 2 | Environnement installé | Terminé | 07/12/2026 |
| 3 | Premier « Hello » avec Flight | Terminé | 07/12/2026 |
| 4 | Cahier des charges lu et note de recherche commencée | Terminé | 07/12/2026 |
| 5 | Modèle de données et base SQLite | En cours | 08/12/2026 |
| 6 | Première entité de bout en bout (clients) | À faire | … |
| 7 | Authentification et rôles | À faire | … |
| 8 | Maquettes et retours visuels | À faire | … |
| 9 | Jalon de fin de séance | À faire | … |

---

## Étape 1 : Organisation du binôme

- [x] Contexte et nom du projet choisis
- [x] Dépôt Git partagé créé, les deux membres y ont accès
- [x] `.gitignore` en place (au minimum `vendor/`)
- [x] Règles de travail écrites (branches, messages de commit)

**Répartition du travail pour cette étape :**
- Contexte et nom: TiaryXD / FyCarine
- Depot Git: FyCarine
- `.gitignore`: TiaryXD


**Difficultés rencontrées :** …

---

## Étape 2 : Environnement

- [x] PHP installé (version : 8.2.12)
- [x] Composer installé (version : …)
- [x] Extension `pdo_sqlite` présente (vérifiée avec `php -m`)
- [x] Environnement identique ou comparable chez les deux membres

**Difficultés rencontrées et solutions trouvées :** …

---

## Étape 3 : Premier « Hello » avec Flight

- [x] FlightPHP installé
- [x] Une première route répond dans le navigateur
- [x] Choix de départ : ~~minimal~~ / squelette (barrer la mention inutile)
- [x] Le rôle de chaque dossier ou fichier principal est compris

**Explication, en 3 lignes, du chemin parcouru par une requête (navigateur, route, réponse) :**

La route reçoit l'adresse puis le contrôleur décide quoi faire,le modele communique avec la base de données et la vue affiche les résultats.

…

---

## Étape 4 : Cahier des charges et note de recherche

- [x] Cahier des charges lu par les deux membres
- [x] Rôles et droits de chaque rôle définis (tableau ci-dessous)
- [ ] Réponses aux pistes de recherche commencées

**Droits par rôle :**

| Action | Visiteur | Utilisateur | Gestionnaire | Administrateur |
|---|---|---|---|---|
| **ACCÈS AUX INFORMATIONS PUBLIQUES** | | | | |
| Consulter la présentation de la gargote | Oui | Oui | Oui | Oui |
| Voir les plats disponibles | Oui | Oui | Oui | Oui |
| Rechercher un plat | Oui | Oui | Oui | Oui |
| Consulter les plats par catégorie | Oui | Oui | Oui | Oui |
| Voir le nom, la description et le prix d'un plat | Oui | Oui | Oui | Oui |
| Voir la disponibilité d'un plat | Oui | Oui | Oui | Oui |
| Consulter les coordonnées et les horaires | Oui | Oui | Oui | Oui |
| Consulter les promotions du jour | Oui | Oui | Oui | Oui |
| Voir les plats populaires | Oui | Oui | Oui | Oui |
| Consulter les informations de localisation | Oui | Oui | Oui | Oui |
| Consulter les moyens de paiement acceptés | Oui | Oui | Oui | Oui |
| **TABLEAU DE BORD** | | | | |
| Consulter les commandes du jour | Non | Oui | Oui | Non |
| Consulter les statistiques et les graphiques | Non | Non | Oui | Non |
| Suivre les commandes en cours | Non | Oui | Oui | Non |
| Consulter le chiffre d'affaires journalier, hebdomadaire et mensuel | Non | Non | Oui | Non |
| Identifier les plats les plus vendus | Non | Non | Oui | Non |
| Identifier les plats les moins vendus | Non | Non | Oui | Non |
| Consulter les performances des employés | Non | Non | Oui | Non |
| **GESTION DES CLIENTS** | | | | |
| Consulter la liste des clients | Non | Oui | Oui | Non |
| Ajouter un client | Non | Oui | Oui | Non |
| Modifier les informations d'un client | Non | Oui | Oui | Non |
| Supprimer un client | Non | Non | Oui | Non |
| **GESTION DES COMMANDES** | | | | |
| Créer une commande | Non | Oui | Oui | Non |
| Consulter une commande | Non | Oui | Oui | Non |
| Modifier une commande | Non | Oui | Oui | Non |
| Annuler une commande | Non | Oui | Oui | Non |
| Ajouter plusieurs plats dans une même commande | Non | Oui | Oui | Non |
| Calculer automatiquement le montant total | Non | Oui | Oui | Non |
| Appliquer une réduction autorisée | Non | Oui | Oui | Non |
| Choisir le type de commande (sur place ou à emporter) | Non | Oui | Oui | Non |
| Modifier le statut d'une commande | Non | Oui | Oui | Non |
| Consulter l'historique de ses propres commandes | Non | Oui | Oui | Non |
| Imprimer ou générer un ticket de commande | Non | Oui | Oui | Non |
| **GESTION DES PRODUITS** | | | | |
| Consulter la liste des plats | Oui | Oui | Oui | Oui |
| Ajouter un produit | Non | Non | Oui | Non |
| Modifier un produit | Non | Non | Oui | Non |
| Supprimer définitivement un produit | Non | Non | Oui | Non |
| Gérer les prix des plats | Non | Non | Oui | Non |
| Activer ou désactiver la disponibilité d'un plat | Non | Non | Oui | Non |
| **GESTION DES CATÉGORIES** | | | | |
| Consulter les catégories | Oui | Oui | Oui | Oui |
| Ajouter une catégorie | Non | Non | Oui | Non |
| Modifier une catégorie | Non | Non | Oui | Non |
| Supprimer une catégorie | Non | Non | Oui | Non |
| **GESTION DU STOCK** | | | | |
| Consulter les quantités disponibles | Non | Oui | Oui | Non |
| Gérer les quantités disponibles | Non | Non | Oui | Non |
| **GESTION DES PROMOTIONS** | | | | |
| Consulter les promotions | Oui | Oui | Oui | Oui |
| Créer une promotion | Non | Non | Oui | Non |
| Modifier et gérer les promotions | Non | Non | Oui | Non |
| **RAPPORTS ET FINANCES** | | | | |
| Consulter les ventes et les recettes | Non | Non | Oui | Non |
| Gérer les dépenses et les charges de la gargote | Non | Non | Oui | Non |
| Exporter les rapports en PDF ou Excel | Non | Non | Oui | Non |
| **GESTION DES UTILISATEURS** | | | | |
| Créer un compte utilisateur ou gestionnaire | Non | Non | Non | Oui |
| Consulter les comptes utilisateurs | Non | Non | Non | Oui |
| Modifier les comptes utilisateurs | Non | Non | Non | Oui |
| Désactiver ou réactiver un compte | Non | Non | Non | Oui |
| Créer et modifier les rôles | Non | Non | Non | Oui |
| Attribuer un rôle à un compte | Non | Non | Non | Oui |
| Attribuer et retirer les permissions | Non | Non | Non | Oui |
| Réinitialiser le mot de passe d'un compte | Non | Non | Non | Oui |
| Bloquer ou débloquer un compte | Non | Non | Non | Oui |
| **SÉCURITÉ ET JOURNAL D'ACTIVITÉ** | | | | |
| Gérer les accès et les sessions | Non | Non | Non | Oui |
| Consulter les dernières connexions | Non | Non | Non | Oui |
| Consulter le journal des actions effectuées | Non | Non | Oui | Oui |
| Consulter l'historique des modifications | Non | Non | Oui | Oui |
| **PROFIL ET PARAMÈTRES** | | | | |
| Modifier ses propres informations personnelles | Non | Oui | Oui | Oui |
| Modifier son propre mot de passe | Non | Oui | Oui | Oui |
| Gérer les paramètres généraux de la gargote | Non | Non | Oui | Non |
| Gérer les paramètres techniques de l'application | Non | Non | Non | Oui |
| Gérer les paramètres de sécurité des comptes | Non | Non | Non | Oui |
| Sauvegarder et restaurer les données | Non | Non | Non | Oui |


**Pistes de recherche traitées :**

| Piste | Réponse en 3 à 5 lignes | Source consultée |
|---|---|---|
| … | … | … |

---

## Étape 5 : Modèle de données et base SQLite

- [x] Attributs, types, clés et contraintes définis pour chaque entité
- [ ] Schéma du modèle dessiné (image ou fichier ajouté au dépôt)
- [x] Fichier `schema.sql` écrit
- [x] Fichier `seed.sql` avec des données de démonstration
- [x] Base SQLite créée à partir des scripts
- [x] Connexion PDO fonctionnelle

**Entités retenues et choix importants (clés, contraintes, suppression logique ou non) :**

…

**Difficultés rencontrées :** …

---

## Étape 6 : Première entité de bout en bout (clients)

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Liste | [x] | 08/12/2026 | ETU 2 |
| Pagination | [x] | 08/12/2026 | ETU 2 |
| Détail | [x] | 08/12/2026 | ETU 2 |
| Page 404 pour un identifiant inexistant | [x] | 08/12/2026 | ETU 2 |
| Formulaire de création avec validation côté serveur | [x] | 08/12/2026 | ETU 2 |
| Modification | [x] | 08/12/2026 | ETU 2 |
| Suppression avec confirmation | [x] | 08/12/2026 | ETU 2 |

**Choix techniques justifiés (organisation du code, gestion des erreurs, validation) :**

On a choisi une architecture MVC avec une couche Service pour organiser le code et séparer les responsabilités. Les contrôleurs gèrent les requêtes, les Services coordonnent les traitements et les Modèles s’occupent de l’accès aux données et de la validation

Les erreurs sont gérées avec des messages adaptés et des réponses appropriées, une page 404 lorsqu’une ressource est introuvable. Les données sont validées côté serveur avant leur enregistrement pour garantir leur fiabilité

---

## Étape 7 : Authentification et rôles

| Fonction | Fait | Date | Réalisé par (ETU 1, ETU 2 ou les deux) |
|---|---|---|---|
| Inscription | [ ] | … | … |
| Connexion avec mot de passe haché | [ ] | … | … |
| Déconnexion | [ ] | … | … |
| Protection des pages selon le rôle | [ ] | … | … |
| Contrôle des droits sur chaque route | [ ] | … | … |

**Test de sécurité réalisé (exemple : changer l'identifiant dans l'adresse) et résultat :**

…

---

## Étape 8 : Maquettes et retours visuels

- [ ] Croquis ou maquettes des écrans principaux ajoutés au dépôt
- [ ] Messages de succès et d'erreur présents
- [ ] État « liste vide » présent
- [ ] Indicateur de chargement ou retour après une action

**Décisions de design prises (couleurs, polices, composants) :** …

---

## Étape 9 : Jalon de fin de séance

- [ ] Dépôt Git propre, avec un historique de commits lisible
- [ ] `README` expliquant comment installer et lancer le projet
- [ ] Base SQLite créée par script
- [ ] Liste des clients affichée depuis la base

**Adresse du dernier commit : …**

---

## Journal de séance

Une ligne par séance de travail.

| Date | Durée | Réalisé | Reste à faire | Blocages |
|---|---|---|---|---|
| … | … | … | … | … |

---

## Répartition globale du travail

| Membre | Principales contributions |
|---|---|
| Membre 1 | … |
| Membre 2 | … |

---

## Bilan du binôme

**Points réussis :** …

**Difficultés principales du projet :** …

**Notions apprises sur les fondamentaux du web (routes, données envoyées, accès à la base) :** …

**Points à reprendre avec l'enseignant :** …

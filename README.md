# Mobile Money — Simulateur d'opérateur (Projet Final S4)

Application simulant un opérateur de mobile money, développée avec
**PHP / CodeIgniter 4**, **SQLite3**, **Bootstrap 5**.

## Fonctionnalités (Version 1)

**Côté opérateur** (`/admin`)
- Configuration des préfixes valables (ex: 033, 037)
- Types d'opération (dépôt, retrait, transfert) + barèmes de frais par tranche de montant (modifiables)
- Situation des gains (frais perçus, par type d'opération et au total)
- Situation des comptes clients

**Côté client** (`/login`, `/client/*`)
- Login automatique par numéro de téléphone (compte créé automatiquement, aucune inscription)
- Consultation du solde
- Dépôt / Retrait / Transfert (frais calculés automatiquement)
- Historique des opérations

## Prérequis

- PHP >= 8.1 avec l'extension `sqlite3` / `pdo_sqlite` activée
- Composer

## Installation et lancement en local

\`\`\`bash
# 1. Installer les dépendances PHP
composer install

# 2. Vérifier le fichier .env (déjà fourni, à adapter si besoin)
#    Si absent : cp env .env

# 3. Initialiser la base de données SQLite à partir de base.sql
php init-db.php

# 4. Lancer le serveur de développement
php spark serve
\`\`\`

L'application est alors accessible sur **http://localhost:8080**.

## Comptes de démonstration

Le script `init-db.php` crée deux comptes de test (préfixes 033 et 037) :

| Numéro     | Solde initial |
|------------|---------------|
| 0331234567 | 50 000 Ar     |
| 0372345678 | 20 000 Ar     |

Connectez-vous simplement avec l'un de ces numéros sur `/login`, ou avec
n'importe quel autre numéro commençant par un préfixe actif (033 ou 037) :
le compte sera créé automatiquement avec un solde de 0.

Accès opérateur (back-office) : **http://localhost:8080/admin**

## Réinitialiser la base

\`\`\`bash
php init-db.php
\`\`\`
Le script demande confirmation avant d'écraser une base existante.

## Structure du projet

\`\`\`
app/
  Controllers/
    AuthController.php          -> login client par numéro
    Admin/                      -> back-office opérateur
    Client/                     -> espace client
  Models/                       -> accès aux données (Prefixe, TypeOperation, BaremeFrais, Compte, Transaction)
  Libraries/CalculFrais.php     -> logique de calcul des frais par tranche
  Filters/ClientAuth.php        -> protège les routes /client/*
  Views/
    layouts/                    -> gabarits Bootstrap (client / admin)
    client/, admin/             -> vues
base.sql                        -> schéma + données (tables, vues, seed)
init-db.php                     -> script d'initialisation de la base SQLite
Taches.md                       -> suivi des travaux du binôme
\`\`\`

## Notes techniques

- Les montants sont exprimés en Ariary (Ar), sans décimales.
- Règles de calcul appliquées :
  - **Dépôt** : le compte est crédité du montant (frais nul par défaut, configurable).
  - **Retrait** : le compte est débité de `montant + frais`.
  - **Transfert** : l'émetteur est débité de `montant + frais`, le destinataire est crédité du `montant`.
- Toutes les opérations sont enregistrées dans `transactions` et visibles dans l'historique client
  ainsi que dans la situation des gains côté opérateur.
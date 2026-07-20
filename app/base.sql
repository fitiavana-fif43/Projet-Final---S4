-- =====================================================================
-- base.sql
-- Simulateur d'opérateur Mobile Money
-- Script unique de création des tables, vues et données de démarrage
-- Moteur : SQLite3
-- =====================================================================

PRAGMA foreign_keys = ON;

-- ---------------------------------------------------------------------
-- Table: prefixes
-- Préfixes téléphoniques valides pour l'opérateur (ex: 033, 037)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS prefixes;
CREATE TABLE prefixes (
    id          INTEGER PRIMARY KEY AUTOINCREMENT,
    prefixe     TEXT NOT NULL UNIQUE,
    nom         TEXT NOT NULL DEFAULT '',
    actif       INTEGER NOT NULL DEFAULT 1,
    date_creation TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Table: types_operation
-- depot / retrait / transfert
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS types_operation;
CREATE TABLE types_operation (
    id      INTEGER PRIMARY KEY AUTOINCREMENT,
    code    TEXT NOT NULL UNIQUE,   -- depot | retrait | transfert
    libelle TEXT NOT NULL,
    actif   INTEGER NOT NULL DEFAULT 1
);

-- ---------------------------------------------------------------------
-- Table: baremes_frais
-- Tranches de frais par type d'opération (modifiable par l'opérateur)
-- frais_type: 'fixe' (montant fixe) ou 'pourcentage' (ex: 1.5 = 1.5%)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS baremes_frais;
CREATE TABLE baremes_frais (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    type_operation_id   INTEGER NOT NULL,
    montant_min         REAL NOT NULL,
    montant_max         REAL NOT NULL,
    frais_type          TEXT NOT NULL CHECK (frais_type IN ('fixe','pourcentage')),
    valeur_frais        REAL NOT NULL,
    FOREIGN KEY (type_operation_id) REFERENCES types_operation(id) ON DELETE CASCADE
);

-- ---------------------------------------------------------------------
-- Table: comptes
-- Comptes clients, créés automatiquement à la première connexion
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS comptes;
CREATE TABLE comptes (
    id                  INTEGER PRIMARY KEY AUTOINCREMENT,
    numero_telephone    TEXT NOT NULL UNIQUE,
    solde               REAL NOT NULL DEFAULT 0,
    date_creation       TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Table: autres_operateurs  (V2)
-- Préfixes des opérateurs concurrents + commission additionnelle
-- appliquée aux transferts sortants vers ces opérateurs.
-- montant_regle : cumul déjà "réglé/envoyé" à cet opérateur (suivi de règlement)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS autres_operateurs;
CREATE TABLE autres_operateurs (
    id                      INTEGER PRIMARY KEY AUTOINCREMENT,
    nom                     TEXT NOT NULL,
    prefixe                 TEXT NOT NULL UNIQUE,
    commission_pourcentage  REAL NOT NULL DEFAULT 0,
    actif                   INTEGER NOT NULL DEFAULT 1,
    montant_regle           REAL NOT NULL DEFAULT 0,
    date_creation           TEXT NOT NULL DEFAULT (datetime('now'))
);

-- ---------------------------------------------------------------------
-- Table: transactions
-- Historique de toutes les opérations (dépôt / retrait / transfert)
-- autre_operateur_id : renseigné uniquement pour un transfert sortant
--                       vers un autre opérateur (V2)
-- commission_externe  : commission additionnelle prélevée pour ce transfert (V2)
-- ---------------------------------------------------------------------
DROP TABLE IF EXISTS transactions;
CREATE TABLE transactions (
    id                      INTEGER PRIMARY KEY AUTOINCREMENT,
    compte_id               INTEGER NOT NULL,
    compte_destination_id   INTEGER,
    autre_operateur_id      INTEGER,
    type_operation_id       INTEGER NOT NULL,
    montant                 REAL NOT NULL,
    frais                   REAL NOT NULL DEFAULT 0,
    commission_externe      REAL NOT NULL DEFAULT 0,
    solde_apres             REAL NOT NULL,
    statut                  TEXT NOT NULL DEFAULT 'reussi',
    date_transaction        TEXT NOT NULL DEFAULT (datetime('now')),
    FOREIGN KEY (compte_id) REFERENCES comptes(id),
    FOREIGN KEY (compte_destination_id) REFERENCES comptes(id),
    FOREIGN KEY (autre_operateur_id) REFERENCES autres_operateurs(id),
    FOREIGN KEY (type_operation_id) REFERENCES types_operation(id)
);

-- ---------------------------------------------------------------------
-- Vue: vw_gains_operateur_par_type  (V2 - gains "internes" uniquement)
-- Total des frais perçus par type d'opération, hors transferts externes
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS vw_gains_operateur_par_type;
CREATE VIEW vw_gains_operateur_par_type AS
SELECT
    t.id            AS type_operation_id,
    t.code          AS code,
    t.libelle       AS libelle,
    COUNT(tr.id)    AS nb_operations,
    COALESCE(SUM(tr.montant), 0) AS total_montant,
    COALESCE(SUM(tr.frais), 0)   AS total_frais
FROM types_operation t
LEFT JOIN transactions tr
    ON tr.type_operation_id = t.id
   AND tr.statut = 'reussi'
   AND tr.autre_operateur_id IS NULL
GROUP BY t.id, t.code, t.libelle;

-- ---------------------------------------------------------------------
-- Vue: vw_gains_externe_par_operateur  (V2)
-- Frais de transfert + commission perçus sur les transferts sortants
-- vers chaque autre opérateur
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS vw_gains_externe_par_operateur;
CREATE VIEW vw_gains_externe_par_operateur AS
SELECT
    ao.id                           AS autre_operateur_id,
    ao.nom                          AS nom,
    ao.prefixe                      AS prefixe,
    COUNT(tr.id)                    AS nb_operations,
    COALESCE(SUM(tr.montant), 0)    AS total_montant,
    COALESCE(SUM(tr.frais), 0)      AS total_frais,
    COALESCE(SUM(tr.commission_externe), 0) AS total_commission
FROM autres_operateurs ao
LEFT JOIN transactions tr
    ON tr.autre_operateur_id = ao.id
   AND tr.statut = 'reussi'
GROUP BY ao.id, ao.nom, ao.prefixe;

-- ---------------------------------------------------------------------
-- Vue: vw_gains_total
-- Gain total de l'opérateur (frais internes + frais et commissions externes)
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS vw_gains_total;
CREATE VIEW vw_gains_total AS
SELECT
    COALESCE(SUM(frais), 0) + COALESCE(SUM(commission_externe), 0) AS gain_total,
    COUNT(*) AS nb_operations
FROM transactions
WHERE statut = 'reussi';

-- ---------------------------------------------------------------------
-- Vue: vw_montants_a_envoyer  (V2)
-- Situation des montants (principal) à reverser à chaque autre opérateur
-- suite aux transferts sortants de nos clients vers leurs numéros
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS vw_montants_a_envoyer;
CREATE VIEW vw_montants_a_envoyer AS
SELECT
    ao.id                        AS autre_operateur_id,
    ao.nom                       AS nom,
    ao.prefixe                   AS prefixe,
    COALESCE(SUM(tr.montant), 0) AS total_envoye,
    ao.montant_regle             AS montant_regle,
    COALESCE(SUM(tr.montant), 0) - ao.montant_regle AS montant_restant
FROM autres_operateurs ao
LEFT JOIN transactions tr
    ON tr.autre_operateur_id = ao.id
   AND tr.statut = 'reussi'
GROUP BY ao.id, ao.nom, ao.prefixe, ao.montant_regle;

-- ---------------------------------------------------------------------
-- Vue: vw_comptes_situation
-- Situation des comptes clients avec leur nombre d'opérations
-- ---------------------------------------------------------------------
DROP VIEW IF EXISTS vw_comptes_situation;
CREATE VIEW vw_comptes_situation AS
SELECT
    c.id,
    c.numero_telephone,
    c.solde,
    c.date_creation,
    (SELECT COUNT(*) FROM transactions tr WHERE tr.compte_id = c.id) AS nb_operations
FROM comptes c;

-- =====================================================================
-- DONNEES DE DEPART
-- =====================================================================

-- Préfixes valides de l'opérateur
INSERT INTO prefixes (prefixe, nom, actif) VALUES
    ('033', 'Orange', 1),
    ('034', 'YAS', 1),
    ('037', 'Opérateur principal', 1),
    ('038', 'YAS', 1);

-- Types d'opération
INSERT INTO types_operation (code, libelle, actif) VALUES
    ('depot', 'Dépôt', 1),
    ('retrait', 'Retrait', 1),
    ('transfert', 'Transfert', 1);

-- Barèmes de frais (exemple donné dans le sujet)
-- Dépôt : gratuit
INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais_type, valeur_frais)
VALUES
    ((SELECT id FROM types_operation WHERE code = 'depot'), 0, 100000000, 'fixe', 0);

-- Retrait : tranches avec frais fixes
INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais_type, valeur_frais)
VALUES
    ((SELECT id FROM types_operation WHERE code = 'retrait'), 0, 5000, 'fixe', 100),
    ((SELECT id FROM types_operation WHERE code = 'retrait'), 5001, 20000, 'fixe', 300),
    ((SELECT id FROM types_operation WHERE code = 'retrait'), 20001, 50000, 'fixe', 600),
    ((SELECT id FROM types_operation WHERE code = 'retrait'), 50001, 100000000, 'pourcentage', 1.5);

-- Transfert : tranches avec frais fixes / pourcentage
INSERT INTO baremes_frais (type_operation_id, montant_min, montant_max, frais_type, valeur_frais)
VALUES
    ((SELECT id FROM types_operation WHERE code = 'transfert'), 0, 5000, 'fixe', 50),
    ((SELECT id FROM types_operation WHERE code = 'transfert'), 5001, 20000, 'fixe', 200),
    ((SELECT id FROM types_operation WHERE code = 'transfert'), 20001, 50000, 'fixe', 400),
    ((SELECT id FROM types_operation WHERE code = 'transfert'), 50001, 100000000, 'pourcentage', 1.0);

-- Un compte de démonstration
INSERT INTO comptes (numero_telephone, solde) VALUES
    ('0331234567', 50000),
    ('0372345678', 20000);

-- Autres opérateurs (V2) : préfixes concurrents + commission additionnelle
INSERT INTO autres_operateurs (nom, prefixe, commission_pourcentage, actif) VALUES
    ('Opérateur A', '032', 2.0, 1),
    ('Opérateur B', '031', 2.5, 1);
<?php
/**
 * init-db.php
 *
 * Initialise (ou réinitialise) la base SQLite du projet à partir de base.sql.
 * Usage : php init-db.php
 */

$root   = dirname(__DIR__);
$sqlFile = $root . '/app/base.sql';
$dbDir   = $root . '/writable/database';
$dbFile  = $dbDir . '/mobile_money.db';

if (! is_dir($dbDir)) {
    mkdir($dbDir, 0775, true);
}

if (! file_exists($sqlFile)) {
    fwrite(STDERR, "Erreur : base.sql introuvable à la racine du projet.\n");
    exit(1);
}

if (file_exists($dbFile)) {
    echo "Une base existe déjà ($dbFile).\n";
    echo "Voulez-vous la réinitialiser ? Toutes les données seront perdues. [o/N] ";
    $reponse = strtolower(trim(fgets(STDIN)));
    if ($reponse !== 'o' && $reponse !== 'oui') {
        echo "Abandon.\n";
        exit(0);
    }
    unlink($dbFile);
}

$pdo = new PDO('sqlite:' . $dbFile);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$pdo->exec(file_get_contents($sqlFile));

echo "Base de données initialisée avec succès : $dbFile\n";
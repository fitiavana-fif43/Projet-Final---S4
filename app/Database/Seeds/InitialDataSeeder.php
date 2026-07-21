<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialDataSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('prefixes')->insertBatch([
            ['prefixe' => '033', 'nom' => 'Préfixe 033', 'actif' => 1],
            ['prefixe' => '037', 'nom' => 'Préfixe 037', 'actif' => 1],
        ]);

        $this->db->table('types_operation')->insertBatch([
            ['code' => 'depot', 'libelle' => 'Dépôt', 'actif' => 1],
            ['code' => 'retrait', 'libelle' => 'Retrait', 'actif' => 1],
            ['code' => 'transfert', 'libelle' => 'Transfert', 'actif' => 1],
        ]);

        $this->db->table('baremes_frais')->insertBatch([
            ['type_operation_id' => 1, 'montant_min' => 0, 'montant_max' => 100000000, 'frais_type' => 'fixe', 'valeur_frais' => 0],
            ['type_operation_id' => 2, 'montant_min' => 0, 'montant_max' => 5000, 'frais_type' => 'fixe', 'valeur_frais' => 100],
            ['type_operation_id' => 2, 'montant_min' => 5001, 'montant_max' => 20000, 'frais_type' => 'fixe', 'valeur_frais' => 300],
            ['type_operation_id' => 2, 'montant_min' => 20001, 'montant_max' => 50000, 'frais_type' => 'fixe', 'valeur_frais' => 600],
            ['type_operation_id' => 2, 'montant_min' => 50001, 'montant_max' => 100000000, 'frais_type' => 'pourcentage', 'valeur_frais' => 1.5],
            ['type_operation_id' => 3, 'montant_min' => 0, 'montant_max' => 5000, 'frais_type' => 'fixe', 'valeur_frais' => 50],
            ['type_operation_id' => 3, 'montant_min' => 5001, 'montant_max' => 20000, 'frais_type' => 'fixe', 'valeur_frais' => 200],
            ['type_operation_id' => 3, 'montant_min' => 20001, 'montant_max' => 50000, 'frais_type' => 'fixe', 'valeur_frais' => 400],
            ['type_operation_id' => 3, 'montant_min' => 50001, 'montant_max' => 100000000, 'frais_type' => 'pourcentage', 'valeur_frais' => 1.0],
        ]);

        $this->db->table('comptes')->insertBatch([
            ['numero_telephone' => '0331234567', 'solde' => 50000],
            ['numero_telephone' => '0372345678', 'solde' => 20000],
        ]);

        $this->db->table('autres_operateurs')->insertBatch([
            ['nom' => 'Opérateur A', 'prefixe' => '032', 'commission_pourcentage' => 2.0, 'actif' => 1],
            ['nom' => 'Opérateur B', 'prefixe' => '031', 'commission_pourcentage' => 2.5, 'actif' => 1],
        ]);
    }
}

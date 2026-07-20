<?php

namespace App\Models;

use CodeIgniter\Model;

class CompteModel extends Model
{
    protected $table         = 'comptes';
    protected $primaryKey    = 'id';
    protected $allowedFields = ['numero_telephone', 'solde'];
    protected $useTimestamps = false;
    protected $returnType    = 'array';

    public function findByNumero(string $numero): ?array
    {
        return $this->where('numero_telephone', $numero)->first();
    }

    /**
     * Récupère le compte s'il existe, sinon le crée automatiquement avec un solde à 0.
     */
    public function trouverOuCreer(string $numero): array
    {
        $compte = $this->findByNumero($numero);

        if ($compte !== null) {
            return $compte;
        }

        $id = $this->insert([
            'numero_telephone' => $numero,
            'solde'            => 0,
        ], true);

        return $this->find($id);
    }

    public function crediter(int $compteId, float $montant): void
    {
        $this->set('solde', 'solde + ' . $montant, false)->where('id', $compteId)->update();
    }

    public function debiter(int $compteId, float $montant): void
    {
        $this->set('solde', 'solde - ' . $montant, false)->where('id', $compteId)->update();
    }

    /** Situation des comptes clients (vue dédiée) */
    public function situationComptes(): array
    {
        return $this->db->table('vw_comptes_situation')->orderBy('date_creation', 'DESC')->get()->getResultArray();
    }
}
<?php

namespace App\Models;

use CodeIgniter\Model;

class PrefixeModel extends Model
{
    protected $table            = 'prefixes';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['prefixe', 'nom', 'actif'];
    protected $useTimestamps    = false;
    protected $returnType       = 'array';

    /**
     * Vérifie si un numéro de téléphone commence par un préfixe actif.
     */
    public function prefixeValide(string $numero): bool
    {
        $prefixe = substr($numero, 0, 3);

        return $this->where('prefixe', $prefixe)
                    ->where('actif', 1)
                    ->first() !== null;
    }

    public function getActifs(): array
    {
        return $this->where('actif', 1)->findAll();
    }
}
<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class FixExternalOperators extends Migration
{
    public function up()
    {
        $this->db->query("DELETE FROM autres_operateurs WHERE prefixe = '031'");
        $this->db->query("UPDATE autres_operateurs SET nom = 'Orange' WHERE prefixe = '032'");
        $this->db->query("UPDATE autres_operateurs SET nom = 'YAS' WHERE prefixe = '034'");
        $this->db->query("DELETE FROM autres_operateurs WHERE prefixe = '038'");

        if ($this->db->tableExists('autres_operateurs')) {
            $exists034 = $this->db->query("SELECT COUNT(*) AS count FROM autres_operateurs WHERE prefixe = '034'")->getRow()->count;
            if ((int) $exists034 === 0) {
                $this->db->query("INSERT INTO autres_operateurs (nom, prefixe, commission_pourcentage, actif) VALUES ('YAS', '034', 2.0, 1)");
            }
        }
    }

    public function down()
    {
        // Irreversible cleanup migration.
    }
}

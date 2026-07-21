<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddNomToPrefixes extends Migration
{
    public function up()
    {
        $this->db->query('PRAGMA foreign_keys = OFF;');
        $this->db->query('ALTER TABLE prefixes ADD COLUMN nom TEXT NOT NULL DEFAULT "";');
        $this->db->query('PRAGMA foreign_keys = ON;');
    }

    public function down()
    {
        // SQLite does not support dropping columns directly.
        // This migration is irreversible in this project.
    }
}

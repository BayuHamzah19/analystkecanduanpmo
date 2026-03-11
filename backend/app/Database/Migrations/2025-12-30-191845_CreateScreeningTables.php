<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateScreeningTables extends Migration
{
    public function up()
    {
        // Questions Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'question_text' => [
                'type'       => 'TEXT',
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('questions');

        // Options Table
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'question_id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
            ],
            'option_text' => [
                'type'       => 'VARCHAR',
                'constraint' => '255',
            ],
            'weight' => [
                'type'       => 'INT',
                'constraint' => 5,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('question_id', 'questions', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('options');

        // Results Table (Diagnosis Categories)
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 5,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => '100',
            ],
            'min_score' => [
                'type'       => 'INT',
                'constraint' => 5,
            ],
            'max_score' => [
                'type'       => 'INT',
                'constraint' => 5,
            ],
            'description' => [
                'type'       => 'TEXT',
            ],
            'recommendation' => [
                'type'       => 'TEXT',
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('results');

        // Screenings logs
        $this->forge->addField([
            'id' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'total_score' => [
                'type'       => 'INT',
                'constraint' => 11,
            ],
            'category' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('screenings');
    }

    public function down()
    {
        $this->forge->dropTable('screenings');
        $this->forge->dropTable('results');
        $this->forge->dropTable('options');
        $this->forge->dropTable('questions');
    }
}

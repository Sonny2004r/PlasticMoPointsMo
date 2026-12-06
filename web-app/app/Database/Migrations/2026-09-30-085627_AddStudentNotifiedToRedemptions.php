<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStudentNotifiedToRedemptions extends Migration
{
    public function up()
    {
        $fields = [
            'student_notified' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'remarks',
            ],
        ];
        $this->forge->addColumn('redemptions', $fields);
    }

    public function down()
    {
        $this->forge->dropColumn('redemptions', 'student_notified');
    }
}

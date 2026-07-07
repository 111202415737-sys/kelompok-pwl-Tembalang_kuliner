<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddAdminReplyToReviews extends Migration
{
    public function up()
    {
        $this->forge->addColumn('reviews', [
            'admin_reply' => [
                'type'       => 'TEXT',
                'null'       => true,
                'after'      => 'is_approved',
            ],
            'admin_reply_at' => [
                'type'       => 'DATETIME',
                'null'       => true,
                'after'      => 'admin_reply',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('reviews', ['admin_reply', 'admin_reply_at']);
    }
}

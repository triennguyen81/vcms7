<?php

use Phinx\Seed\AbstractSeed;

class GroupSeeder extends AbstractSeed
{
    /**
     * Run Method.
     *
     * Write your database seeder using this method.
     *
     * More information on writing seeders is available here:
     * http://docs.phinx.org/en/latest/seeding.html
     */
    public function run()
    {
        $data = array(
            array(
                'groups_title' => 'Admin',
                'groups_title' => 'User',
            ),
        );

        $table = $this->table('vcms_groups');
        $table->insert($data)->save();
    }
}

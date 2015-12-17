<?php

use Phinx\Seed\AbstractSeed;

class AdminSeeder extends AbstractSeed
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
                'admin_email' => 'admin@vietsol.net',
            ),
        );

        $table = $this->table('vcms_admin');
        $table->insert($data)->save();
    }
}

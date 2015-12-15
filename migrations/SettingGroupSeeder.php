<?php

use Phinx\Seed\AbstractSeed;

class SettingGroupSeeder extends AbstractSeed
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
                'setting_groups_key'  => 'SITE',
                'setting_groups_name' => 'Site settings',
            ),
        );

        $table = $this->table('vcms_setting_groups');
        $table->insert($data)->save();
    }
}

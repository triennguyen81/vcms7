<?php

use Phinx\Seed\AbstractSeed;

class LangItemSeeder extends AbstractSeed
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
                'lang_items_languages_id' => 1,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'app',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'name',
                'lang_items_value'        => 'VCMS',
            ),
            array(
                'lang_items_languages_id' => 2,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'app',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'name',
                'lang_items_value'        => 'VCMS',
            ),
            array(
                'lang_items_languages_id' => 1,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'app',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'admin_panel',
                'lang_items_value'        => 'Trang Quản trị',
            ),
            array(
                'lang_items_languages_id' => 2,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'app',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'admin_panel',
                'lang_items_value'        => 'Admin Panel',
            ),
            array(
                'lang_items_languages_id' => 1,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'site',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'home',
                'lang_items_value'        => 'Trang chủ',
            ),
            array(
                'lang_items_languages_id' => 2,
                'lang_items_module_class' => '',
                'lang_items_group'        => 'site',
                'lang_items_type'         => 1,
                'lang_items_key'          => 'home',
                'lang_items_value'        => 'Home',
            ),
        );

        $table = $this->table('vcms_lang_items');
        $table->insert($data)->save();
    }
}

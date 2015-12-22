<?php

use Phinx\Seed\AbstractSeed;

class SettingSeeder extends AbstractSeed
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
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'BASE_URL',
                'settings_value'             => 'http://localhost/vietsol/vcms/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'BASE_ADMIN',
                'settings_value'             => 'vsadmin.php',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'CMS',
                'settings_value'             => 'VSCMS 6.1',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'MAX_UPLOAD_IMG',
                'settings_value'             => '8',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'MAX_IMG_SIZE',
                'settings_value'             => '2000',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'LANG_ADMIN',
                'settings_value'             => 'vi',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'LANG_PUBLIC',
                'settings_value'             => 'vi',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'GOOGLE_ANALYTICS',
                'settings_value'             => '',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'GOOGLE_SITE_VERIFICATION',
                'settings_value'             => '',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'FB_URL',
                'settings_value'             => 'https://www.facebook.com/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'TWITTER_URL',
                'settings_value'             => 'https://twitter.com/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'GPLUS_URL',
                'settings_value'             => 'https://plus.google.com/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'YOUTUBE_URL',
                'settings_value'             => 'https://www.youtube.com/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'IN_URL',
                'settings_value'             => 'http://www.linkedin.com/',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'H1',
                'settings_value'             => 'Chào mừng quý khách đã ghé thăm website của chúng tôi !',
            ),
            array(
                'settings_setting_groups_id' => 1,
                'settings_module_class'      => '',
                'settings_type'              => 1,
                'settings_key'               => 'OFFLINE_CONTENT',
                'settings_value'             => '',
            ),
        );

        $table = $this->table('vcms_settings');
        $table->insert($data)->save();
    }
}

<?php

use Phinx\Seed\AbstractSeed;

class LanguageSeeder extends AbstractSeed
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
                'languages_code'   => 'vi',
                'languages_name'   => 'Vietnamese',
                'languages_native' => 'Tiếng Việt',
            ),
            array(
                'languages_code'   => 'en',
                'languages_name'   => 'English',
                'languages_native' => 'English',
            ),
            array(
                'languages_code'   => 'ja',
                'languages_name'   => 'Japanese',
                'languages_native' => '日本語',
            ),
            array(
                'languages_code'   => 'ko',
                'languages_name'   => 'Korean',
                'languages_native' => '한국어',
            ),
            array(
                'languages_code'   => 'zh',
                'languages_name'   => 'Chinese',
                'languages_native' => '简体中文',
            ),
        );

        $table = $this->table('vcms_languages');
        $table->insert($data)->save();
    }
}

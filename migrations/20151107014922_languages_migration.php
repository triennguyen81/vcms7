<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class LanguagesMigration extends AbstractMigration
{
    /**
     * Change Method.
     *
     * Write your reversible migrations using this method.
     *
     * More information on writing migrations is available here:
     * http://docs.phinx.org/en/latest/migrations.html#the-abstractmigration-class
     *
     * The following commands can be used in this method and Phinx will
     * automatically reverse them when rolling back:
     *
     *    createTable
     *    renameTable
     *    addColumn
     *    renameColumn
     *    addIndex
     *    addForeignKey
     *
     * Remember to call "create()" or "update()" and NOT "save()" when working
     * with the Table class.
     */
    public function change()
    {
        $tables = $this->table('vcms_languages', array('id' => false, 'primary_key' => 'languages_id'));
        $tables->addColumn('languages_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_TINY, 'signed' => false))
            ->addColumn('languages_code', 'string', array('limit' => 8, 'null' => false, 'comment' => 'Mã languages'))
            ->addColumn('languages_name', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tên languages'))
            ->addColumn('languages_native', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tên gốc languages (Bật | Tắt)'))
            ->addColumn('languages_status', 'boolean', array('default' => 1))
            ->addColumn('languages_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('languages_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('languages_code'), array('unique' => true))
            ->save();
        $this->execute('INSERT INTO vcms_languages (languages_code, languages_name, languages_native) VALUES ("vi", "Vietnamese", "Tiếng Việt")');
        $this->execute('INSERT INTO vcms_languages (languages_code, languages_name, languages_native) VALUES ("en", "English", "English")');
        $this->execute('INSERT INTO vcms_languages (languages_code, languages_name, languages_native) VALUES ("ja", "Japanese", "日本語")');
        $this->execute('INSERT INTO vcms_languages (languages_code, languages_name, languages_native) VALUES ("ko", "Korean", "한국어")');
        $this->execute('INSERT INTO vcms_languages (languages_code, languages_name, languages_native) VALUES ("zh", "Chinese", "简体中文")');
    }
}

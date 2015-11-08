<?php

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
        $tables = $this->table('languages', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => 10, 'signed' => false))
            ->addColumn('code', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Mã languages'))
            ->addColumn('name', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên languages'))
            ->addColumn('native', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên gốc languages (Ẩn | Hiện)'))
            ->addColumn('status', 'boolean', array('default' => 1))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('code'), array('unique' => true))
            ->save();
        $this->execute('INSERT INTO languages (code, name, native) VALUES ("vi", "Vietnamese", "Tiếng Việt")');
        $this->execute('INSERT INTO languages (code, name, native) VALUES ("en", "English", "English")');
        $this->execute('INSERT INTO languages (code, name, native) VALUES ("ja", "Japanese", "日本語")');
        $this->execute('INSERT INTO languages (code, name, native) VALUES ("ko", "Korean", "한국어")');
        $this->execute('INSERT INTO languages (code, name, native) VALUES ("zh", "Chinese", "简体中文")');
    }
}

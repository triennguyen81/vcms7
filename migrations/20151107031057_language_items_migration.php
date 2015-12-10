<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class LanguageItemsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_lang_items', array('id' => false, 'primary_key' => 'lang_items_id'));
        $tables->addColumn('lang_items_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('lang_items_languages_id', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'signed' => false, 'comment' => 'Id language'))
            ->addColumn('lang_items_module_class', 'string', array('limit' => 32, 'comment' => 'Tên module'))
            ->addColumn('lang_items_group', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Nhóm lang_items'))
            ->addColumn('lang_items_type', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'default' => 1, 'comment' => 'Loại lang_items (0: admin | 1:both | 2: public)'))
            ->addColumn('lang_items_key', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên lang_items'))
            ->addColumn('lang_items_value', 'text', array('null' => true, 'comment' => 'Giá trị lang_items'))
            ->addColumn('lang_items_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('lang_items_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('lang_items_languages_id', 'lang_items_module_class', 'lang_items_group', 'lang_items_type', 'lang_items_key'), array('unique' => true))
            ->addForeignKey('lang_items_languages_id', 'vcms_languages', 'languages_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (1, "", "app",1,"name","VCMS")');
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (2, "", "app",1,"name","VCMS")');
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (1, "", "app",1,"admin_panel","Trang Quản trị")');
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (2, "", "app",1,"admin_panel","Admin Panel")');
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (1, "", "site",1,"home","Trang chủ")');
        $this->execute('INSERT INTO vcms_lang_items (lang_items_languages_id, lang_items_module_class, lang_items_group, lang_items_type, lang_items_key, lang_items_value) VALUES (2, "", "site",1,"home","Home")');

    }
}

<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class CategoriesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_categories', array('id' => false, 'primary_key' => 'categories_id'));
        $tables->addColumn('categories_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('categories_parent_id', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('categories_left', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('categories_right', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('categories_modules_class', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Tên Class modules'))
            ->addColumn('categories_title', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Tên categories'))
            ->addColumn('categories_slug', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Slug categories'))
            ->addColumn('categories_intro', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Intro categories'))
            ->addColumn('categories_title_tag', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Tag tiêu đề categories'))
            ->addColumn('categories_keyword', 'string', array('null' => 255, 'comment' => 'Từ khóa categories'))
            ->addColumn('categories_description', 'string', array('null' => 1024, 'comment' => 'Mô tả categories'))
            ->addColumn('categories_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng categories (Bật | Tắt)'))
            ->addColumn('categories_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('categories_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('categories_parent_id', 'categories_left', 'categories_right', 'categories_modules_class'))
            ->addIndex(array('categories_slug'), array('unique' => true))
            ->save();
    }
}

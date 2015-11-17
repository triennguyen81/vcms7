<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class CategoryDataMigration extends AbstractMigration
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
        $tables = $this->table('vcms_category_data', array('id' => false, 'primary_key' => 'category_data_id'));
        $tables->addColumn('category_data_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('category_data_categories_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id category'))
            ->addColumn('category_data_content', 'text', array('null' => true, 'comment' => 'Nội dung category_data'))
            ->addColumn('category_data_image', 'text', array('null' => true, 'comment' => 'Hình ảnh category_data'))
            ->addColumn('category_data_image_title', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Tiêu đề hình ảnh'))
            ->addColumn('category_data_image_description', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Mô tả hình ảnh'))
            ->addColumn('category_data_image_alt', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Alt Hình ảnh'))
            ->addColumn('category_data_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('category_data_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('category_data_categories_id'))
            ->addForeignKey('category_data_categories_id', 'vcms_categories', 'categories_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}

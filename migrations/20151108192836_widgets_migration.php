<?php

use Phinx\Migration\AbstractMigration;

class WidgetsMigration extends AbstractMigration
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
        $tables = $this->table('widgets', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('title', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên widgets'))
            ->addColumn('type', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Loại widgets'))
            ->addColumn('module', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Module widgets'))
            ->addColumn('order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự widgets'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng widgets (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('title'), array('unique' => true))
            ->save();
    }
}

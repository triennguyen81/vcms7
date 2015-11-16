<?php

use Phinx\Db\Adapter\MysqlAdapter;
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
        $tables = $this->table('vcms_widgets', array('id' => false, 'primary_key' => 'widgets_id'));
        $tables->addColumn('widgets_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('widgets_title', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tên widgets'))
            ->addColumn('widgets_key', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Khóa widgets'))
            ->addColumn('widgets_description', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả widgets'))
            ->addColumn('widgets_order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự widgets'))
            ->addColumn('widgets_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng widgets (Bật | Tắt)'))
            ->addColumn('widgets_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('widgets_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('widgets_title'), array('unique' => true))
            ->save();
    }
}

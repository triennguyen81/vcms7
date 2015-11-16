<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class RecycleBinMigration extends AbstractMigration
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
        $tables = $this->table('vcms_recycle_bin', array('id' => false, 'primary_key' => 'recycle_bin_id'));
        $tables->addColumn('recycle_bin_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('recycle_bin_module_class', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Class module'))
            ->addColumn('recycle_bin_item_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'null' => false, 'comment' => 'Item Id'))
            ->addColumn('recycle_bin_title', 'string', array('limit' => 64, 'null' => false, 'comment' => 'Tiêu đề'))
            ->addColumn('recycle_bin_query', 'text', array('null' => false, 'comment' => 'Query sql'))
            ->addColumn('recycle_bin_deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('recycle_bin_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('recycle_bin_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('recycle_bin_title'), array('unique' => true))
            ->save();
    }
}

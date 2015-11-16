<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class PermissionsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_permissions', array('id' => false, 'primary_key' => 'permissions_id'));
        $tables->addColumn('permissions_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('permissions_title', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Tên permissions'))
            ->addColumn('permissions_description', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả permissions'))
            ->addColumn('permissions_path', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả permissions'))
            ->addColumn('permissions_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng permissions (Bật | Tắt)'))
            ->addColumn('permissions_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('permissions_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('permissions_title'), array('unique' => true))
            ->save();
    }
}

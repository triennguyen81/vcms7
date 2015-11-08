<?php

use Phinx\Migration\AbstractMigration;

class SettingsMigration extends AbstractMigration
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
        $tables = $this->table('settings', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => 10, 'signed' => false))
            ->addColumn('key', 'string', array('limit' => 255, 'comment' => 'Tên settings'))
            ->addColumn('value', 'string', array('limit' => 1024, 'comment' => 'Giá trị settings'))
            ->addColumn('description', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả settings'))
            ->addColumn('type', 'string', array('limit' => 255, 'comment' => 'Loại settings (admin | public)'))
            ->addColumn('module', 'string', array('limit' => 255, 'comment' => 'Tên module'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng settings (Ẩn | Hiện)'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('key', 'type', 'module'), array('unique' => true))
            ->save();
    }
}

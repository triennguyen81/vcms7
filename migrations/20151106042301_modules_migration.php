<?php

use Phinx\Migration\AbstractMigration;

class ModulesMigration extends AbstractMigration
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
        $tables = $this->table('modules', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => 10, 'signed' => false))
            ->addColumn('title', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên modules'))
            ->addColumn('class', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Class modules'))
            ->addColumn('description', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Mô tả modules'))
            ->addColumn('is_admin', 'boolean', array('default' => 0, 'comment' => 'Xét modules Admin'))
            ->addColumn('is_public', 'boolean', array('default' => 0, 'comment' => 'Xét modules Public'))
            ->addColumn('parent', 'boolean', array('null' => true, 'comment' => 'Modules cha'))
            ->addColumn('is_parent', 'boolean', array('default' => 0, 'comment' => 'Xét modules cha'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Trạng thái languages (Ẩn | Hiện)'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('title'), array('unique' => true))
            ->addIndex(array('class'), array('unique' => true))
            ->save();
    }
}

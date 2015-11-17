<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class GroupsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_groups', array('id' => false, 'primary_key' => 'groups_id'));
        $tables->addColumn('groups_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('groups_title', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Tên groups'))
            ->addColumn('groups_description', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả groups'))
            ->addColumn('groups_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng groups (Bật | Tắt)'))
            ->addColumn('groups_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('groups_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('groups_title'), array('unique' => true))
            ->save();
        $this->execute('INSERT INTO vcms_groups (groups_title) VALUES ("admin")');
        $this->execute('INSERT INTO vcms_groups (groups_title) VALUES ("user")');
    }
}

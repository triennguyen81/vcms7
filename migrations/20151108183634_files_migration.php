<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class FilesMigration extends AbstractMigration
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
        $tables = $this->table('vscms_files', array('id' => false, 'primary_key' => 'files_id'));
        $tables->addColumn('files_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('files_file_types_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id file type'))
            ->addColumn('files_file_name', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Tên files'))
            ->addColumn('files_title', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Tên articles'))
            ->addColumn('files_description', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả articles'))
            ->addColumn('files_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('files_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('files_file_types_id'))
            ->addForeignKey('files_file_types_id', 'vcms_file_types', 'file_types_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}

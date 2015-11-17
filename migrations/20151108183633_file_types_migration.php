<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class FileTypesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_file_types', array('id' => false, 'primary_key' => 'file_types_id'));
        $tables->addColumn('file_types_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('file_types_name', 'string', array('limit' => 32, 'null' => false, 'comment' => 'Tên file_types'))
            ->addColumn('file_types_description', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả file_types'))
            ->addColumn('file_types_extension', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Mở rộng file_types'))
            ->addColumn('file_types_mimetype', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Mimetype file_types'))
            ->addColumn('file_types_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('file_types_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('file_types_name'))
            ->save();
    }
}

<?php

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
        $tables = $this->table('files', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('of_id', 'integer', array('limit' => 10, 'signed' => false, 'comment' => 'Id object'))
            ->addColumn('of_type', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên class'))
            ->addColumn('category', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Loại files'))
            ->addColumn('name', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tên files'))
            ->addColumn('file', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Tập tin files'))
            ->addColumn('path', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Thư mục files'))
            ->addColumn('size', 'integer', array('limit' => 10, 'signed' => false, 'comment' => 'Kích thước'))
            ->addColumn('extension', 'string', array('limit' => 10, 'null' => false, 'comment' => 'Đuôi files'))
            ->addColumn('mimetype', 'string', array('limit' => 50, 'null' => false, 'comment' => 'Mimetype files'))
            ->addColumn('alt', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Alt files'))
            ->addColumn('lang', 'string', array('limit' => 2, 'null' => false, 'comment' => 'Mã language'))
            ->addColumn('order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự files'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng files (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('of_id', 'of_type'))
            ->save();
    }
}

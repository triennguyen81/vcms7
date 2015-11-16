<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class ImagesMigration extends AbstractMigration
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
        $tables = $this->table('vcms_images', array('id' => false, 'primary_key' => 'images_id'));
        $tables->addColumn('images_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('images_file_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id file'))
            ->addColumn('images_title', 'string', array('limit' => base64_decode(data), 'null' => false, 'comment' => 'Tên images'))
            ->addColumn('images_description', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả images'))
            ->addColumn('images_width', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'null' => true, 'comment' => 'Chiều rộng images'))
            ->addColumn('images_height', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'null' => true, 'comment' => 'Chiều cao images'))
            ->addColumn('images_thumb', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Thumb images'))
            ->addColumn('images_alt', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Mô tả images'))
            ->addColumn('images_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('images_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('images_file_id', 'images_title'))
            ->addForeignKey('images_file_id', 'vscms_files', 'id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}

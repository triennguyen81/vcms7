<?php

use Phinx\Migration\AbstractMigration;

class SeoMigration extends AbstractMigration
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
        $tables = $this->table('seo', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => 10, 'signed' => false))
            ->addColumn('alias_url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'URL ảo'))
            ->addColumn('real_url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'URL thật'))
            ->addColumn('title', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Tiêu đề seo'))
            ->addColumn('title_tag', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Tag tiêu đề seo'))
            ->addColumn('keyword', 'text', array('null' => true, 'comment' => 'Từ khóa seo'))
            ->addColumn('description', 'text', array('null' => true, 'comment' => 'Mô tả seo'))
            ->addColumn('lang', 'string', array('limit' => 2, 'null' => false, 'comment' => 'Mã language'))
            ->addColumn('order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự seo'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng seo (Ẩn | Hiện)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('alias_url', 'real_url'))
            ->save();
    }
}

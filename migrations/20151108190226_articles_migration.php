<?php

use Phinx\Migration\AbstractMigration;

class ArticlesMigration extends AbstractMigration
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
        $tables = $this->table('articles', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('title', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Tên articles'))
            ->addColumn('slug', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Slug articles'))
            ->addColumn('heading', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Heading articles'))
            ->addColumn('intro', 'text', array('null' => true, 'comment' => 'Intro articles'))
            ->addColumn('content', 'text', array('null' => true, 'comment' => 'Nội dung articles'))
            ->addColumn('title_tag', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Tag tiêu đề articles'))
            ->addColumn('keyword', 'text', array('null' => true, 'comment' => 'Từ khóa articles'))
            ->addColumn('description', 'text', array('null' => true, 'comment' => 'Mô tả articles'))
            ->addColumn('image', 'text', array('null' => true, 'comment' => 'Hình ảnh articles'))
            ->addColumn('image_title', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Tiêu đề hình ảnh'))
            ->addColumn('image_description', 'text', array('null' => true, 'comment' => 'Mô tả hình ảnh'))
            ->addColumn('image_alt', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Alt Hình ảnh'))
            ->addColumn('lang', 'string', array('limit' => 2, 'null' => false, 'comment' => 'Mã language'))
            ->addColumn('order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự articles'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng articles (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('slug'), array('unique' => true))
            ->save();
    }
}

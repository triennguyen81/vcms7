<?php

use Phinx\Db\Adapter\MysqlAdapter;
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
        $tables = $this->table('vcms_articles', array('id' => false, 'primary_key' => 'articles_id'));
        $tables->addColumn('articles_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('articles_categories_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id category'))
            ->addColumn('articles_image_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Id image'))
            ->addColumn('articles_title', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Tên articles'))
            ->addColumn('articles_slug', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Slug articles'))
            ->addColumn('articles_intro', 'string', array('null' => 1024, 'comment' => 'Intro articles'))
            ->addColumn('articles_content', 'text', array('null' => true, 'comment' => 'Nội dung articles'))
            ->addColumn('articles_title_tag', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Tag tiêu đề articles'))
            ->addColumn('articles_keyword', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Từ khóa articles'))
            ->addColumn('articles_description', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Mô tả articles'))
            ->addColumn('articles_image', 'text', array('null' => true, 'comment' => 'Hình ảnh articles'))
            ->addColumn('articles_image_title', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Tiêu đề hình ảnh'))
            ->addColumn('articles_image_description', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Mô tả hình ảnh'))
            ->addColumn('articles_image_alt', 'string', array('limit' => 128, 'null' => true, 'comment' => 'Alt Hình ảnh'))
            ->addColumn('articles_lang', 'string', array('limit' => 2, 'null' => false, 'comment' => 'Mã language'))
            ->addColumn('articles_order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự articles'))
            ->addColumn('articles_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng articles (Bật | Tắt)'))
            ->addColumn('articles_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('articles_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('articles_categories_id'))
            ->addForeignKey('articles_categories_id', 'vcms_categories', 'categories_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}

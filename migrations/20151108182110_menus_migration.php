<?php

use Phinx\Migration\AbstractMigration;

class MenusMigration extends AbstractMigration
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
        $tables = $this->table('menus', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('parent_id', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('left', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('right', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('depth', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('user_id', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('key', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Khóa menus'))
            ->addColumn('special', 'boolean', array('default' => 0, 'comment' => 'Loại menus đặc biệt'))
            ->addColumn('url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Link menus'))
            ->addColumn('open', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Cách mở (New | Same)'))
            ->addColumn('has_sub', 'boolean', array('default' => 0, 'comment' => 'Có menu con'))
            ->addColumn('title', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Tên menus'))
            ->addColumn('heading', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Heading menus'))
            ->addColumn('intro', 'text', array('null' => true, 'comment' => 'Intro menus'))
            ->addColumn('title_tag', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Tag tiêu đề menus'))
            ->addColumn('keyword', 'text', array('null' => true, 'comment' => 'Từ khóa menus'))
            ->addColumn('description', 'text', array('null' => true, 'comment' => 'Mô tả menus'))
            ->addColumn('icon', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'Icon menus'))
            ->addColumn('image', 'text', array('null' => true, 'comment' => 'Hình ảnh menus'))
            ->addColumn('image_title', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Tiêu đề hình ảnh'))
            ->addColumn('image_description', 'text', array('null' => true, 'comment' => 'Mô tả hình ảnh'))
            ->addColumn('image_alt', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Alt Hình ảnh'))
            ->addColumn('lang', 'string', array('limit' => 2, 'null' => false, 'comment' => 'Mã language'))
            ->addColumn('order', 'integer', array('limit' => 10, 'comment' => 'Thứ tự menus'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng menus (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('parent_id', 'left', 'right', 'depth', 'user_id', 'key'))
            ->save();
    }
}

<?php

use Phinx\Migration\AbstractMigration;

class UsersMigration extends AbstractMigration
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
        $tables = $this->table('users', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('email', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Email users'))
            ->addColumn('password', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Mật khẩu users'))
            ->addColumn('first_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Tên users'))
            ->addColumn('last_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Họ users'))
            ->addColumn('last_login', 'datetime', array('null' => true, 'comment' => 'Lần đăng nhập cuối'))
            ->addColumn('address', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Địa chỉ'))
            ->addColumn('street', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Đường'))
            ->addColumn('city', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Thành phố'))
            ->addColumn('district', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Quận'))
            ->addColumn('state', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Bang'))
            ->addColumn('country', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Quốc gia'))
            ->addColumn('phone', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Điện thoại'))
            ->addColumn('mobile', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Di động'))
            ->addColumn('website', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Website'))
            ->addColumn('facebook', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Facebook'))
            ->addColumn('twitter', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Twitter'))
            ->addColumn('google_plus', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Google Plus'))
            ->addColumn('linkedin', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Linkedin'))
            ->addColumn('pinterest', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Pinterest'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng users (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('email'), array('unique' => true))
            ->save();
    }
}

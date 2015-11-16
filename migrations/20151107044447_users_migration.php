<?php

use Phinx\Db\Adapter\MysqlAdapter;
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
        $tables = $this->table('vcms_users', array('id' => false, 'primary_key' => 'users_id'));
        $tables->addColumn('users_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('users_email', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Email users'))
            ->addColumn('users_password', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Mật khẩu users'))
            ->addColumn('users_first_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Tên users'))
            ->addColumn('users_last_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Họ users'))
            ->addColumn('users_last_login', 'datetime', array('null' => true, 'comment' => 'Lần đăng nhập cuối'))
            ->addColumn('users_address', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Địa chỉ'))
            ->addColumn('users_street', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Đường'))
            ->addColumn('users_city', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Thành phố'))
            ->addColumn('users_district', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Quận'))
            ->addColumn('users_state', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Bang'))
            ->addColumn('users_country', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Quốc gia'))
            ->addColumn('users_phone', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Điện thoại'))
            ->addColumn('users_mobile', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Di động'))
            ->addColumn('users_website', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Website'))
            ->addColumn('users_facebook', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Facebook'))
            ->addColumn('users_twitter', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Twitter'))
            ->addColumn('users_google_plus', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Google Plus'))
            ->addColumn('users_linkedin', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Linkedin'))
            ->addColumn('users_pinterest', 'string', array('limit' => 1024, 'null' => true, 'comment' => 'Pinterest'))
            ->addColumn('users_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng users (Bật | Tắt)'))
            ->addColumn('users_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('users_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('users_email'), array('unique' => true))
            ->save();
    }
}

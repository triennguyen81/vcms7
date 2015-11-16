<?php

use Phinx\Migration\AbstractMigration;

class AdminMigration extends AbstractMigration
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
        $tables = $this->table('admin', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('email', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Email admin'))
            ->addColumn('password', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Mật khẩu admin'))
            ->addColumn('first_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Tên admin'))
            ->addColumn('last_name', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Họ admin'))
            ->addColumn('last_login', 'datetime', array('null' => true, 'comment' => 'Lần đăng nhập cuối'))
            ->addColumn('status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng admin (Bật | Tắt)'))
            ->addColumn('deleted_at', 'timestamp', array('null' => true, 'comment' => 'Thời gian xóa'))
            ->addColumn('created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('email'), array('unique' => true))
            ->save();
        $this->execute('INSERT INTO admin (email) VALUES ("admin@vietsol.net")');
    }
}

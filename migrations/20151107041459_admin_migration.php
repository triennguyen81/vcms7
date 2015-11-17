<?php
use Phinx\Db\Adapter\MysqlAdapter;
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
        $tables = $this->table('vcms_admin', array('id' => false, 'primary_key' => 'admin_id'));
        $tables->addColumn('admin_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('admin_email', 'string', array('limit' => 128, 'null' => false, 'comment' => 'Email admin'))
            ->addColumn('admin_password', 'string', array('limit' => 255, 'null' => false, 'comment' => 'Mật khẩu admin'))
            ->addColumn('admin_first_name', 'string', array('limit' => 32, 'null' => true, 'comment' => 'Tên admin'))
            ->addColumn('admin_last_name', 'string', array('limit' => 32, 'null' => true, 'comment' => 'Họ admin'))
            ->addColumn('admin_last_login', 'datetime', array('null' => true, 'comment' => 'Lần đăng nhập cuối'))
            ->addColumn('admin_wrong_times', 'integer', array('limit' => MysqlAdapter::INT_TINY, 'signed' => false))
            ->addColumn('admin_blocked_time', 'timestamp', array('null' => true, 'comment' => 'Thời gian khóa'))
            ->addColumn('admin_status', 'boolean', array('default' => 1, 'comment' => 'Tình trạng admin (Bật | Tắt)'))
            ->addColumn('admin_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('admin_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('admin_email'), array('unique' => true))
            ->save();
        $this->execute('INSERT INTO vcms_admin (admin_email) VALUES ("admin@vietsol.net")');
    }
}

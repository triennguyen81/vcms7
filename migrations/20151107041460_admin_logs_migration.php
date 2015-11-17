<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class AdminLogsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_admin_logs', array('id' => false, 'primary_key' => 'admin_logs_id'));
        $tables->addColumn('admin_logs_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('admin_logs_admin_id', 'integer', array('limit' => MysqlAdapter::INT_REGULAR, 'signed' => false, 'comment' => 'Admin Id'))
            ->addColumn('admin_logs_method', 'string', array('limit' => 10, 'null' => true, 'comment' => 'Phương thức request'))
            ->addColumn('admin_logs_url', 'string', array('limit' => 1000, 'null' => true, 'comment' => 'URL'))
            ->addColumn('admin_logs_request_body', 'text', array('null' => true, 'comment' => 'Cấu trúc Request'))
            ->addColumn('admin_logs_request_data', 'text', array('null' => true, 'comment' => 'Dữ liệu Request'))
            ->addColumn('admin_logs_referer', 'text', array('null' => true, 'comment' => 'Referer'))
            ->addColumn('admin_logs_agent', 'string', array('limit' => 1000, 'null' => true, 'comment' => 'Agent'))
            ->addColumn('admin_logs_cookie', 'string', array('limit' => 1000, 'null' => true, 'comment' => 'Cookie'))
            ->addColumn('admin_logs_ip_address', 'string', array('limit' => 64, 'null' => true, 'comment' => 'Địa chỉ IP'))
            ->addColumn('admin_logs_response_time', 'integer', array('signed' => false, 'null' => true, 'comment' => 'Thời gian đáp ứng'))
            ->addColumn('admin_logs_memory_usage', 'biginteger', array('signed' => false, 'null' => true, 'comment' => 'Bộ nhớ sử dụng'))
            ->addColumn('admin_logs_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('admin_logs_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('admin_logs_url'))
            ->addForeignKey('admin_logs_admin_id', 'vcms_admin', 'admin_id', array('delete' => 'CASCADE', 'update' => 'CASCADE'))
            ->save();
    }
}

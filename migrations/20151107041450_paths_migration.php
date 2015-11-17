<?php

use Phinx\Db\Adapter\MysqlAdapter;
use Phinx\Migration\AbstractMigration;

class PathsMigration extends AbstractMigration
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
        $tables = $this->table('vcms_paths', array('id' => false, 'primary_key' => 'paths_id'));
        $tables->addColumn('paths_id', 'integer', array('identity' => true, 'limit' => MysqlAdapter::INT_REGULAR, 'signed' => false))
            ->addColumn('paths_languages_id', 'string', array('limit' => MysqlAdapter::INT_TINY, 'signed' => false, 'comment' => 'Id language'))
            ->addColumn('paths_alias_url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'URL ảo'))
            ->addColumn('paths_real_url', 'string', array('limit' => 1024, 'null' => false, 'comment' => 'URL thật'))
            ->addColumn('paths_created_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian tạo'))
            ->addColumn('paths_updated_at', 'timestamp', array('default' => 'CURRENT_TIMESTAMP', 'update' => 'CURRENT_TIMESTAMP', 'comment' => 'Thời gian cập nhật'))
            ->addIndex(array('paths_languages_id', 'paths_alias_url', 'paths_real_url'))
            ->save();
    }
}

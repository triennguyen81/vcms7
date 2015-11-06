<?php

use Phinx\Migration\AbstractMigration;

class ModulesMigration extends AbstractMigration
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
        $tables = $this->table('modules', array('id' => false, 'primary_key' => 'id'));
        $tables->addColumn('id', 'integer', array('limit' => 10, 'signed' => false))
            ->addColumn('title', 'string', array('limit' => 255, 'comment' => 'Tên modules'))
            ->addColumn('description', 'string', array('limit' => 255, 'null' => true, 'comment' => 'Mô tả modules'))
            ->addColumn('status', 'boolean', array('default' => 1))
            ->addColumn('created_at', 'timestamp')
            ->addColumn('updated_at', 'timestamp', array('null' => true))
            ->addIndex(array('title'), array('unique' => true))
            ->save();
    }
}

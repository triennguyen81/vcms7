<?php
/**
 * Class VSNoteInstall
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSNoteInstall extends VSInstaller implements VSInstallerInterface
{
    private static $__instance = null;

    /**
     * GetInstance
     * @return $__instance
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }
        return self::$__instance;
    }

    public function __construct()
    {
        // These must be declared, the latest info of module
        $this->_setTitle("Ghi chú");
        $this->_setDescription("Quản lý ghi chú cá nhân.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Admin');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Ghi chú', 'note')->setIcon('database');
        // Adding settings
        // Table schema
        // Note folders
        $this->_installerData->setVersion("1.0")
            ->addTable('note_lists')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment("Tên folder")
                ->addColumn('order')->setSmallInt(6)->unsigned()->addComment("Thứ tự")
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment("Id admin sở hữu")
                ->addColumn('is_default')->setTinyInt(1)->unsigned()->notNull()->addComment("Folder mặc định")
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('admin_id')
                ->addForeignKey('admin_id','id','admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('notes')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment("Id admin")
                ->addColumn('list_id')->setInt(11)->unsigned()->addComment("Id list")
                ->addColumn('content')->setText()->addComment("Nội dung note")
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('list_id')
                ->addIndex('content')->fullText()
                ->addForeignKey('admin_id','id','admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('list_id','id','note_lists')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ;
        parent::_init();
    }

    public function createData()
    {

    }

}

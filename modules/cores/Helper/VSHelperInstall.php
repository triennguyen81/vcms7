<?php
/**
 * Class VSHelperInstall
 */

class VSHelperInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Hướng dẫn sử dụng");
        $this->_setDescription("Module giúp quản lý và tạo nội dung hướng dẫn sử dụng.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Language');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Hướng dẫn','helper')->setIcon('question-circle')
//            ->addMenu('Menu con','actionname')->setIcon('list')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('helpers')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('languages_id')->setTinyInt(3)->unsigned()->notNull()->defaultValue(0)->addComment('Id ngôn ngữ')
            ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề hướng dẫn')
            ->addColumn('path')->setVarchar(255)->addComment('Đường dẫn chức năng')
            ->addColumn('content')->setText()->defaultValue(0)->addComment('Nội dung hướng dẫn')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('languages_id', 'path'))->unique()
            ->addIndex(array('title', 'content'))->fullText()
            ->addForeignKey('languages_id', 'id', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData() {

    }
}

<?php
/**
 * Class VSVirtualInstall
 * @category Module
 * @package Virtual
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSVirtualInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Module Ảo');
        $this->_setDescription('Module ảo mô phỏng các module đã có sẵn.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Module','Adminmenu');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Module ảo','virtual')->setIcon('android')
//            ->addMenu('Menu con','actionname')->setIcon('list')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('virtuals')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addColumn('name')->setVarchar(64)->addComment('Tên module')
                ->addColumn('intro')->setVarchar(128)->addComment('Mô tả')
                ->addColumn('class')->setVarchar(32)->addComment('Tên lớp module')
                ->addColumn('parent_class')->setVarchar(32)->notNull()->addComment('Tên class cha')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('class')->unique()
                ->addForeignKey('parent_class', 'class', 'modules')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData() {
    }
}

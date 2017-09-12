<?php
/**
 * Class VSModuleInstall
 * @category Module
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.0, Module 1.0
 */

class VSModuleInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Module');
        $this->_setDescription('Chức năng quản lý các module trong VCMS: Tạo mới, cài đặt, nâng cấp, cấu hình.');
        $this->_setClass($this);
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Module','module')->setIcon('user')
            ->addMenu('Danh sách module', 'module/index')->setIcon('bars')
            ->addMenu('Cài đặt module', 'module/install')->setIcon('cogs')
        ;

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('modules')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('class')->setVarchar(32)->notNull()->addComment('Tên class module')
                ->addColumn('parent_class')->setVarchar(32)->addComment('Tên class cha')
                ->addColumn('is_admin')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Kích hoạt cho admin')
                ->addColumn('is_public')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Kích hoạt cho public')
                ->addColumn('version')->setVarchar(3)->notNull()->addComment('Phiên bản module')
                ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Kích hoạt module')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('class')->unique()
                ->addIndex('parent_class')
        ->addVersion('1.0.1')
            ->addTable('modules')
                ->modifyColumn('version')->setVarchar(16)->notNull()->addComment('Phiên bản module')
            ;
    }

    public function initData() {

    }
}

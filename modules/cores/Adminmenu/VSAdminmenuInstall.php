<?php
/**
 * Class VSAdminmenuInstall
 * @category Module
 * @package Adminmenu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSAdminmenuInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Admin menu");
        $this->_setDescription("Module quản lý menu backend dành cho quản trị viên VCMS.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Menu admin','adminmenu')->setIcon('bars')
//            ->addMenu('Menu con','actionname')->setIcon('list')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('admin_menus')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->notNull()->defaultValue(0)->addComment('Id cha')
            ->addColumn('path')->setVarchar(255)->addComment('Đường dẫn menu admin')
            ->addColumn('icon')->setVarchar(32)->addComment('Icon menu admin')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự menu admin')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng menu admin (Bật | Tắt)')
            ->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
            ->addIndex('path') //->unique()
        // ->addForeignKey('test3_id','id','test3')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        // Just sample functions
        // ->setVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        // ->setVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->setVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->setVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }

    public function createData() {

    }
}

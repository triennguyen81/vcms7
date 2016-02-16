<?php
/**
 * Class VSMenuInstall
 */

class VSMenuInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị menu");
        $this->_setDescription("Module quản lý menu dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản trị menu')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('menus')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của menu')
            ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Menu trái')
            ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Menu phải')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa menus')
            ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('Item Id')
            ->addColumn('display_level')->setInt(11)->unsigned()->notNull()->addComment('Cấp hiển thị')
            ->addColumn('title')->setVarchar(255)->addComment('Tên menu')
            ->addColumn('url')->setVarchar(1024)->addComment('Link menus')
            ->addColumn('target')->setInt(4)->addComment('Cách mở (1: New | 2: Same)')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng menu (Bật | Tắt)')
            ->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
            ->addIndex(array('parent_id', 'left', 'right', 'key'));
    }
}

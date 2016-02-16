<?php
/**
 * Class VSPublicmenuInstall
 */

class VSPublicmenuInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị menu trang chủ");
        $this->_setDescription("Module quản lý menu trang chủ dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản trị menu trang chủ')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('public_menus')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Menu trang chủ')
            ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Id trái của Menu trang chủ')
            ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Id phải của Menu trang chủ')
            ->addColumn('title')->setVarchar(128)->addComment('Tên Menu trang chủ')
            ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự Menu trang chủ')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng Menu trang chủ (Bật | Tắt)')
            ->addColumn('created_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addColumn('updated_at')->setDateTime()->notNull()
            ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
            ->addIndex(array('parent_id', 'left', 'right'));
    }
}

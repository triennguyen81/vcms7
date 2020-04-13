<?php
/**
 * Class VSMenuInstall
 * @category Module
 * @package Menu
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.2
 * @since VCMS 7.5, Menu 1.0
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
        $this->_setTitle('Menu');
        $this->_setDescription('Module quản lý menu frontend dành cho quản trị viên VCMS.');
        $this->_setClass($this);
        $this->_setVersion('1.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Setting');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Menu', 'menu')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('menus')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của menu')
            ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Menu trái')
            ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Menu phải')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa menu')
            ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên menu')
            ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
            ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Item Id')
            ->addColumn('target')->setVarchar(7)->addComment('Cách mở (1: New | 2: Same)')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(['parent_id', 'left', 'right', 'key'])
            ->addIndex(['title'])->fullText()
            // For custom link
            ->addTable('menus_custom_links')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('url')->setVarchar(1024)->addComment('Link menu')
            ->addCreatedAt()->addUpdatedAt()
        ->addVersion('1.1')
            ->addTable('menus')
                ->renameColumn('item_id','object_id')->setInt(11)->unsigned()->addComment('Item Id')
                ->addIndex('key')
        ->addVersion('1.1.1')
            ->addTable('menus')
                ->addColumn('visible')->setTinyInt(1)->unsigned()->notNull()->defaultValue(2)->addComment('Hiển thị: 0-Không|1-Admin|2-Public')
        ->addVersion('1.2')
            ->addTable('menus')
                ->addColumn('type')->setTinyInt()->unsigned()->notNull()->defaultValue(0)->addComment('Loại menu')
            ;
        parent::_init();
    }

    public function initData()
    {
        VSSetting::s('menu_cache', 1);
    }
}

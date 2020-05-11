<?php
/**
 * Class VSBbcodeInstall
 * @category Module
 * @package Bbcode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

class VSBbcodeInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Mã BBcode');
        $this->_setDescription('Chức năng quản lý mã BB code để tự động chuyển đổi hay thay thế trong nội dung.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Mã BBcode', 'bbcode')->setIcon('code');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('bbcodes')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addColumn('name')->setVarchar(32)->notNull()->addComment('Mã BBcode')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên mã')
                ->addColumn('type')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Kiểu parse: 0-Display|1-Update')
                ->addColumn('description')->setVarchar(255)->notNull()->addComment('Mô tả')
                ->addColumn('content')->setText()->addComment('Nội dung mã')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ;
    }

    public function initData()
    {
    }
}

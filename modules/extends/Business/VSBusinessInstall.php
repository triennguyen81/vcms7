<?php
/**
 * Class VSBusinessInstall
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSBusinessInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Doanh nghiệp");
        $this->_setDescription("Module quản lý thông tin doanh nghiệp hoặc chi nhánh, văn phòng của một doanh nghiệp");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // Adding settings
        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('businesses')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên công ty')
                ->addColumn('short_name')->setVarchar(32)->addComment('Tên viết tắt')
                ->addColumn('english_name')->setVarchar(128)->addComment('Tên tiếng Anh')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('email')->setVarchar(128)->addComment('Email')
                ->addColumn('phone')->setVarchar(20)->addComment('Điện thoại')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','short_name','english_name'))->fulltext()
                ->addIndex('address')->fulltext()
                ->addIndex('phone')->fulltext()
            ->addTable('business_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('business_id')->setInt(11)->unsigned()
                ->addColumn('key')->setVarchar(32)->addComment('Tên field')
                ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('business_id', 'id', 'businesses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData() {

    }
}

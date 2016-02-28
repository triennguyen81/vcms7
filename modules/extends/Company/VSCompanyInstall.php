<?php
/**
 * Class VSCompanyInstall
 */

class VSCompanyInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thông tin doanh nghiệp");
        $this->_setDescription("Module quản lý danh bạ, thông tin công ty/doanh nghiệp.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Vcontact');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Danh bạ doanh nghiệp')->setIcon('institution');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('companies')->setPrimaryKey('id')->setMediumInt(8)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên công ty')
                ->addColumn('brandname')->setVarchar(32)->notNull()->addComment('Tên rút gọn/thương hiệu')
                ->addColumn('tax_id')->setVarchar(12)->addComment('Mã số thuế')
                ->addColumn('business_id')->setVarchar(12)->addComment('Số GPDKKD')
                ->addColumn('services')->setText()->addComment("Thông tin về dịch vụ")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','brandname'))->fullText()
                ->addIndex('tax_id')
                ->addIndex('business_id')->unique()
            ->addTable('companies_contacts')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('companies_id')->setMediumInt(8)->unsigned()
                ->addColumn('vcontacts_id')->setInt(11)->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('companies_id', 'id', 'companies')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('vcontacts_id', 'id', 'vcontacts')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }
}

<?php
/**
 * Class VSArticleInstall
 * @category Module
 * @package Article
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.3
 */

class VSCostInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Chi phí");
        $this->_setDescription("Chức năng quản lý Chi phí.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies(array('Store','Label'));
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Chi phí', 'cost')->setIcon('money')
            ->addMenu('Quản lý chi phí', 'cost/index')->setIcon('angle-right')
            ->addMenu('Thống kê chi phí', 'cost/info')->setIcon('angle-right')
        ;
            
        // Adding settings

        // Table schema
         $this->_installerData->setVersion("1.0")
            ->addTable('costs')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('stores_id')->setInt(11)->addComment('Id cửa hàng')
             ->addColumn('name')->setVarchar(255)->addComment('Tên chi phí')
             ->addColumn('value')->setDecimal()->unsigned()->addComment('Số tiền')
             ->addColumn('type')->setInt(11)->unsigned()->addComment('Loại chi phí')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ;
        parent::_init();
    }

    public function createData()
    {

    }
}

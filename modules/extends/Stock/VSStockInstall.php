<?php
/**
 * Class VSStockInstall
 * @category Module
 * @package Note
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */
class VSStockInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Stock');
        $this->_setDescription('Thị trường chứng khoán.');
        $this->_setClass($this);
        $this->_setVersion('1.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Admin');
        // ->_setDependencies(['dep1','dep2']);

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Stock', 'stock')->setIcon('line-chart');
        // Adding settings
        // Table schema
        // Note folders
        $this->_installerData->addVersion('1.0')
            ->addTable('stock_exchanges')->setPrimaryKey('id')->setSmallInt()->unsigned()
                ->addColumn('code')->setVarchar(32)->addComment('Mã sàn')
                ->addColumn('name')->setVarchar(32)->addComment('Tên sàn')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả')
                ->addCreatedAt()->addUpdatedAt()
            ->addTable('stock_codes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('exchange_id')->setSmallInt()->unsigned()->addComment('Id sàn')
                ->addColumn('code')->setVarchar(3)->addComment('Mã CK')
                ->addColumn('name')->setVarchar(3)->addComment('Tên CK')
                ->addColumn('full_name')->setVarchar(3)->addComment('Tên đầy đủ')
                ->addColumn('description')->setVarchar(128)->addComment('Mô tả')
                ->addColumn('stock_no')->setVarchar(20)->addComment('Mã số')
                ->addColumn('client_name')->setVarchar(128)->addComment('Tên công ty')
                ->addColumn('client_name_en')->setVarchar(128)->addComment('Tên tiếng Anh')
                ->addIndex('code')
                ->addIndex('exchange_id')
                ->addForeignKey('exchange_id','id','stock_exchanges')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            // ->addTable('stock_code_financial_reports')
        ->addVersion(1.1)
            ->addTable('stock_codes')
            ->addIndex(['client_name','client_name_en'],'stock_code_ft_search')->fullText()
                ;
        parent::_init();
    }

    public function initData()
    {

    }

}

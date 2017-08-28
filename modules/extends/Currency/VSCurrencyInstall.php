<?php
/**
 * Class VSCurrencyINstall
 * @category Module
 * @package Currency
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
 * @since VCMS 7.0, Currency 1.0
 */

class VSCurrencyInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Tiền tệ");
        $this->_setDescription("Module quản lý các loại Tiền tệ");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Tiền tệ', 'currency')->setIcon('money')
            ->addMenu('Danh sách', 'currency')->setIcon('angle-right')
            ->addMenu('Tỉ giá hối đoái', 'currency/xRates')->setIcon('angle-right');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('currencies')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addTitle('Tiêu đề tiền tệ')
                ->addColumn('symbol')->setVarchar(5)->notNull()->addComment('Biểu tượng')
                ->addColumn('iso_code')->setChar(3)->addComment('Mã ISO của loại tiền tệ')
                ->addColumn('is_default')->setTinyInt(1)->defaultValue(0)->notNull()->addComment('Loại tiền tệ mặc định được sử dụng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('iso_code')->unique()
            ->addTable('currency_objects')
                ->addColumn('currency_id')->setTinyInt(3)->notNull()->unsigned()
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến tiền tệ')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến tiền tệ')
                ->addIndex(array('currency_id', 'object_type', 'object_id'))->unique()
                ->addForeignKey('currency_id', 'id', 'currencies')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('currency_xrates')
                ->addColumn('from_currency_id')->setTinyInt(3)->unsigned()->notNull()->addComment('1 đơn vị của loại tiền tệ trước')
                ->addColumn('to_currency_id')->setTinyInt(3)->unsigned()->notNull()->addComment('đổi ra số đơn vị của loại tiền tệ sau')
                ->addColumn('value')->setFloat()->notNull()->addComment('giá trị hối đoái của loại tiền tệ sau')
                ->addIndex(array('from_currency_id', 'to_currency_id'))->unique()
                ->addForeignKey('from_currency_id', 'id', 'currencies')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('to_currency_id', 'id', 'currencies')->fkDelete('CASCADE')->fkUpdate('CASCADE');
        parent::_init();
    }

    public function initData()
    {
        $currencyModel = VSModel::getInstance()->load('Currency');
        $currencyModel->add(array(
            'title'         => 'Vietnam Dong',
            'symbol'        => 'đ',
            'iso_code' => 'VND',
            'is_default' => 1,
            'status' => 1,
        ));
        $currencyModel->add(array(
            'title'         => 'US Dollar',
            'symbol'        => '$',
            'iso_code' => 'USD',
            'is_default' => 0,
            'status' => 1,
        ));
    }
}

<?php
/**
 * Class VSCurrencyInstall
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
        $this->_setTitle("Quản trị các loại Tiền tệ");
        $this->_setDescription("Module quản lý các loại Tiền tệ");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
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
        $this->_installerData->setVersion("1.0")
            ->addTable('currency')->setPrimaryKey('id')->setInt(11)->notNull()->unsigned()
            ->addColumn('title')->setVarchar(50)->notNull()->addComment('Tiêu đề loại tiền tệ')
            ->addColumn('state')->setVarchar(50)->notNull()->addComment('Quốc gia tạo ra và đang sử dụng loại tiền tệ')
            ->addColumn('symbol')->setVarchar(10)->notNull()->addComment('Biểu tượng của loại tiền tệ')
            ->addColumn('iso_code')->setVarchar(10)->notNull()->addComment('Mã ISO của loại tiền tệ')
            ->addColumn('default')->setTinyInt(1)->defaultValue(0)->notNull()->addComment('Loại tiền tệ mặc định được sử dụng')
            ->addIndex('iso_code')->unique()
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('currency_objects')
            ->addColumn('currency_id')->setInt(11)->notNull()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến tiền tệ')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến tiền tệ')
            ->addIndex(array('currency_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('currency_id', 'id', 'currency')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('x_rates')
            ->addColumn('from_currency_id')->setInt(11)->unsigned()->notNull()->addComment('1 đơn vị của loại tiền tệ trước')
            ->addColumn('to_currency_id')->setInt(11)->unsigned()->notNull()->addComment('đổi ra số đơn vị của loại tiền tệ sau')
            ->addColumn('value')->setFloat()->notNull()->addComment('giá trị hối đoái của loại tiền tệ sau')
            ->addIndex(array('from_currency_id', 'to_currency_id'))->unique()
            ->addForeignKey('from_currency_id', 'id', 'currency')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('to_currency_id', 'id', 'currency')->fkDelete('CASCADE')->fkUpdate('CASCADE');
        parent::_init();
    }

    public function createData()
    {
        $currencyModel = VSModel::getInstance()->load('Currency');
        $currencyModel->add(array(
            'currency_title'         => 'Vietnamese đồng',
            'currency_state'         => 'Vietnam',
            'currency_symbol'        => 'đ',
            'currency_iso_code' => 'VND',
            'currency_default' => 1
        ), false);
    }
}

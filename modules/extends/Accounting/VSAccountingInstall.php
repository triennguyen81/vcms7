<?php
/**
 * Class VSAccountingInstall
 * @category Module
 * @package Accounting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Attribute 1.0
 */

class VSAccountingInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Kế toán");
        $this->_setDescription("Module quản lý thu chi, quỹ trong VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        $this->_setDependencies(array('Currency'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Kế toán', 'accounting')->setIcon('usd')
            ->addMenu('Danh sách tài khoản', 'accounting/index')->setIcon('list')
            ->addMenu('Hạng mục thu/chi', 'accounting/categories')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('accountings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addTitle()->addDescription()
                ->addColumn('owner_id')->setInt(11)->unsigned()->addComment('Id chủ tài khoản')
                ->addAbstractRelationship() // Account can be also belong to an object like store, business, etc.
                ->addColumn('is_default')->setTinyInt(1)->unsigned()->defaultValue(0)->addComment('Tài khoản mặc định hoặc tài khoản chính')
                ->addColumn('balance')->setDecimal()->unsigned()->notNull()->defaultValue(0)->addComment('Số dư tài khoản')
                ->addColumn('currency_id')->setTinyInt(3)->unsigned()->addComment('Id tiền tệ chính sử dụng cho tài khoản')
                ->addStatus()->addCreatedAt()->addUpdatedAt()->addIsDeleted()
                ->addIndex('owner_id')
                ->addIndex('is_default')
                ->addForeignKey('currency_id', 'id', 'currencies')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addTable('accounting_transaction_categories')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addTitle()->addDescription()
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của hạng mục')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khoá để truy xuất hạng mục')
                ->addColumn('is_operating')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Hạng mục thuộc giao dịch vận hành')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('key')
            ->addTable('accountings_transaction_categories')
                ->addColumn('accounting_id')->setInt(11)->unsigned()->addComment('Id tài khoản')
                ->addColumn('category_id')->setSmallInt(5)->unsigned()->addComment('Id hạng mục giao dịch')
                ->addColumn('is_income')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Hạng mục thu/ghi có')
                ->addColumn('is_outcome')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Hạng mục chi/ghi nợ')
                ->addIndex(array('accounting_id','category_id'))->unique()
                ->addIndex('is_income')
                ->addIndex('is_outcome')
                ->addForeignKey('accounting_id','id','accountings')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('category_id','id','accounting_transaction_categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('accounting_transactions')->setPrimaryKey('id')->setBigInt(20)->unsigned()
                ->addColumn('accounting_id')->setInt(11)->unsigned()->addComment('Id tài khoản giao dịch')
                ->addColumn('type')->setTinyInt(1)->unsigned()->addComment('Loại giao dịch: thu|chi')
                ->addColumn('category_id')->setSmallInt(5)->unsigned()->addComment('Hạng mục giao dịch')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id giao dịch viên')
                ->addColumn('user_first_name')->setVarchar(32)->addComment('Tên giao dịch viên')
                ->addColumn('user_last_name')->setVarchar(32)->addComment('Họ giao dịch viên')
                ->addColumn('person_id')->setInt(11)->unsigned()->addComment('Id đối tác giao dịch')
                ->addColumn('person_first_name')->setVarchar(32)->addComment('Tên đối tác')
                ->addColumn('person_last_name')->setVarchar(32)->addComment('Họ đối tác')
                ->addColumn('date')->setDate()->addComment('Ngày ghi nhận giao dịch')
                ->addColumn('number')->setInt(11)->unsigned()->addComment('Số giao dịch, tính trên tài khoản')
                ->addDescription('Diễn giải')
                ->addColumn('deposit')->setDecimal()->unsigned()->addComment('Nạp tiền, ghi có')
                ->addColumn('withdraw')->setDecimal()->unsigned()->addComment('Rút tiền, ghi nợ')
                ->addColumn('balance')->setDecimal()->addComment('Số dư tại thời điểm phát sinh giao dịch')
                ->addColumn('locked')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Dữ liệu bị khoá')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('accounting_id','date'))
                ->addForeignKey('accounting_id','id','accountings')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('category_id','id','accounting_transaction_categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('accounting_transaction_receipts')->setPrimaryKey('id')->setBigInt(20)->unsigned()
                ->addColumn('transaction_id')->setBigInt(20)->unsigned()->addComment('Id giao dịch')
                ->addColumn('code')->setVarchar(32)->addComment('Mã chứng từ')
                ->addColumn('date')->setDate()->addComment('Ngày ghi nhận')
                ->addAbstractRelationship()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('transaction_id','object_type'))
                ->addIndex('code')
                ->addIndex('date')
                ->addForeignKey('transaction_id','id','accounting_transactions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function initData()
    {
    }
}

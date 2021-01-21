<?php
/**
 * Class VSBusinessInstall
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2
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
        $this->_setTitle('Doanh nghiệp');
        $this->_setDescription('Module quản lý thông tin doanh nghiệp hoặc chi nhánh, văn phòng của một doanh nghiệp');
        $this->_setClass($this);
        $this->_setVersion('1.2.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // Adding settings
        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('businesses')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->addComment('Tên công ty')
                ->addColumn('short_name')->setVarchar(32)->addComment('Tên viết tắt')
                ->addColumn('english_name')->setVarchar(128)->addComment('Tên tiếng Anh')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('email')->setVarchar(128)->addComment('Email')
                ->addColumn('phone')->setVarchar(20)->addComment('Điện thoại')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(['name','short_name','english_name'])->fulltext()
                ->addIndex('address')->fulltext()
                ->addIndex('phone')->fulltext()
            ->addTable('business_fields')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('business_id')->setInt(11)->unsigned()
                ->addColumn('key')->setVarchar(32)->addComment('Tên field')
                ->addColumn('value')->setVarchar(128)->addComment('Dữ liệu field')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('business_id', 'id', 'businesses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('businesses')
                ->addColumn('description')->setVarchar(1024)->addComment('Mô tả doanh nghiệp')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug doanh nghiệp')
                ->addColumn('title_tag')->setVarchar(70)->addComment('Thẻ meta title')
                ->addColumn('meta_description')->setVarchar(160)->addComment('Thẻ meta description')
                ->addColumn('meta_keywords')->setVarchar(160)->addComment('Thẻ meta keyword')
                ->addColumn('order')->setInt(10)->defaultValue(0)->addComment('Thứ tự doanh nghiệp')
                ->addIndex('slug')->unique()
            ->addTable('businesses_objects')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết doanh nghiệp')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng liên kết doanh nghiệp')
                ->addColumn('business_id')->setInt(11)->notNull()->unsigned()->addComment('ID doanh nghiệp')
                ->addIndex(['business_id', 'object_type', 'object_id'])->unique()
                ->addForeignKey('business_id', 'id', 'businesses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.2')
            ->addTable('businesses')
                ->addIndex('name','ft_name')->fullText()
                ->addIndex('short_name','ft_short_name')->fullText()
        ->addVersion('1.0.3')
            ->addTable('businesses')
                ->addColumn('lang')->setChar(5)->defaultValue('vi')->addComment('Mã ngôn ngữ')
                ->addIndex('lang')
        ->addVersion('1.1')
            ->addTable('business_address')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('address')->setVarchar(255)->addComment('địa chỉ')
                ->addOrder()->addStatus()
                ->addIndex('address')->fulltext()
        ->addVersion('1.1.1')
            ->addTable('business_services')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('group_id')->setInt(11)->unsigned()->addComment('Loại dv - sp')
                ->addName('tên dv-sp',255)
                ->addDescription('mô tả')
                ->addColumn('year')->setInt(4)->addComment('Năm phát hành')
                ->addColumn('market')->setTinyInt(1)->defaultValue('1')->addComment('Mục tiêu thị trường')
                ->addColumn('customer')->setVarchar(255)->addComment('khách hang tiêu biểu')
                ->addColumn('lang')->setChar(5)->defaultValue('vi')->addComment('Mã ngôn ngữ')
                ->addOrder()->addStatus()
                ->addIndex('name')->fulltext()
        ->addVersion('1.2')
            ->addTable('business_service_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('type')->setTinyInt(2)->addComment('Loại dv - sp')
                ->addColumn('code')->setTinyInt(2)->addComment('mã sp & dv')
                ->addName('tên dv-sp',255)
                ->addDescription('mô tả',255)
                ->addColumn('lang')->setChar(5)->defaultValue('vi')->addComment('Mã ngôn ngữ')
                ->addOrder()->addStatus()
                ->addIndex('name')->fulltext()
                ->addIndex('code')->unique()
            ->addTable('business_services')
                ->addColumn('supplier_id')->setInt(11)->unsigned()->addComment('nhà cung cấp')
                ->addForeignKey('supplier_id','id','businesses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.2.1')
            ->addTable('business_services')
                ->addForeignKey('group_id','id','business_service_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('business_address')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('lang')->setChar(5)->defaultValue('vi')->addComment('Mã ngôn ngữ')
        ;

        parent::_init();
    }

    public function initData() {

    }
}

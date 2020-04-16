<?php
/**
 * Class VSContactInstall
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.2
 * @since VCMS 7.0
 */

class VSContactInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Quản trị Form liên hệ');
        $this->_setDescription('Module quản lý thông tin liên hệ của khách hàng');
        $this->_setClass($this);
        $this->_setVersion('1.2.1'); // Declare current version of module, this should be version of module source code package

        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thông tin liên hệ', 'contact')->setIcon('envelope')
            ->addMenu('Danh sách', 'contact/index')->setIcon('list')
            ->addMenu('Bộ phận', 'contact/department')->setIcon('th-large')
            ->addMenu('Cấu hình', 'setting/contact')->setIcon('cog')
        ;

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('contacts')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(100)->notNull()->addComment('Tên khách hàng')
            ->addColumn('address')->setVarchar(200)->addComment('Địa chỉ')
            ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại')
            ->addColumn('email')->setVarchar(100)->addComment('Email')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
            ->addColumn('content')->setVarchar(1000)->addComment('Nội dung')
            ->addColumn('reply')->setText()->addComment('Nội dung trả lời')
            ->addColumn('view')->setInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng thông in (Đã xem = 2 | Đã trả lời = 3 | Chưa xem = 1)')
            ->addCreatedAt()->addUpdatedAt()
            ->addVersion('1.1.1')
            ->addTable('contacts')
            ->addColumn('path')->setVarchar(512)->addComment('Đường dẫn liên hệ từ')
            ->addColumn('page_title')->setVarchar(512)->addComment('Tiêu đề từ trang')
            ->addVersion('1.2')
            ->addTable('contact_informations')->setPrimaryKey('id')->setSmallInt()->unsigned()
            ->addTitle('Tiêu đề phòng ban/văn phòng')->addDescription()->addStatus()
            ->addColumn('order')->setSmallInt()->addComment('Sắp xếp')
            ->addTable('contact_information_strings')->setPrimaryKey('id')->setSmallInt()->unsigned()
            ->addColumn('information_id')->setSmallInt()->unsigned('Id thông phòng ban/văn phòng')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa')
            ->addColumn('value')->setVarchar(128)
            ->addForeignKey('information_id', 'id', 'contact_informations')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('contact_information_locations')->setPrimaryKey('id')->setSmallInt()->unsigned()
            ->addColumn('information_id')->setSmallInt()->unsigned('Id thông phòng ban/văn phòng')
            ->addAddress('Địa chỉ vị trí')
            ->addColumn('longitude')->setFloat()->addComment('Toạ độ X')
            ->addColumn('latitude')->setFloat()->addComment('Toạ độ Y')
            ->addForeignKey('information_id', 'id', 'contact_informations')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addVersion('1.2.1')
                ->addTable('contacts')
                    ->addColumn('is_spam')->setTinyInt()->defaultValue(0)->addComment()
        ;
    }

    public function initData()
    {

    }
}

<?php
/**
 * Class VSProfileInstall
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Profile 1.0
 */
class VSProfileInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Hồ sơ cá nhân');
        $this->_setDescription('Module quản lý hồ sơ cá nhân');
        $this->_setClass($this);
        $this->_setVersion('1.1.5'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setParentClass('Admin');
        $this->_setDependencies(['Language', 'Admin']);
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
		$this->addMenu('Hồ sơ cá nhân', 'profile')->setIcon('address-card')
        ->addMenu('Danh sách', 'profile/all')->setIcon('address-book')
        ->addMenu('Hồ sơ của bạn', 'profile')->setIcon('address-book-o');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('profiles')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addPhone()->addEmail()->addAddress()
                ->addColumn('gender')->setTinyInt(1)->addComment('Giới tính')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('goverment_id')->setVarchar(16)->addComment('ID, CMND')
                ->addColumn('creator_id')->setInt()->unsigned()->addComment('Người tạo')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('birthday')
                ->addIndex('goverment_id')->unique()
                ->addForeignKey('creator_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('profiles')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug profile')
                ->addIndex(['first_name', 'last_name'], 'ft_name')->fullText()
            ->addTable('profile_languages')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('profile_id')->setInt()->unsigned()->addComment('Id profile')
                ->addColumn('language_id')->setTinyInt(3)->unsigned()->addComment('Id ngôn ngữ')
                ->addIndex('profile_id')
        ->addVersion('1.0.2')
            ->addTable('profiles')
                ->addColumn('intro')->setVarchar(512)->addComment('Giới thiệu ngắn')
        ->addVersion('1.1')
            ->addTable('profiles')
                ->dropColumn('admin_id')
            /** Table admin & profile relation ship */
            ->addTable('admin_profile')
                ->addColumn('admin_id')->setInt()->unsigned()->addComment('Id admin')
                ->addColumn('profile_id')->setInt()->unsigned()->addComment('Id profile')
                ->addForeignKey('admin_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('profile_id', 'id', 'profiles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('admin_id')->unique()
                // Need to manually update
                ->addIndex('profile_id')
            /** External links of profiles */
            ->addTable('profile_links')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('profile_id')->setInt()->unsigned()->addComment('Id profile')
                ->addColumn('icon')->setVarchar(32)->addComment('Link icon')
                ->addColumn('url')->setVarchar(1024)->addComment('Đường dẫn')
                ->addIndex('profile_id')
                ->addForeignKey('profile_id', 'id', 'profiles')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1.1')
            ->addTable('profiles')
                ->addColumn('content')->setText()->addComment('Nội dung')
        ->addVersion('1.1.2')
            ->addTable('profile_links')
                ->addColumn('order')->setTinyInt()->unsigned()->defaultValue(0)->addComment('Thứ tự')
        ->addVersion('1.1.3')
            ->addTable('profiles')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Thẻ tiêu đề')
                ->addColumn('meta_keyword')->setVarchar(255)->addComment('Từ khóa')
                ->addColumn('meta_description')->setVarchar(320)->addComment('Thẻ meta mô tả')
        ->addVersion('1.1.4')
            ->addTable('profile_links')
                ->addColumn('color')->setVarchar(20)->addComment('Màu profile links')
        
        ->addVersion('1.1.5')
            ->addTable('profiles')
                ->addColumn('order')->setInt()->addComment()
                ->modifyColumn('status')->setTinyInt(1)->defaultValue(0)
        ;   

        parent::_init();
    }

    public function initData() {

    }
}

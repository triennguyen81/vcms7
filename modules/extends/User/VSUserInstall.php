<?php
/**
 * Class VSUserInstall - Installer for User module.
 * Compatible with: VSInstaller 1.0, VSInstallerData 1.1
 * PHP version 5.6
 * @category Module
 * @package User
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Binh Dang Quang
 * @copyright 2004-2018 VCMS Group
 * @version 1.3
 *
 */

class VSUserInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Thành Viên');
        $this->_setDescription('Module quản trị thành viên public');
        $this->_setClass($this);
        $this->_setVersion('1.4.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thành viên', 'user')->setIcon('user')
            ->addMenu('Danh sách thành viên','user/index')->setIcon('bars')
            ->addMenu('Nhóm thành viên','user/group')->setIcon('users');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
        /**
         * User table
         */
            ->addTable('users')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('first_name')->setVarchar(20)->notNull()->addComment('Tên thành viên')
                ->addColumn('last_name')->setVarchar(40)->notNull()->addComment('Họ')
                ->addColumn('avatar')->setVarchar(255)->addComment('Hình đại điện')
                ->addColumn('gender')->setTinyInt(2)->defaultValue(1)->addComment('Giới tính: 1-Nam | 2-Nữ | 3-Khác')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('password')->setVarchar(255)->addComment('Mật khẩu')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(['first_name','last_name'])->fullText()
                ->addIndex('email')->unique()
        /**
         * Group table
         */
            ->addTable('user_groups')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addColumn('title')->setVarchar(32)->notNull()->addComment('Tên nhóm')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả nhóm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
        /**
         * Users & Group relationship
         */
            ->addTable('users_groups')
                ->addColumn('user_id')->setInt(11)->notNull()->addComment('Id bảng users')->unsigned()
                ->addColumn('group_id')->setSmallInt(5)->notNull()->addComment('Id bảng user_groups')->unsigned()
                ->addIndex(['user_id', 'group_id'])->unique()
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('group_id', 'id', 'user_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            /**
             * Reset password table data.
             */
            ->addTable('user_password_resets')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('token')->setVarchar(64)->notNull()->addComment('Token')
                ->addCreatedAt()
                ->addIndex(['email','token'])
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.2')
            ->addTable('users')
                ->addColumn('province')->setInt(11)->unsigned()->addComment('Id Tỉnh thành')
                ->addColumn('district')->setInt(11)->unsigned()->addComment('Id Quận/Huyện')
                ->addColumn('ward')->setInt(11)->unsigned()->addComment('Id Phường/Xã')
        ->addVersion('1.3')
            ->addTable('user_order_receivers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id thành viên')
                ->addColumn('first_name')->setVarchar(20)->notNull()->addComment('Tên thành viên')
                ->addColumn('last_name')->setVarchar(40)->notNull()->addComment('Họ')
                ->addColumn('gender')->setTinyInt(2)->defaultValue(3)->addComment('Giới tính: 1-Nam | 2-Nữ | 3-Khác')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addColumn('birthday')->setDate()->addComment('Ngày sinh')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('province')->setInt(11)->unsigned()->addComment('Id Tỉnh thành')
                ->addColumn('district')->setInt(11)->unsigned()->addComment('Id Quận/Huyện')
                ->addColumn('ward')->setInt(11)->unsigned()->addComment('Id Phường/Xã')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('user_id')
        ->addVersion('1.3.1')
            ->addTable('user_address')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->notNull()->addComment('Id thành viên')
                ->addColumn('full_name')->setVarchar(100)->addComment('Tên thành viên')
                ->addColumn('country')->setVarchar(128)->addComment('Quốc gia')
                ->addColumn('phone')->setVarchar(30)->addComment('Số điện thoại')
                ->addColumn('address')->setVarchar(128)->addComment('địa chỉ đường, số nhà')
                ->addColumn('address_2')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('province')->setVarchar(100)->addComment('Tên Tỉnh thành')
                ->addColumn('city')->setVarchar(100)->addComment('Tên Tp/Quận/Huyện')
                ->addColumn('zip_code')->setVarchar(11)->addComment('Mã bưu điện')
                ->addColumn('instruction')->setVarchar(250)->addComment('chỉ dẫn tìm địa chỉ')
                ->addColumn('security_code')->setVarchar(11)->addComment('mã bảo mật tòa nhà')
                ->addColumn('receive_sat')->setTinyInt(1)->defaultValue(0)->addComment('Nhận hàng vào thứ 7')
                ->addColumn('receive_sun')->setTinyInt(1)->defaultValue(0)->addComment('Nhận hàng vào chủ nhật')
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('user_id')
        ->addVersion('1.3.2')
            ->addTable('user_address')
                ->addColumn('default')->setTinyInt(1)->defaultValue(0)->addComment('Địa chỉ đặt hàng mặc định')
        ->addVersion('1.4')
            ->addTable('users')
                ->addColumn('is_verified')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Xác thực email?')
            /**
             * Reset password table data.
             */
            ->addTable('user_email_verify')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('email')->setVarchar(100)->notNull()->addComment('Email')
                ->addColumn('token')->setVarchar(64)->notNull()->addComment('Token')
                ->addCreatedAt()
                ->addIndex(['email','token'])
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.4.1')
            ->addTable('user_address')
                ->addColumn('default_billing')->setTinyInt(1)->defaultValue(0)->addComment('Địa chỉ thanh toán mặc định')
                ->addColumn('default_shipping')->setTinyInt(1)->defaultValue(0)->addComment('Địa chỉ ship mặc định')
        ;

        parent::_init();
    }

    public function initData()
    {

    }
}

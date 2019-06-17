<?php
/**
 * Class VSBookingInstall
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

class VSBookingInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Đặt lịch hẹn');
        $this->_setDescription('Module quản lý lịch hẹn đối với sản phẩm và dịch vụ.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package

        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Business');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đặt lịch hẹn', 'booking')->setIcon('calendar')
        ;

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('bookings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('business_id')->setInt(11)->unsigned()->addComment('Doanh nghiệp, cửa hàng được đặt')
                ->addColumn('name')->setVarchar(100)->notNull()->addComment('Tên khách hàng')
                ->addColumn('address')->setVarchar(200)->addComment('Địa chỉ')
                ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại')
                ->addColumn('email')->setVarchar(100)->addComment('Email')
                ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề')
                ->addColumn('content')->setVarchar(1000)->addComment('Nội dung')
                ->addColumn('time')->setDateTime()->addComment('Thời gian đặt lịch')
                ->addColumn('view')->setInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng thông in (Đã xem = 1 | Đã trả lời = 2 | Chưa xem = 0)')
                ->addColumn('reply')->setText()->addComment('Nội dung trả lời')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('business_id', 'id', 'businesses')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function initData()
    {

    }
}

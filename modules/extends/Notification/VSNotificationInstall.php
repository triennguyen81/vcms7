<?php
/**
 * Class VSNotificationInstall
 * @category Module
 * @package Notification
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSNotificationInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Thông báo");
        $this->_setDescription("Chức năng thông báo sự kiện đến người dùng.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Admin');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thông báo','notification')->setIcon('bell-o')
            ->addMenu("Danh sách thông báo",'notification/index')->setIcon('th-list')
            ->addMenu("Cài đặt",'notification/setting')->setIcon('gear')
            ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        /**
         * Content requests table, store request data from SEOs or any other people.
         * User request must choose project for it (Should one content be for many project?)
         */
            ->addTable('notifications')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()
                    ->defaultValue(0)->addComment('Id người nhận thông báo')
                ->addColumn('sender_id')->setInt(11)->unsigned()->addComment('Id người nhận')
                ->addColumn('message')->setVarchar(256)->addComment('Nội dung thông báo')
                ->addColumn('url')->setVarchar(512)->unsigned()->addComment('Id bài viết')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('user_id','sender_id'))
        /**
         * Schema for Keywords & content requests relationship.
         * One keywords can have many requests, one content requests can be for
         * many keywords.
         */
            ->addTable('notification_settings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id yêu cầu')
                ->addColumn('key')->setInt(11)->unsigned()->addComment('Id yêu cầu')
                ->addColumn('value')->setTinyInt(1)->unsigned()->addComment('Từ khoá chính')
                ->addIndex(array('user_id','key'))
                ->addForeignKey('user_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData() {
    }
}

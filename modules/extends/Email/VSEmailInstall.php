<?php
/**
 * Class VSSupportonlineInstall
 */

class VSEmailInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Email nhận tin");
        $this->_setDescription("Module quản lý thông tin đăng ký nhận tin của khách hàng");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Email nhận tin', 'email')->setIcon('envelope-o')
        ->addMenu('Danh sách email', 'email')->setIcon('list')
        ->addMenu('Tác vụ gửi email', 'email/tasks')->setIcon('tasks')
        ->addMenu('Danh sách hủy đăng ký', 'unsubscribes')->setIcon('list')
        ;

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('emails')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(255)->addComment('Tên khách hàng')
                ->addColumn('email')->setVarchar(255)->notNull()->addComment('Email khách hàng')
                ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại của khách hàng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
        ->addVersion('1.1')
            ->addTable('emails_unsubscribed')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(255)->addComment('Tên khách hàng')
                ->addColumn('email')->setVarchar(255)->notNull()->addComment('Email khách hàng')
                ->addColumn('phone')->setVarchar(20)->addComment('Số điện thoại của khách hàng')
                ->addCreatedAt()
                ->addIndex(array('name','email'))->fullText()
        ->addVersion('1.2')
            ->addTable('email_tasks')
                ->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề email')
                ->addColumn('name_from')->setVarchar(128)->addComment('Tên người gửi')
                ->addColumn('content')->setText()->addComment('Nội dung email')
                ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng (Bật | Tắt)')
                ->addColumn('sending')->setInt(11)->unsigned()->addComment('Số lượng email đang gửi')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
            ->addTable('email_task_data')
                ->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('task_id')->setInt(11)->notNull()->unsigned()
                ->addColumn('name')->setVarchar(255)->addComment('Tên khách hàng')
                ->addColumn('email')->setVarchar(255)->notNull()->addComment('Email khách hàng')
                ->addColumn('status')->setTinyInt(2)->unsigned()->defaultValue(1)->addComment('Tình trạng gửi email (1: Chờ gửi | 2: Lỗi | 3: Thành công')
                ->addColumn('error')->setVarchar(255)->addComment('Thông tin lỗi gửi email')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('task_id', 'id', 'email_tasks')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
        // Just sample functions
        // ->addVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        // ->addVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->addVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->addVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }

    public function initData()
    {

    }
}

<?php
/**
 * Class VSReviewInstall
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */
class VSReviewInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Đánh giá');
        $this->_setDescription('Module quản lý các đánh giá của người dùng');
        $this->_setClass($this);
        $this->_setVersion('1.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        // $this->_setParentClass('Admin');
        // $this->_setDependencies(['Comment']);
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đánh giá', 'review')->setIcon('star');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('reviews')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Liên kết với account người dùng')
                ->addColumn('first_name')->setVarchar(32)->addComment('Tên admin')
                ->addColumn('last_name')->setVarchar(32)->addComment('Họ admin')
                ->addColumn('comment')->setText()->addComment('Lời bình luận')
                ->addEmail()->addStatus()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addColumn('rate')->setTinyInt(2)->unsigned()->addComment('Điểm dánh giá trên 10')
                ->addColumn('cookie')->setVarchar(32)->addComment('Cookie định danh')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('cookie')
                ->addIndex('email')
        ->addVersion('1.1')
            ->addTable('reviews')
            // Just for easier to 
                ->modifyColumn('cookie')->setVarchar(64)->addComment('Cookie định danh')
                ->addColumn('object_title')->setVarchar(128)->notNull()->addComment('Tên đối tượng')
        ->addVersion('1.2')
            ->addTable('reviews')
                ->addColumn('phone')->setVarchar(20)->addComment('Số đt')
        ;

        parent::_init();
    }

    public function initData() {

    }
}

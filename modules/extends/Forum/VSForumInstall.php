<?php
/**
 * Class VSElearningInstall
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.3
 */

class VSForumInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Diễn đàn nội bộ");
        $this->_setDescription("Chức năng quản lý diễn dàn nội bộ.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('User');
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Diễn đàn nội bộ', 'forum')->setIcon('fa-desktop')
            ->addMenu('Chủ đề', 'forum/topic')->setIcon('graduation-cap')
            ->addMenu('Chuyên mục', 'category/index/forum')->setIcon('folder-o');
        // Adding settings

        // Table schema
        $this->_installerData
        ->setVersion("1.0")
        /**
         * Table store topic data. topic can be belong to many categories (using categories)
         */
            ->addTable('topics')->setPrimaryKey('id')->setInt(11)->unsigned()
            	->addColumn('user_id')->setInt(11)->unsigned()->addComment("Id user")
                ->addColumn('admin_id')->setInt(11)->unsigned()->addComment("Id admin")
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Chủ đề')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro Chủ đề')
                ->addColumn('content')->setText()->addComment('Nội dung Chủ đề')
                ->addColumn('like')->setSmallInt(6)->defaultValue(0)->addComment("Total like")
            	->addColumn('comment')->setSmallInt(6)->defaultValue(0)->addComment("Total comment")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('admin_id','id','admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
        * Table store comment data. related to topic
        */
            ->addTable('comments')->setPrimaryKey('id')->setInt(11)->unsigned()
            	->addColumn('topics_id')->setInt(11)->unsigned()->addComment("Id topic")
            	->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của comment')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment("Id user")
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('comment trái')
            	->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('comment phải')
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('like')->setSmallInt(6)->defaultValue(0)->addComment("Total like")
                ->addColumn('read')->setSmallInt(6)->defaultValue(0)->addComment('trạng thái duyệt')
                ->addStatus()->addCreatedAt()->addUpdatedAt()                
                ->addForeignKey('user_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('topics_id','id','topics')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData()
    {

    }
}

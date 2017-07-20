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
        $this->addMenu('Diễn đàn nội bộ', 'forum')->setIcon('comments-o')
            ->addMenu('Chủ đề', 'forum')->setIcon('graduation-cap')
            ->addMenu('Nhóm', 'forum/group')->setIcon('group')
            ->addMenu('Chuyên mục', 'category/index/forum')->setIcon('folder-o');
        // Adding settings

        // Table schema
        $this->_installerData
        ->setVersion("1.0")
        /**
         * Table store topic data. topic can be belong to many categories (using categories)
         */
            ->addTable('topics')->setPrimaryKey('id')->setInt(11)->unsigned()
            	->addColumn('user_create')->setInt(11)->unsigned()->addComment("user create topic")
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Chủ đề')
                ->addColumn('slug')->setVarchar(128)->addComment('Slug chủ đề')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro Chủ đề')
                ->addColumn('content')->setText()->addComment('Nội dung Chủ đề')
                ->addColumn('like')->setSmallInt(6)->defaultValue(0)->addComment("Total like")
                ->addColumn('comment')->setSmallInt(6)->defaultValue(0)->addComment("Total comment")
                ->addColumn('sticky')->setSmallInt(1)->defaultValue(0)->addComment("Sticky")
            	->addColumn('order')->setSmallInt(6)->addComment("Thứ tự")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addForeignKey('user_create','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
        * Table store comment data. related to topic
        */
            ->addTable('comment_topics')->setPrimaryKey('id')->setInt(11)->unsigned()
            	->addColumn('topics_id')->setInt(11)->unsigned()->addComment("Id topic")
            	->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của comment')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment("Id user")
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('like')->setSmallInt(6)->defaultValue(0)->addComment("Total like")
                ->addColumn('read')->setSmallInt(6)->defaultValue(0)->addComment('trạng thái duyệt')
                ->addStatus()->addCreatedAt()->addUpdatedAt()                
                ->addForeignKey('user_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('topics_id','id','topics')->fkDelete('SET NULL')->fkUpdate('CASCADE')
         /**
        * Table store group of forum data and permision.
        */
            ->addTable('forum_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar('512')->addComment('Tên nhóm')
                ->addColumn('intro')->setVarchar('1024')->addComment('Mô tả')
                ->addColumn('edit_topic')->setInt(1)->addComment('Quyền sửa topic(0:disable,1:only own topics, 2:all)')
                ->addColumn('edit_comment')->setInt(1)->addComment('Quyền sửa comment(0:disable,1:only own comment, 2:all)')
                ->addColumn('add_topic')->setInt(1)->addComment('Quyền thêm topic mới')
                ->addColumn('add_comment')->setInt(1)->addComment('Quyền thêm comment mới')
                ->addColumn('delete_topic')->setInt(1)->addComment('Quyền xóa topic(0:disable,1:only own topics, 2:all)')
                ->addColumn('delete_comment')->setInt(1)->addComment('Quyền xóa comment(0:disable,1:only own comment, 2:all)')
                ->addColumn('sticky')->setInt(1)->addComment('Quyền sticky(cố định) chủ đề')
                ->addColumn('order')->setInt(1)->addComment('Quyền sắp xếp chủ đề')
                ->addColumn('status')->setInt(1)->addComment('Quyền đóng/mở chủ đề')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()

            ->addTable('forum_group_users')
                ->addColumn('user_id')->setInt(11)->notNull()->addComment('Id bảng users')->unsigned()
                ->addColumn('group_id')->setInt(11)->notNull()->addComment('Id bảng forum_groups')->unsigned()
                ->addIndex(array('user_id', 'group_id'))->unique()
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('group_id', 'id', 'forum_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData()
    {

    }
}

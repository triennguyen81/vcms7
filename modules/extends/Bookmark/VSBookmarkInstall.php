<?php
/**
 * Class VSBookmarkInstall
 * @category Module
 * @package Bookmark
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBookmarkInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Sổ đánh dấu');
        $this->_setDescription('Chức năng dành cho public user đánh dấu các đối tượng ưa thích hay tìm hiểu sau.');
        $this->_setClass($this);
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('User');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Danh sách ưa thích', 'bookmark')->setIcon('heart')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('bookmarks')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id thành viên')
                ->addColumn('title')->setVarchar(128)->addComment('Tên danh mục ưa thích')
                ->addcolumn('description')->setVarchar(1024)->addComment('Mô tả cho nhóm')
                ->addColumn('shared')->setTinyInt(1)->unsigned()->addComment('Chia sẻ (0 hoặc 1)')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('user_id')
            ->addTable('bookmark_items')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('bookmark_id')->setInt()->unsigned()->addComment('Id bookmark')
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt()->unsigned()->addComment('Id đối tượng')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả riêng')
                ->addCreatedAt()
                ->addForeignKey('bookmark_id','id','bookmarks')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex(['bookmark_id', 'object_type'])
        ->addVersion('1.0.1')
            ->addTable('bookmark_items')
                // For easier to count by user id or select by user
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id thành viên')
                ->addIndex('user_id')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}

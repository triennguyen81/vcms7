<?php
/**
 * Class VSFavoriteInstall
 * @category Module
 * @package Favorite
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSFavoriteInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Danh sách ưa thích");
        $this->_setDescription("Chức năng dành cho thành viên (public user) quản lý danh sách các đối tượng ưa thích trong VCMS.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('User');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Danh sách ưa thích', 'favorite')->setIcon('heart')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion('1.0')
            ->addTable('favorites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id thành viên')
                ->addColumn('title')->setVarchar(128)->addComment('Tên danh mục ưa thích')
                ->addColumn('shared')->setTinyInt(1)->unsigned()->addComment("Chia sẻ (0 hoặc 1)")
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('user_id')
            ->addTable('favorite_items')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('favorite_id')->setInt(11)->unsigned()->addComment("Id favorite")
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addColumn('description')->setVarchar(255)->addComment("Mô tả")
                ->addColumn('quantity')->setMediumInt(8)->unsigned()->addComment('Số lượng sản phẩm')
                ->addCreatedAt()
                ->addForeignKey('favorite_id','id','favorites')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex(array('favorite_id', 'object_type'))
        ;
        parent::_init();
    }

    public function createData()
    {

    }
}

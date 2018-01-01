<?php
/**
 * Class VSRateInstall
 * @category Module
 * @package Rate
 * @author Asmking (Dinh Nguyen) <nguyen.dn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSRateInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Danh sách đánh giá");
        $this->_setDescription("Chức năng dành cho thành viên (public user) quản lý danh sách đánh giá các đối tượng trong VCMS.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        $this->_setDependencies('User');
        parent::__construct();
    }

    public function init()
    {
        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('rates')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id thành viên')
                ->addColumn('type')->setTinyInt(1)->addComment('Loại đánh giá')
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addCreatedAt()
                ->addIndex(array('user_id','type','object_type','object_id'))->unique()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('rate_points')
                ->addColumn('rate_id')->setInt(11)->unsigned()->addComment("Id của đánh giá")
                ->addColumn('value')->setFloat()->notNull()->defaultValue(1)->addComment('Điểm đánh giá, cho phép số âm và số lẻ')
                ->addUpdatedAt()
                ->addIndex('rate_id')->unique()
                ->addForeignKey('rate_id','id','rates')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}

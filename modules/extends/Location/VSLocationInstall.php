<?php
/**
 * Class VSLocationInstall
 * @category Module
 * @package Profile
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSLocationInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Vị trí & Địa điểm");
        $this->_setDescription("Module quản lý khu vực địa lý");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('Admin');
        $this->_setDependencies('Label');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('locations')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addColumn('address')->setVarchar(32)->addComment('Địa chỉ')
                ->addColumn('longitude')->setFloat()->addComment('Toạ độ X')
                ->addColumn('latitude')->setFloat()->addComment('Toạ độ Y')
                ->addColumn('area_id')->setInt(11)->unsigned()
                ->addIndex('address')->fullText()
                ->addIndex(array('longitude','latitude'))
                ->addIndex('area_id')
        ;

        parent::_init();
    }

    public function createData() {
        $virtualModel = VSModel::getInstance()->load('Virtual');
        $virtualModel->add(array(
            'virtuals_name' => "Tỉnh thành & Khu vực",
            'virtuals_intro' => "",
            'virtuals_class' => "area",
            'virtuals_parent_class' => "Label",
            'virtuals_status' => 1
        ),false);
    }
}

<?php
/**
 * Class VSShippingInstall
 * @category Module
 * @package Shipping
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Product 1.4.2
 */

class VSShippingInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Shipping');
        $this->_setDescription('Module quản lý phí ship dành cho quản trị viên VCMS');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies(['Product', 'Location']);
        $this->_setParentClass('Product');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Shipping', 'shipping')->setIcon('truck');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('shippings_areas')->setPrimaryKey('id')->setMediumInt(8)->unsigned()
                ->addColumn('shipping_id')->setInt(11)->unsigned()->addComment('Id shipping (product)')
                ->addColumn('area_id')->setInt(11)->unsigned()->addComment('Id khu vực')
                ->addForeignKey('shipping_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('area_id', 'id', 'location_areas')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex(['shipping_id', 'area_id'],'shipping_area')->unique()
        ;
        parent::_init();
    }

    public function initData()
    {
        $modelVirtual = VSModel::load('Virtual');
        $modelVirtual->add([
            'name'         => 'Shipping',
            'intro'        => 'Quản lý phí ship',
            'class'        => 'Shipping',
            'parent_class' => 'Product',
            'status'       => 1,
        ], false);
    }
}

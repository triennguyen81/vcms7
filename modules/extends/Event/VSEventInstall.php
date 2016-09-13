<?php
/**
 * Class VSSupportonlineInstall
 */

class VSEventInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị sự kiện");
        $this->_setDescription("Module quản lý sự kiện khuyến mãi, giảm giá sản phẩm...");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies('Category');
        parent::__construct();
    }

    public function init()
    {
        $this->addMenu('Quản lý sự kiện', 'event')->setIcon('cart-arrow-down');

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('events')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(255)->addComment('Tên sự kiện')
            ->addColumn('intro')->setText()->addComment('Mô tả, ghi chú')
            ->addColumn('start_day')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian bắt đầu')
            ->addColumn('end_day')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian kết thúc')
            ->addColumn('type')->setInt(2)->addComment('Loại khuyến mãi')            
            ->addColumn('value')->setText()->addComment('Giá trị khuyến mãi')            
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            //table obj-event
            ->addTable('events_objects')
            ->addColumn('event_id')->setInt(11)->notNull()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến event')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến event')
            ->addIndex(array('event_id', 'object_type', 'object_id'))->unique()
            ->addForeignKey('event_id', 'id', 'events')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            //table code 
            ->addTable('codes')
            ->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->addComment('Mã khuyến mãi')
            //codes_objects
            ->addTable('codes_objects')
            ->addColumn('code_id')->setInt(11)->notNull()->unsigned()->addComment('id code')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến code')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến code')
            ->addIndex(array('code_id', 'object_type', 'object_id'))->unique()
            ->addForeignKey('code_id', 'id', 'codes')->fkDelete('CASCADE')->fkUpdate('CASCADE');

        parent::_init();
      
    }
    public function createData()
    {

    }
}
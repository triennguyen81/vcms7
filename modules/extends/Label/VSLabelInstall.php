<?php
/**
 * Class VSLabelInstall
 */

class VSLabelInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Nhãn cấu trúc");
        $this->_setDescription("Chức năng tương tự như category nhưng tinh giản dữ liệu. Thường dành cho các hệ thống quản lý nội bộ.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        //$this->addMenu('Danh mục', 'category')->setIcon('bars');
        // Adding settings

        /**
         * Label schema.
         */
        $this->_installerData->setVersion("1.0")
            ->addTable('labels')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Danh mục')
            ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
            ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa Danh mục')
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Danh mục')
            ->addColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
            ->addStatus()
            ->addIndex(array('parent_id', 'left', 'right'))
            ->addIndex('title')->fullText()
        /**
         * Label & Object relation ship. Just using for many to many relationship
         */
            ->addTable('labels_objects')
            ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
            ->addColumn('labels_id')->setInt(11)->unsigned()->addComment('Id nhãn')
            ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
            ->addForeignKey('labels_id', 'id', 'labels')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData() {

    }
}

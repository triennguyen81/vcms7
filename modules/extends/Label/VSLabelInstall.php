<?php
/**
 * Class VSLabelInstall
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Label 1.0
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
        $this->_setTitle('Nhãn cấu trúc');
        $this->_setDescription('Chức năng tương tự như category nhưng tinh giản dữ liệu. Thường dành cho các hệ thống quản lý nội bộ.');
        $this->_setClass($this);
        $this->_setVersion('1.0.1'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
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
        $this->_installerData->addVersion('1.0')
            ->addTable('labels')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Nhãn')
            ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Nhãn trái')
            ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Nhãn phải')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa Nhãn')
            ->addColumn('title')->setVarchar(128)->notNull()->defaultValue('')->addComment('Tiêu đề Nhãn')
            ->addColumn('intro')->setVarchar(1024)->addComment('Intro Nhãn')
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
        ->addVersion('1.0.1')
            ->addTable('labels_objects')
                ->renameColumn('labels_id','label_id')->setInt(11)->unsigned()->addComment('Id nhãn')
                ->renameColumn('item_id','object_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}

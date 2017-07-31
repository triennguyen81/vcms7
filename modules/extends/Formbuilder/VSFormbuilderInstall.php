<?php
/**
 * Class VSFormbuilderInstall
 * @category Module
 * @package Formbuilder
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */

class VSFormbuilderInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Form builder");
        $this->_setDescription("Module quản lý tạo form.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.4.1"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Bộ lọc', 'formbuilder')->setIcon('formbuilder')
            ->addMenu('Nhóm thuộc tính', 'formbuilder/group')->setIcon('list-alt')
            ->addMenu('Danh sách', 'formbuilder/index')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('forms')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addColumn('title')->setVarchar(64)->addComment("Tiêu đề")
                ->addColumn('key')->setVarchar(64)->addComment("Khoá bộ lộc")
                ->addColumn('action')->setVarchar(64)->addComment("Khoá bộ lộc")
                ->addColumn('fid')->setVarchar(64)->addComment("Khoá bộ lộc")
                ->addColumn('fname')->setVarchar(64)->addComment("Khoá bộ lộc")
                ->addColumn('method')->setTinyInt(1)->addComment("Phương thức submit post|get")
                ->addIndex('key')->unique()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('form_attributes')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(64)->addComment("Tên thuộc tính")
                ->addColumn('value')->setVarchar(128)->addComent("Giá trị thuộc tính")
            ->addTable('form_inputs')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('type')->setTinyInt(3)->unsigned()->addComment("Kiểu input")
                ->addColumn('title')->setVarchar(64)->addComment("Tiêu đề")
                ->addColumn('placeholder')->setVarchar(64)->addComment("Nội dung hiển thị trong input")
                ->addColumn('help')->setVarchar(64)->addComment("Nội dung hướng dẫn dưới input")
                ->addColumn('value')->setVarchar(10)->addComment("Giá trị")
                ->addColumn('order')->setSmallInt(5)->addColumn("Thứ tự")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('forms_inputs')
                ->addColumn('form_id')->setTinyInt(3)->unsigned()->addComment("Id nhóm")
                ->addColumn('input_id')->setSmallInt(5)->unsigned()->addComment("Id formbuilder")
                ->addIndex('form_id')
                ->addIndex('input_id')
                ->addForeignKey('form_id', 'id', 'forms')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('input_id', 'id', 'form_inputs')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function createData()
    {
    }
}

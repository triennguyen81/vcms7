<?php
/**
 * Class VSModuleInstall
 */

class VSFileInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị file");
        $this->_setDescription("Module quản lý tất cả file and folder trong VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Category');
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản lý file', 'file')->setIcon('file')
            ->addMenu('Thư mục gốc', 'file/index')->setIcon('folder')
            ->addMenu('Loại file', 'file/types')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('file_types')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(50)->addComment('Tên loại file')
            ->addColumn('icon')->setVarchar(100)->addComment('Icon loại file')
            ->addColumn('extension')->setVarchar(20)->addComment('Phần đuôi mở rộng của file')
            ->addColumn('mime_type')->setVarchar(100)->addComment('Loại nội dung của file')
            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự loại file')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng loại file (Bật | Tắt)')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex('extension')->unique()
            ->addIndex('mime_type')
            ->addTable('files')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(255)->addComment('Tên file, không tính phần mở rộng')->notNull()
            ->addColumn('extension')->setVarchar(20)->addComment('Phần đuôi mở rộng của file')->notNull()
            ->addColumn('size')->setInt(11)->unsigned()->notNull()->addComment('Dung lượng của file')
            ->addColumn('categories_id')->setInt(11)->unsigned()->addComment('Id của Danh mục')->notNull()
            ->addColumn('types_id')->setInt(11)->unsigned()->notNull()->defaultValue(0)
            ->addColumn('real_folder')->setDate()->notNull()->addComment('Thư mục thực chứa file')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex('name')->unique()
            ->addIndex(array('categories_id', 'types_id'))
            ->addForeignKey('types_id', 'id', 'file_types')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addTable('file_modules')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('files_id')->setInt(11)->unsigned()
            ->addColumn('table_name')->setVarchar(32)->notNull()->addComment('Tên bảng của module sử dụng file')
            ->addColumn('table_id')->setInt(11)->unsigned()->notNull()->addComment('ID của table sử dụng file')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('files_id', 'table_name', 'table_id'))->unique()
            ->addForeignKey('files_id', 'id', 'files')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        //->addForeignKey('categories_id', 'id', 'categories')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
        // ->addForeignKey('test3_id','id','test3')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
        // Just sample functions
        // ->setVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        // ->setVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->setVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->setVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
    }
}

<?php
/**
 * Class VSFileInstall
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
        $this->_setTitle("File");
        $this->_setDescription("Chức năng quản lý file & folder trong VCMS");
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
            ->addColumn('mime_type')->setVarchar(255)->addComment('Loại nội dung của file')
            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự loại file')
            ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng loại file (Bật | Tắt)')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex('extension')->unique()
            ->addIndex('mime_type')
            ->addTable('files')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('name')->setVarchar(255)->addComment('Tên file, không tính phần mở rộng')->notNull()
            ->addColumn('extension')->setVarchar(20)->addComment('Phần đuôi mở rộng của file')->notNull()
            ->addColumn('size')->setInt(11)->unsigned()->notNull()->addComment('Dung lượng của file')
            ->addColumn('categories_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Danh mục')
            ->addColumn('types_id')->setInt(11)->unsigned()->notNull()
            ->addColumn('real_folder')->setDate()->notNull()->addComment('Thư mục thực chứa file')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('name', 'categories_id', 'types_id'))
            ->addForeignKey('types_id', 'id', 'file_types')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addTable('file_data')
            ->addColumn('files_id')->setInt(11)->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng sử dụng file')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng sử dụng file')
            ->addColumn('order')->setInt(10)->defaultValue(1)
            ->addColumn('representative')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('File đại diện')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề của đối tượng sử dụng file')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả của đối tượng sử dụng file')
            ->addColumn('alt')->setVarchar(255)->addComment('Nội dung thay thế của đối tượng sử dụng file')
            ->addColumn('url')->setVarchar(255)->addComment('Url liên kết đến đối tượng sử dụng file')
            ->addIndex(array('files_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('files_id', 'id', 'files')->fkDelete('CASCADE')->fkUpdate('CASCADE');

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

    public function createData()
    {
        $fileModel = VSFileType::getInstance();

        $fileModel->add(
            array(
                'file_types_name'      => 'Image jpg',
                'file_types_icon'      => 'fa-file-image-o',
                'file_types_extension' => 'jpg',
                'file_types_mime_type' => 'image/jpeg',
                'file_types_order'     => 1,
            )
        );
        $fileModel->add(
            array(
                'file_types_name'      => 'Image png',
                'file_types_icon'      => 'fa-file-image-o',
                'file_types_extension' => 'png',
                'file_types_mime_type' => 'image/png',
                'file_types_order'     => 2,
            )
        );
        $fileModel->add(
            array(
                'file_types_name'      => 'Image gif',
                'file_types_icon'      => 'fa-file-image-o',
                'file_types_extension' => 'gif',
                'file_types_mime_type' => 'image/gif',
                'file_types_order'     => 3,
            )
        );
    }
}

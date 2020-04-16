<?php
/**
 * Class VSFileInstall
 * @category Module
 * @package File
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 2.0.7
 * @since VCMS 7.0, File 1.0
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
        $this->_setTitle('File');
        $this->_setDescription('Chức năng quản lý file & folder trong VCMS');
        $this->_setClass($this);
        $this->_setVersion('2.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies(['Admin', 'Category']);
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản lý file', 'file')->setIcon('file')
            ->addMenu('Thư mục gốc', 'file/index')->setIcon('folder')
            ->addMenu('Loại file', 'file/type')->setIcon('list')
            ->addMenu('Cấu hình', 'setting/file')->setIcon('gear');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
        /**
         * Table handle file type
         */
            ->addTable('file_types')->setPrimaryKey('id')->setInt()->unsigned()
            ->addColumn('name')->setVarchar(50)->addComment('Tên loại file')
            ->addColumn('icon')->setVarchar(100)->addComment('Icon loại file')
            ->addColumn('extension')->setVarchar(20)->addComment('Phần đuôi mở rộng của file')
            ->addColumn('mime_type')->setVarchar(255)->addComment('Loại nội dung của file')
            ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự loại file') // Drop in version 1.1
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('extension')->unique()
            ->addIndex('mime_type')
        /**
         * Table store files
         */
            ->addTable('files')->setPrimaryKey('id')->setInt()->unsigned()
            ->addColumn('name')->setVarchar(255)->addComment('Tên file thật, không tính phần mở rộng')->notNull()
            ->addColumn('extension')->setVarchar(20)->addComment('Phần đuôi mở rộng của file')->notNull()
            ->addColumn('size')->setInt()->unsigned()->notNull()->addComment('Dung lượng của file')
            ->addColumn('categories_id')->setInt()->unsigned()->notNull()->addComment('Id của Danh mục')
            ->addColumn('types_id')->setInt()->unsigned()->notNull()
            ->addColumn('real_folder')->setDate()->notNull()->addComment('Thư mục thực chứa file')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(['name', 'categories_id', 'types_id'])
            ->addForeignKey('types_id', 'id', 'file_types')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
        /**
         * Table store info linked file with objects
         */
            ->addTable('file_data')
            ->addColumn('files_id')->setInt()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng sử dụng file')
            ->addColumn('item_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng sử dụng file')
            ->addColumn('order')->setInt(10)->defaultValue(1)
            ->addColumn('representative')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('File đại diện')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề của đối tượng sử dụng file')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả của đối tượng sử dụng file')
            ->addColumn('alt')->setVarchar(255)->addComment('Nội dung thay thế của đối tượng sử dụng file')
            ->addColumn('url')->setVarchar(255)->addComment('Url khi click vào file')
            ->addIndex(['files_id', 'object_type', 'item_id'])->unique()
            ->addForeignKey('files_id', 'id', 'files')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Version 2.0
         * In this version, folder won't use categories table anymore to avoid language root
         * Add sharing folder and file data schema
         */
            ->addVersion('2.0')
        /**
         * File types
         */
            ->addTable('file_types')
            ->dropColumn('order') // No need, just sort by name
            ->addColumn('object')->setVarchar(32)->notNull()->defaultValue('Object')->addComment('Class vận hành')
            ->addColumn('upload_type')->setTinyInt(1)->unsigned()->defaultValue(0)->addComment('Kiểu cho phép upload: None,Admin,Both')
            ->addIndex('name')->fullText()
            ->addIndex('upload_type')
        /**
         * Folders
         */
            ->addTable('file_folders')->setPrimaryKey('id')->setInt()->unsigned()
            ->addColumn('parent_id')->setInt()->unsigned()->notNull()->addComment('Id cha của folder')
            ->addColumn('left')->setInt()->unsigned()->notNull()->addComment('Folder trái')
            ->addColumn('right')->setInt()->unsigned()->notNull()->addComment('Folder phải')
            ->addColumn('key')->setVarchar(32)->addComment('Khóa folder')
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên folder')
            ->addColumn('description')->setVarchar(512)->addComment('Mô tả folder')
            ->addColumn('owner_id')->setInt()->notNull()->defaultValue(0)->addComment('Id người sở hữu')
            ->addColumn('is_deleted')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Đánh dấu folder bị xoá')
            ->addColumn('share_type')->setTinyInt(1)->notNull()->defaultValue(2)->addComment('Kiểu chia sẻ: 0-Private|1-Specific group or User|2-Public')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex(['parent_id', 'left', 'right'])
            ->addIndex(['key'])
            ->addIndex(['title', 'description'])->fullText()
            ->addIndex('owner_id')
            ->addIndex('is_deleted')
            ->addIndex('share_type')
        // ->addForeignKey('owner_id', 'id', 'admin')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
            ->copyTable('categories', 'file_folders', ['owner_id', 'is_deleted', 'share_type'])
        /**
         * Files
         */
            ->addTable('files')
        // For modifying to new version
            ->dropColumn('real_folder') // No need, just determine from created time
            ->renameColumn('categories_id', 'folder_id')->setInt()->unsigned()->notNull()->addComment('Id Folder')
            ->addForeignKey('folder_id', 'id', 'file_folders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->renameColumn('types_id', 'type_id')->setInt()->unsigned()->notNull()->addComment('Id loại file')
            ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tiêu đề file')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả file')
            ->addColumn('owner_id')->setInt()->notNull()->defaultValue(0)->addComment('Id người sở hữu')
            ->addColumn('share_type')->setTinyInt(1)->notNull()->defaultValue(2)->addComment('Kiểu chia sẻ: 0-Private|1-Specific group or User|2-Public')
            ->addColumn('is_deleted')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Đánh dấu file bị xoá')
            ->addIndex(['name', 'title', 'description'])->fullText()
            ->addIndex('owner_id')
            ->addIndex('share_type')
            ->addIndex('is_deleted')
        // ->addForeignKey('owner_id', 'id', 'admin')->fkDelete('RESTRICT')->fkUpdate('CASCADE')
        /**
         * File data
         */
            ->addTable('file_data')
                ->renameColumn('files_id', 'file_id')->setInt()->unsigned()->addComment('Id file')
                ->renameColumn('item_id', 'object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng sử dụng file')
                ->renameColumn('representative', 'featured')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('File đại diện')
                ->addColumn('group')->setVarchar(32)->notNull()->addComment('Nhóm đối tượng file')
                ->update('file_data', ['featured' => 0], ['featured' => 1])
                ->update('file_data', ['featured' => 1], ['featured' => 2])
                ->update('file_data', ['group' => '\'image\''])
        /**
         * File sharing
         */
            ->addTable('file_shares')
            ->addColumn('file_id')->setInt()->unsigned()->addComment('Id file')
            ->addColumn('user_id')->setInt()->unsigned()->addComment('Id người chia sẻ')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng sử dụng file')
            ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng sử dụng file')
            ->addColumn('edit')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Quyền chỉnh sửa')
            ->addColumn('delete')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Quyền xoá')
            ->addColumn('comment')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền bình luận')
            ->addColumn('download')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền tải về')
            ->addCreatedAt()->addUpdatedAt()
            ->addIndex('file_id')
            ->addIndex(['object_type', 'object_id'])
            ->addForeignKey('file_id', 'id', 'files')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Folder sharing
         */
            ->addTable('file_folder_shares')
            ->addColumn('folder_id')->setInt()->unsigned()->addComment('Id folder')
            ->addColumn('user_id')->setInt()->unsigned()->addComment('Id người chia sẻ')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng sử dụng file')
            ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng sử dụng file')
            ->addColumn('edit')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Quyền chỉnh sửa')
            ->addColumn('delete')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Quyền xoá')
            ->addColumn('comment')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền bình luận')
            ->addColumn('download')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền tải về')
            ->addColumn('upload')->setTinyInt(1)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền tải lên')
            ->addCreatedAt()->addUpdatedAt()
            ->addForeignKey('folder_id', 'id', 'file_folders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Version 2.0.1
         * Change file data url to link to avoid magic method of getURL
         */
            ->addVersion('2.0.1')
            ->addTable('file_data')
            ->renameColumn('url', 'link')->setVarchar(255)->addComment('Url khi click vào file')
            ->addVersion('2.0.2')
            ->addTable('file_data')->setPrimaryKey('id')->setBigInt(0)->unsigned()
            ->addIndex(['file_id', 'object_type', 'object_id', 'group'])->unique()
            ->addVersion('2.0.3')
            ->addTable('files')
            ->addColumn('downloaded')->setInt()->unsigned()->notNull()->defaultValue(0)->addComment('Số lượt tải')
            ->addTable('file_data')
            ->addColumn('downloaded')->setInt()->unsigned()->notNull()->defaultValue(0)->addComment('Số lượt tải')
            ->addVersion('2.0.4')
            ->addTable('file_data')
            ->addIndex(['object_type', 'object_id', 'featured'])
            ->addVersion('2.0.5')
            ->addTable('file_data')
            ->dropIndex(['files_id', 'object_type', 'item_id'])
            ->addVersion('2.0.6')
            ->addTable('file_data')
            ->addColumn('is_approved')->setTinyInt(1)->unsigned()->defaultValue(1)->addComment('Trạng thái chờ duyệt')
            ->addVersion('2.0.7')
            ->addTable('file_data')
            ->addColumn('visible')->setTinyInt(1)->unsigned()->defaultValue(1)->addComment('Hiển thị')
            ->addVersion('2.1')
                ->addTable('files')
                    ->addColumn('storage_type')->setTinyInt()->unsigned()->defaultValue(0)->addComment('Loại lưu trữ: 0-Local|1-Google Cloud')
                ->addTable('user_folders')->setPrimaryKey('id')->setInt()->unsigned()
                    ->addColumn('user_id')->setInt()->unsigned()->notNull()->addComment('Id user')
                    ->addColumn('folder_id')->setInt()->unsigned()->notNull()->addComment('Id folder')
                    ->addForeignKey('folder_id', 'id', 'file_folders')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addVersion('2.2')
                ->addTable('file_url')->setPrimaryKey('id')->setInt()->unsigned()
                    ->addColumn('file_id')->setInt()->unsigned()->addComment('Id file')
                    ->addColumn('url')->setVarchar(1024)->notNull()->addComment('URL file')
                ->addIndex('file_id')->unique()

        ;
        parent::_init();
    }

    public function initData()
    {
        VSSetting::s('file_default_thumbnail_url', 'themes/global/img/no-image-available.gif');

        $modelFile = VSFileType::getInstance();

        $modelFile->add(
            array(
                'name' => 'Image jpeg',
                'icon' => 'fa-file-image-o',
                'extension' => 'jpeg',
                'mime_type' => 'image/jpeg',
                'object' => 'Image',
                'order' => 1,
            )
        );

        $modelFile->add(
            array(
                'name' => 'Image jpg',
                'icon' => 'fa-file-image-o',
                'extension' => 'jpg',
                'mime_type' => 'image/jpeg',
                'object' => 'Image',
                'order' => 1,
            )
        );
        $modelFile->add(
            array(
                'name' => 'Image png',
                'icon' => 'fa-file-image-o',
                'extension' => 'png',
                'mime_type' => 'image/png',
                'object' => 'Image',
                'order' => 2,
            )
        );
        $modelFile->add(
            array(
                'name' => 'Image gif',
                'icon' => 'fa-file-image-o',
                'extension' => 'gif',
                'mime_type' => 'image/gif',
                'object' => 'Image',
                'order' => 3,
            )
        );
    }
}

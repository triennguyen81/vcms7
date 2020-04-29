<?php
/**
 * Class VSAttributeInstall
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.2, Attribute 1.0
 */

class VSAttributeInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Thuộc tính đối tượng');
        $this->_setDescription('Module quản lý Thuộc tính dành cho quản trị viên VCMS');
        $this->_setClass($this);
        $this->_setVersion('1.0.4'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thuộc tính', 'attribute')->setIcon('pagelines')
            ->addMenu('Nhóm thuộc tính', 'attribute/group')->setIcon('th-list')
            ->addMenu('Danh sách', 'attribute/all')->setIcon('pagelines');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
        /**
         * Table store attribute data.
         */
            ->addTable('attributes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên thuộc tính')
                ->addColumn('public_title')->setVarchar(128)->addComment('Tên thuộc tính hiển thị trong trang public')
                ->addColumn('key')->setVarchar(64)->addComment('Khóa xác định thuộc tính')
                ->addColumn('intro')->setVarchar(255)->addComment('Mô tả thuộc tính')
                ->addColumn('type')->setTinyInt(3)->defaultValue(1)->addComment('Kiểu thuộc tính')
                ->addColumn('item_type')->setTinyInt(1)->defaultValue(0)->addComment('Giá trị chọn một hay nhiều')
                ->addColumn('order')->setInt()->defaultValue(0)->addComment('Thứ tự thuộc tính, sắp xếp theo thứ tự giảm dần')
                ->addColumn('apply_filter')->setTinyInt(1)->unsigned()->defaultValue(0)->addComment('Có áp dụng filter hay không')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addIndex('key')
        /**
         * Table store option or value of an attribute.
         */
            ->addTable('attribute_items')->setPrimaryKey('id')->setInt()->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên item thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị của item thuộc tính')
            ->addColumn('order')->setInt()->defaultValue(0)->addComment('Thứ tự item thuộc tính, sắp xếp theo thứ tự giảm dần')
            ->addColumn('attribute_id')->setInt()->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addIndex('attribute_id')
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store attribute groups data.
         */
            ->addTable('attribute_groups')->setPrimaryKey('id')->setInt()->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên nhóm thuộc tính')
            ->addColumn('parent_id')->setInt()->unsigned()->notNull()->defaultValue(0)->addComment('ID của nhóm cha')
            ->addColumn('key')->setVarchar(64)->addComment('Khóa xác định nhóm')
            ->addColumn('order')->setInt()->defaultValue(0)->addComment('Thứ tự nhóm thuộc tính, số lớn nhất nằm trên cùng và có trạng thái là nhóm mặc định')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
        /**
         * Table store relationship between attribute & group.
         */
            ->addTable('attributes_groups')
            ->addColumn('group_id')->setInt()->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addColumn('attribute_id')->setInt()->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addColumn('order')->setInt()->defaultValue(0)->addComment('Thứ tự thuộc tính trong 1 nhóm, sắp xếp theo thứ tự giảm dần')
            ->addIndex(['attribute_id', 'group_id'])->unique()
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('group_id', 'id', 'attribute_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store relation ship between group & an object.
         * This mean if an object selected an attribute set, data will be store here.
         */
            ->addTable('attribute_groups_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('group_id')->setInt()->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addIndex(['object_type', 'object_id', 'group_id'])->unique()
            ->addForeignKey('group_id', 'id', 'attribute_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store simple values of an object.
         */
            ->addTable('attributes_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('attribute_id')->setInt()->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị thuộc tính liên kết với đối tượng')
            ->addIndex(['object_type', 'object_id', 'attribute_id'])->unique()
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        //     ->addTable('attributes_objects_text')
        //     ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến item của thuộc tính')
        //     ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến item thuộc tính')
        //     ->addColumn('item_id')->setInt()->unsigned()->notNull()->addComment('Id của item thuộc tính')
        //     ->addColumn('value')->setText()->addComment('Giá trị của đối tượng liên kết đến item thuộc tính')
        //     ->addIndex(['object_type', 'object_id', 'item_id'])->unique()
        //     ->addForeignKey('item_id', 'id', 'attribute_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            //
            // ->addTable('attributes_objects')
            // ->addColumn('attribute_id')->setInt()->notNull()->unsigned()
            // ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến thuộc tính')
            // ->addColumn('object_id')->setInt()->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến thuộc tính')
            // ->addColumn('required')->setTinyInt(1)->defaultValue(1)->addComment('1: bắt buộc phải có dữ liệu liên kết | 0: không bắt buộc')
            // ->addIndex(['attribute_id', 'object_type', 'item_id'])->unique()
            // ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('attributes')
                ->addColumn('help')->setVarchar(255)->addComment('Nội dung hướng dẫn')
        ->addVersion('1.0.2')
            ->addTable('attributes_objects')
                ->dropIndex('object_type_object_id_attribute_id')
        ->addVersion('1.0.3')
            ->addTable('attributes_objects')
                ->setPrimaryKey('id')->setInt()->unsigned()
        ->addVersion('1.0.4')
            ->addTable('attributes')
                // For displaying something like attribute unit, e.g hours
                ->addColumn('suffix')->setVarchar(32)->addComment('Hậu tố')
                // Some attribute is just for background process
                ->addColumn('hidden')->setTinyInt()->notNull()->defaultValue(0)->addComment('Thuộc tính ẩn')
        ;

        parent::_init();
    }

    public function initData()
    {
        $langModel = VSLanguageBackend::getInstance();
        $langModel->t('attribute_type_text', 'Văn bản');
        $langModel->t('attribute_type_textarea', 'Đoạn văn bản');
        $langModel->t('attribute_type_rte', 'Nội dung HTML');
        $langModel->t('attribute_type_boolean', 'Có/Không?');
        $langModel->t('attribute_type_list', 'Danh sách');
        $langModel->t('attribute_type_color', 'Màu sắc');
        $langModel->t('attribute_type_image', 'Hình ảnh');
        $langModel->t('attribute_type_image_label', 'Nhãn hình ảnh');
        $langModel->t('attribute_type_doc', 'Tài liệu');
        $langModel->t('attribute_type_video', 'Video');
    }
}

<?php
/**
 * Class VSAttributeInstall
 * @category Module
 * @package Attribute
 * @author asmking <nguyen.nd@vietsol.net>
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.1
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
        $this->_setTitle("Quản trị Thuộc tính");
        $this->_setDescription("Module quản lý Thuộc tính dành cho quản trị viên VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.2"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Language');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Thuộc tính', 'attribute')->setIcon('product-hunt')
            ->addMenu('Nhóm thuộc tính', 'attribute/group')->setIcon('angle-right')
            ->addMenu('Danh sách', 'attribute/index')->setIcon('angle-right');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        /**
         * Table store attribute data.
         */
            ->addTable('attributes')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên thuộc tính')
            ->addColumn('key')->setVarchar(128)->addComment('Khóa xác định thuộc tính')
            ->addColumn('intro')->setText()->addComment('Mô tả thuộc tính')
            ->addColumn('type')->setTinyInt(3)->defaultValue(1)->addComment('Kiểu thuộc tính')
        // ->addColumn('lang')->setVarchar(8)->notNull()->addComment('Mã Ngôn ngữ')
        // ->addColumn('order')->setInt(11)->defaultValue(0)->addComment('Thứ tự thuộc tính, sắp xếp theo thứ tự giảm dần')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()
            ->addIndex('key')->unique()
            ->addIndex('lang')
            ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        /**
         * Table store option or value of an attribute.
         */
            ->addTable('attribute_items')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên item thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị của item thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addIndex('attribute_id')
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store attribute groups data.
         */
            ->addTable('attribute_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên nhóm thuộc tính')
            ->addColumn('lang')->setVarchar(8)->notNull()->addComment('Mã Ngôn ngữ')
            ->addColumn('order')->setInt(11)->defaultValue(0)->addComment('Thứ tự nhóm thuộc tính, số lớn nhất nằm trên cùng và có trạng thái là nhóm mặc định')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('lang')
            ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store relationship between attribute & group.
         */
            ->addTable('attributes_groups_data')
            ->addColumn('group_id')->setInt(11)->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addColumn('order')->setInt(11)->defaultValue(0)->addComment('Thứ tự thuộc tính trong 1 nhóm, sắp xếp theo thứ tự giảm dần')
            ->addIndex(array('attribute_id', 'group_id'))->unique()
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('group_id', 'id', 'attribute_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store relation ship between group & an object.
         * This mean if an object selected an attribute set, data will be store here.
         */
            ->addTable('attributes_groups_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('group_id')->setInt(11)->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addIndex(array('object_type', 'object_id', 'group_id'))->unique()
            ->addForeignKey('group_id', 'id', 'attribute_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store simple values of an object.
         */
            ->addTable('attributes_values_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị thuộc tính liên kết với đối tượng')
            ->addIndex(array('object_type', 'object_id', 'attribute_id'))->unique()
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attributes_items_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến item của thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến item thuộc tính')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('Id của item thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị của đối tượng liên kết đến item thuộc tính')
            ->addIndex(array('object_type', 'object_id', 'item_id'))->unique()
            ->addForeignKey('item_id', 'id', 'attribute_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->setVersion('1.1')
            ->addTable('attributes')
            ->addColumn('item_type')->setTinyInt(1)->defaultValue(0)->addComment('Kiểu dữ liệu của giá trị')
            ->addTable('attribute_groups')
            ->addColumn('parent_id')->setInt(11)->unsigned()->defaultValue(0)->addComment('ID của nhóm cha')
            ->addTable('attribute_items')
            ->addColumn('order')->setInt(11)->defaultValue(0)->addComment('Thứ tự item thuộc tính, sắp xếp theo thứ tự giảm dần')
            ->addTable('attributes_objects')
            ->addColumn('attribute_id')->setInt(11)->notNull()->unsigned()
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến thuộc tính')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến thuộc tính')
            ->addColumn('required')->setTinyInt(1)->defaultValue(1)->addComment('1: bắt buộc phải có dữ liệu liên kết | 0: không bắt buộc')
            ->addIndex(array('attribute_id', 'object_type', 'item_id'))->unique()
            ->addForeignKey('attribute_id', 'id', 'attributes')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->setVersion('1.2')
            ->addTable('attributes')
            ->addColumn('title_public')->setVarchar(128)->addComment('Tên thuộc tính hiển thị trong trang public')
            ->dropColumn('order')->dropColumn('lang')
            ->addTable('attribute_groups')
            ->dropColumn('order')->dropColumn('lang')
        ;

        parent::_init();
    }

    public function createData()
    {
        $langModel = VSLanguageBackend::getInstance();
        $langModel->t('attribute_type_text', 'Văn bản');
        $langModel->t('attribute_type_textarea', 'Đoạn văn bản');
        $langModel->t('attribute_type_rte', 'Nội dung HTML');
        $langModel->t('attribute_type_boolean', 'Có/Không?');
        $langModel->t('attribute_type_checkbox', 'Danh sách chọn nhiều');
        $langModel->t('attribute_type_color', 'Màu sắc');
        $langModel->t('attribute_type_image', 'Hình ảnh');
        $langModel->t('attribute_type_image_label', 'Nhãn hình ảnh');
        $langModel->t('attribute_type_doc', 'Tài liệu');
        $langModel->t('attribute_type_video', 'Video');
    }
}

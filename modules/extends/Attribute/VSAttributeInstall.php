<?php
/**
 * Class VSProductInstall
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
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        $this->_setDependencies('Product', 'Label');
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
            ->addTable('attributes')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên thuộc tính')
            ->addColumn('intro')->setText()->addComment('Mô tả thuộc tính')
            ->addColumn('type')->setTinyInt(3)->defaultValue(1)->addComment('Kiểu thuộc tính')
            ->addColumn('value')->setText()->addComment('Giá trị thuộc tính')
            ->addColumn('lang')->setVarchar(8)->notNull()->addComment('Mã Ngôn ngữ')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()
            ->addIndex('lang')
            ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attribute_items')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên item thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addIndex('attribute_id')
            ->addForeignKey('attribute_id', 'id', 'attribute')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attribute_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên nhóm thuộc tính')
            ->addColumn('lang')->setVarchar(8)->notNull()->addComment('Mã Ngôn ngữ')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('lang')
            ->addForeignKey('lang', 'code', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attributes_groups_data')
            ->addColumn('group_id')->setInt(11)->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addIndex(array('attribute_id', 'group_id'))->unique()
            ->addForeignKey('attribute_id', 'id', 'attribute')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addForeignKey('group_id', 'id', 'attribute_group')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attributes_groups_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến nhóm thuộc tính')
            ->addColumn('group_id')->setInt(11)->unsigned()->notNull()->addComment('Id nhóm thuộc tính')
            ->addIndex(array('object_type', 'object_id', 'group_id'))->unique()
            ->addForeignKey('group_id', 'id', 'attribute_group')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attributes_values_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến giá trị thuộc tính')
            ->addColumn('attribute_id')->setInt(11)->unsigned()->notNull()->addComment('Id thuộc tính')
            ->addColumn('value')->setText()->addComment('Nội dung thuộc tính liên kết với đối tượng')
            ->addIndex(array('object_type', 'object_id', 'attribute_id'))->unique()
            ->addForeignKey('attribute_id', 'id', 'attribute')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->addTable('attributes_items_objects')
            ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng liên kết đến item của thuộc tính')
            ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID của đối tượng liên kết đến item thuộc tính')
            ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('Id của item thuộc tính');
            ->addIndex(array('object_type', 'object_id', 'item_id'))->unique()
            ->addForeignKey('item_id', 'id', 'attribute_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        parent::_init();
    }

    public function createData()
    {
        /*$helperModel = VSModel::getInstance()->load('Helper');
        $langId      = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $attributeTypes = array(
            array(
                'attribute_type_title' => 'Textbox',
            ),
            array(
                'attribute_type_title' => 'Textarea',
            ),
            array(
                'attribute_type_title' => 'WYSIWYG',
            ),
            array(
                'attribute_type_title' => 'Listbox',
            ),
            array(
                'attribute_type_title' => 'Combobox',
            ),
            array(
                'attribute_type_title' => 'Radio',
            ),
            array(
                'attribute_type_title' => 'Checkbox',
            ),

        );

        foreach ($attributeTypes as $data) {
            if (!$attributeType->add($data)) {
                throw new Exception("Có lỗi xảy ra trong quá trình tạo data");
            }
        }

        return true;*/
    }
}

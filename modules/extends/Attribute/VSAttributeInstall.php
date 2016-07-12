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
            ->addTable('attribute')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên thuộc tính')
            ->addColumn('intro')->setText()->addComment('Mô tả thuộc tính')
            ->addColumn('id_type')->setInt(10)->defaultValue(0)->addComment('Kiểu thuộc tính')
            ->addColumn('value_default')->setText()->addComment('Giá trị thuộc tính')
            ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex('title')->fullText()

            ->addTable('attribute_type')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên loại thuộc tính')

            ->addTable('attribute_item')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên item thuộc tính')
            ->addColumn('id_attribute')->setVarchar(128)->notNull()->addComment('Id thuộc tính')

            ->addTable('attribute_group')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên nhóm thuộc tính')
            ->addStatus()->addCreatedAt()->addUpdatedAt()

            ->addTable('attribute_group_data')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('id_group')->setVarchar(128)->notNull()->addComment('Id nhóm thuộc tính')
            ->addColumn('id_attribute')->setInt(11)->notNull()->addComment('Id thuộc tính')

            ->addTable('attribute_product_group')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('id_product')->setInt(11)->notNull()->addComment('Id Sản phẩm')
            ->addColumn('id_group')->setInt(11)->notNull()->addComment('Id nhóm thuộc tính')

            ->addTable('attribute_product_value')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('id_product')->setInt(11)->notNull()->addComment('Id Sản phẩm')
            ->addColumn('id_attribute')->setInt(11)->notNull()->addComment('Id thuộc tính')
            ->addColumn('value')->setText()->addComment('Nội dung sản phẩm')

            ->addTable('attribute_product_item')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('id_product')->setVarchar(128)->notNull()->addComment('Id Sản phẩm')
            ->addColumn('id_item')->setInt(11)->notNull()->addComment('Id thuộc tính');


        parent::_init();
    }

    public function createData()
    {
        $attributeType  = VSAttributeType::getInstance();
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

        return true;
    }
}

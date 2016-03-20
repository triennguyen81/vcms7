<?php
/**
 * Class VSCategoryInstall
 */

class VSCategoryInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Danh mục");
        $this->_setDescription("Module quản lý Danh mục dành cho quản trị viên VCMS");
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

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('categories')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Danh mục')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa Danh mục')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Danh mục')
                ->addColumn('slug')->setVarchar(128)->notNull()->addComment('Slug Danh mục')
                ->addColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
                ->addColumn('title_tag')->setVarchar(128)->addComment('Tag tiêu đề Danh mục')
                ->addColumn('keyword')->setVarchar(128)->addComment('Từ khóa Danh mục')
                ->addColumn('description')->setVarchar(128)->addComment('Mô tả Danh mục')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('parent_id', 'left', 'right', 'slug'))
                ->addIndex('title')->fullText()
        //Data
            ->addTable('category_data')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('categories_id')->setInt(11)->unsigned()->notNull()->addComment('Id của Danh mục')
                ->addColumn('content')->setText()->addComment('Nội dung Danh mục')
                ->addColumn('image')->setText()->addComment('Hình ảnh Danh mục')
                ->addColumn('image_title')->setVarchar(128)->addComment('Tiêu đề Hình ảnh Danh mục')
                ->addColumn('image_description')->setVarchar(255)->addComment('Mô tả Hình ảnh Danh mục')
                ->addColumn('image_alt')->setVarchar(128)->addComment('Alt Hình ảnh Danh mục')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('categories_objects')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('categories_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }
}

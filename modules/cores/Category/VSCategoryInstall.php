<?php
/**
 * Class VSCategoryInstall
 * @category Module
 * @package Category
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.0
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
        $this->_setTitle('Danh mục');
        $this->_setDescription('Chức năng quản lý tất cả Danh mục cây nhị phân cho nhiều module khác có sử dụng danh mục.');
        $this->_setClass($this);
        $this->_setVersion('1.0.4'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        //$this->addMenu('Danh mục', 'category')->setIcon('bars');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('categories')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Danh mục')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa Danh mục')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Danh mục')
                ->addColumn('slug')->setVarchar(128)->notNull()->defaultValue('')->addComment('Slug Danh mục')
                ->addColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
                ->addColumn('title_tag')->setVarchar(255)->addComment('Tag tiêu đề Danh mục')
                ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa Danh mục')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả Danh mục')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('parent_id', 'left', 'right', 'slug'))
                ->addIndex(array('key'))
                ->addIndex('title')->fullText()
            ->addTable('categories_objects')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('categories_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addForeignKey('categories_id', 'id', 'categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('categories_objects')
                ->renameColumn('categories_id','category_id')->setInt(11)->unsigned()->addComment('Category id')
                ->renameColumn('item_id','object_id')->setInt(11)->unsigned()->addComment('Category id')
        ->addVersion('1.0.2')
            ->addTable('categories')
                ->addIndex('left')
                ->addIndex(array('parent_id','key'))
            ->addTable('categories_objects')
                ->addIndex(array('object_type','object_id'))
        ->addVersion('1.0.3')
            ->addTable('categories_objects')
                ->addIndex(array('object_type','object_id','category_id'))->unique()
        ->addVersion('1.0.4')
            ->addTable('categories')
                ->modifyColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
        ;
        parent::_init();
    }

    public function initData()
    {

    }
}

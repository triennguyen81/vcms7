<?php
/**
 * Class VSTagInstall
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0.2
 * @since VCMS 7.0, Tag 1.0
 */

class VSTagInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Thẻ nội dung');
        $this->_setDescription('Chức năng gắn thẻ để phân loại nội dung linh hoạt.');
        $this->_setClass($this);
        $this->_setVersion('1.0.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.0'); // Compatible version of CMS
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Tag', 'tag')->setIcon('tags');
        // Adding settings

        /**
         * Tag schema.
         */
        $this->_installerData->addVersion('1.0')
            ->addTable('tags')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(64)->notNull()->addComment('Tên thẻ')
                ->addColumn('slug')->setVarchar(64)->notNull()->addComment('Slug')
                ->addColumn('description')->setVarchar(512)->addComment('Mô tả thẻ')
                ->addColumn('meta_title')->setVarchar(64)->addComment('HTML title tag')
                ->addColumn('meta_description')->setVarchar(200)->addComment('Meta description')
                ->addIndex(array('name'))->fullText()
                ->addIndex(array('name','meta_title'))->fullText()
                ->addIndex('slug')->unique()
        /**
         * Tag & Object relation ship. Just using for many to many relationship
         */
            ->addTable('tags_objects')
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('tags_id')->setInt(11)->unsigned()->addComment('Id thẻ')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id đối tượng')
                ->addIndex(array('object_type','item_id'))
                ->addForeignKey('tags_id', 'id', 'tags')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.0.1')
            ->addTable('tags')
                ->renameColumn('meta_title','title_tag')->setVarchar(64)->addComment('HTML title tag')
        ->addVersion('1.0.2')
            ->addTable('tags')
                ->addIndex(array('name','description','title_tag','meta_description'),'tag_search')->fullText()
        ;
        parent::_init();
    }

    public function initData() {

    }
}

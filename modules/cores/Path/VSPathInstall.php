<?php
/**
 * Class VSPathInstall
 * @category Module
 * @package Path
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.0, Path 1.0
 */

class VSPathInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Đường dẫn hệ thống');
        $this->_setDescription('Chức năng quản lý đường dẫn, tạo alias, redirect.');
        $this->_setClass($this);
        $this->_setVersion('1.0.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies(array('Setting', 'Language'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đường dẫn hệ thống', 'path')->setIcon('code-fork')
//            ->addMenu('Menu con','actionname')->setIcon('list')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('paths')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('languages_id')->setTinyInt(3)->unsigned()->notNull()->addComment('Id ngôn ngữ')
                ->addColumn('real')->setVarchar(128)->notNull()->addComment('Đường dẫn thực')
                ->addColumn('alias')->setVarchar(255)->notNull()->addComment('Đường dẫn thay thế')
                ->addColumn('item_slug')->setVarchar(1024)->addComment('Slug item')
                ->addColumn('duplicated_count')->setSmallInt(6)->unsigned()->addComment('Bộ đếm trùng lặp slug')
                ->addColumn('redirect')->setTinyInt(1)->unsigned()->notNull()->defaultValue(VSPath::NON_REDIRECT)->addComment('Đường dẫn redirect')
                ->addIndex(array('languages_id', 'alias'))
                ->addIndex(array('real', 'alias', 'item_slug'))->fullText()
        ->addVersion('1.0.1')
            ->addTable('paths')
                ->renameColumn('languages_id','language_id')->setTinyInt(3)->unsigned()->notNull()->addComment('Id ngôn ngữ')
        ->addVersion('1.0.2')
            ->addTable('paths')
                ->addForeignKey('language_id', 'id', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function initData()
    {
        VSSetting::s('seo_slug_format', '%detail%/%itemname%');
        VSSetting::s('seo_category_slug_format', '%parent%/%category%');
        VSSetting::s('path_redirect_real', 1);
        VSSetting::s('path_auto_add', 1);
    }
}

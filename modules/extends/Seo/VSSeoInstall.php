<?php
/**
 * Class VSSeoInstall
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

 class VSSeoInstall extends VSInstaller implements VSInstallerInterface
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
         $this->_setTitle("Search Engine Optimization");
         $this->_setDescription("Chức năng hỗ trợ tối ưu hoá cỗ máy tìm kiếm.");
         $this->_setClass($this);
         $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
         $this->_setCMSVersion("7.3"); // Compatible version of CMS
         // $this->_setParentClass('SampleClass');
         $this->_setDependencies('Setting');
         parent::__construct();
     }

     public function init()
     {
         // Adding menu
         $this->addMenu('SEO', 'seo')->setIcon('search')
         ;
         // Adding settings

         // Table schema
         $this->_installerData->setVersion("1.0")
             ->addTable('seo')->setPrimaryKey('id')->setInt(11)->unsigned()
             ->addColumn('language_id')->setTinyInt(3)->unsigned()->notNull()->addComment('Id ngôn ngữ')
             ->addColumn('path')->setVarchar(255)->notNull()->addComment('Đường dẫn trang web')
             ->addColumn('title')->setVarchar(70)->addComment('Title tag')
             ->addColumn('keyword')->setVarchar(255)->addComment('Từ khóa')
             ->addColumn('description')->setVarchar(255)->addComment('Mô tả')
             ->addIndex(array('language_id', 'path'))->unique()
         ;

         parent::_init();
     }

     public function createData()
     {
     }
 }

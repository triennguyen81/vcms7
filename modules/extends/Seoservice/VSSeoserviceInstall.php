<?php
/**
 * Class VSSeoserviceInstall
 * @category Module
 * @package Seoservice
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.3, Seoservice 1.0
 */

 class VSSeoserviceInstall extends VSInstaller implements VSInstallerInterface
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
         $this->_setTitle('SEO service manager');
         $this->_setDescription('Chức năng hỗ trợ quản lý dịch vụ SEO.');
         $this->_setClass($this);
         $this->_setVersion('1.0.2'); // Declare current version of module, this should be version of module source code package
         $this->_setCMSVersion('7.5'); // Compatible version of CMS
         // $this->_setParentClass('SampleClass');
         $this->_setDependencies('Admin');
         parent::__construct();
     }

     public function init()
     {
         // Adding menu
         $this->addMenu('Dịch vụ SEO', 'seoservice')->setIcon('search')
         ;
         // Adding settings

         // Table schema
         $this->_installerData->addVersion('1.0')
             ->addTable('seo_clients')->setPrimaryKey('id')->setInt(11)->unsigned()
                 ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                 ->addColumn('name')->setVarchar(255)->notNull()->addComment('Tên khách hàng')
                 ->addColumn('email')->setVarchar(255)->addComment('Title tag')
                 ->addColumn('phone')->setVarchar(20)->addComment('Từ khóa')
                 ->addColumn('address')->setVarchar(255)->addComment('Mô tả')
                 ->addCreatedAt()->addUpdatedAt()
                 ->addIndex(array('creator_id'))
                 ->addForeignKey('creator_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('seo_websites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('client_id')->setInt(11)->unsigned()->addComment('Id khách hàng')
                ->addColumn('name')->setVarchar(255)->addComment('Tên website')
                ->addColumn('domain')->setVarchar(255)->addComment('Tên miền')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('creator_id'))
                ->addIndex(array('name','domain'))->fullText()
                ->addForeignKey('creator_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('client_id', 'id', 'seo_clients')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('seo_keywords')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('keyword')->setVarchar(32)->addComment('Từ khoá')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('keyword'))->fullText()
            ->addTable('seo_keyword_prices')->setPrimaryKey('id')->setBigInt(20)->unsigned()
                ->addColumn('website_id')->setInt(11)->unsigned()->addComment('Id website')
                ->addColumn('keyword_id')->setInt(11)->unsigned()->addComment('Id từ khoá')
                ->addColumn('time')->setTinyInt(3)->unsigned()->addComment('Lần báo giá')
                ->addColumn('difficulty')->setTinyInt(3)->unsigned()->addComment('Độ khó')
                ->addColumn('volume')->setInt(11)->unsigned()->addComment('Lượng search')
                ->addColumn('cpc')->setDecimal()->unsigned()->addComment('Google CPC')
                ->addColumn('position')->setSmallInt(5)->unsigned()->addComment('Vị trí lúc báo giá')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Giá top 10 với vị trí 300')
                ->addColumn('position_price')->setDecimal()->unsigned()->addComment('Giá ở vị trí hiện tại')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('website_id','keyword_id'))
                ->addForeignKey('website_id', 'id', 'seo_websites')->fkDelete('SET NULL')->fkUpdate('CASCADE')
                ->addForeignKey('keyword_id', 'id', 'seo_keywords')->fkDelete('SET NULL')->fkUpdate('CASCADE')
         ->addVersion('1.0.1')
            ->addTable('seo_categories')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->notNull()->addComment('Id cha của Danh mục')
                ->addColumn('left')->setInt(11)->unsigned()->notNull()->addComment('Danh mục trái')
                ->addColumn('right')->setInt(11)->unsigned()->notNull()->addComment('Danh mục phải')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa Danh mục')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Danh mục')
                ->addColumn('se_domain')->setVarchar(128)->notNull()->addComment('Domain SE')
                ->addColumn('intro')->setVarchar(1024)->addComment('Intro Danh mục')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('parent_id', 'left', 'right'))
                ->addIndex(array('key'))
                ->addIndex('title')->fullText()
            ->addTable('seo_categories_objects')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addColumn('category_id')->setInt(11)->unsigned()->addComment('Category id')
                ->addForeignKey('category_id', 'id', 'seo_categories')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('seo_achieves')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('keyword_id')->setInt(11)->unsigned('Id từ khoá')
                ->addColumn('position')->setTinyInt(3)->unsigned()->addComment('Thứ hạng')
                ->addCreatedAt()->addUpdatedAt()
        ->addVersion('1.0.2')
            ->addTable('seo_clients')
                ->addColumn('owner_id')->setInt(11)->unsigned()->addComment('Id người sở hữu')
                ->addIndex(array('owner_id'))
                ->addForeignKey('owner_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->addTable('seo_websites')
                ->addColumn('owner_id')->setInt(11)->unsigned()->addComment('Id người sở hữu')
                ->addIndex(array('owner_id'))
                ->addForeignKey('owner_id', 'id', 'admin')->fkDelete('SET NULL')->fkUpdate('CASCADE')
            ->update('seo_clients', array('owner_id' => 'seo_clients_creator_id'))
            ->update('seo_websites', array('owner_id' => 'seo_websites_creator_id'))
         ;

         parent::_init();
     }

     public function initData()
     {
     }
 }

<?php
/**
 * Class VSLogInstall
 * @category Module
 * @package Log
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.1
 */

 class VSLogInstall extends VSInstaller implements VSInstallerInterface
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
         $this->_setTitle('Logs');
         $this->_setDescription('Chức năng logs hệ thống.');
         $this->_setClass($this);
         $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
         $this->_setCMSVersion('7.5.1'); // Compatible version of CMS
         // $this->_setDependencies(array('Category', 'Admin'));
         // ->_setParentClass('SampleClass');
         parent::__construct();
     }

     public function init()
     {
         // Adding menu
         $this->addMenu('Logs', 'log')->setIcon('list-ul');

         // Adding settings

         // Table schema
         $this->_installerData
         ->addVersion('1.0')
            ->addTable('log_groups')->setPrimaryKey('id')->setSmallInt()->unsigned()
                ->addColumn('name')->setVarchar(32)->addComment('Tên group')
                ->addColumn('key')->setVarchar(32)->addComment('Khóa truy xuất')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('key')->unique()
            ->addTable('logs')->setPrimaryKey('id')->setBigInt()->unsigned()
                ->addColumn('group_id')->setSmallInt()->unsigned()
                // For retrieve logs by object
                ->addColumn('object_type')->setVarchar(32)->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt()->unsigned()->addComment('Id đối tượng')
                ->addColumn('description')->setVarchar(512)->addComment('Mô tả log')
                ->addColumn('detail')->setText()->addComment('Chi tiết log')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('group_id')
                ->addIndex(['object_type', 'object_id'])
                ->addForeignKey('group_id', 'id', 'log_groups')->fkDelete('SET NULL')->fkUpdate('CASCADE')
         ;
         parent::_init();
     }

     public function initData()
     {

     }
 }

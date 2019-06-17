<?php
/**
 * Class VSProxyInstall
 * @category Module
 * @package Proxy
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

 class VSProxyInstall extends VSInstaller implements VSInstallerInterface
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
         $this->_setTitle('Proxy manager');
         $this->_setDescription('Chức năng hỗ trợ quản lý proxy.');
         $this->_setClass($this);
         $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
         $this->_setCMSVersion('7.5'); // Compatible version of CMS
         // $this->_setParentClass('SampleClass');
         // $this->_setDependencies('Admin');
         parent::__construct();
     }

     public function init()
     {
         // Adding menu
         $this->addMenu('Proxies', 'proxy')->setIcon('server')
         ;
         // Adding settings

         // Table schema
         $this->_installerData->addVersion('1.0')
             ->addTable('proxy_pages')->setPrimaryKey('id')->setSmallInt()->unsigned()
                 ->addColumn('url')->setVarchar(1024)->addComment('Đường dẫn trang quét proxies')
                 ->addColumn('parser')->setVarchar(32)->addComment('Tên parser')
                 ->addColumn('interval')->setSmallInt()->unsigned()->addComment('Thời gian cho mỗi lần quét')
                 ->addColumn('last_scan')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian scan cuối')
                 ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('proxies')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('ip')->setVarchar(15)->addComment('Ip proxy server')
                ->addColumn('country_code')->setChar(2)->addComment('Mã quốc gia')
                ->addColumn('port')->setSmallInt()->unsigned()->addComment('Cổng kết nối')
                ->addColumn('protocol')->setVarchar(5)->addComment('Phương thức')
                ->addColumn('check_time')->setDateTime()->addComment('Thời gian kiểm tra')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
         ;

         parent::_init();
     }

     public function initData()
     {
     }
 }

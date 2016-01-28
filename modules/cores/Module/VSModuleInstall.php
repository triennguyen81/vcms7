<?php
/**
 * Class VSModuleInstall
 */

 class VSModuleInstall extends VSInstaller implements VSInstallerInterface {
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

     public function __construct() {
        // These must be declared, the latest info of module
        $this->_setTitle("Quản trị module");
        $this->_setDescription("Module quản lý các module trong VCMS: Tạo mới, cài đặt, nâng cấp, cấu hình");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
     }

     public function init() {
         // Adding menu
         $this->addMenu('Quản trị module')->setIcon('cubes')
           ->addMenu('Danh sách module','index')->setIcon('bars')
           ->addMenu('Cài đặt module','install')->setIcon('cogs')
            ;
        // Adding settings

        // Table schema
         $this->_installerData->setVersion("1.0")
            ->addTable('modules')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('class')->setVarchar(32)->notNull()->addComment('Tên class module')
                ->addColumn('parent_class')->setVarchar(32)->addComment('Tên class cha')
                ->addColumn('is_admin')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Kích hoạt cho admin')
                ->addColumn('is_public')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Kích hoạt cho public')
                ->addColumn('version')->setVarchar(3)->notNull()->addComment('Phiên bản module')
                ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Kích hoạt module')
                ->addColumn('created_at')->setDateTime()->notNull()
                    ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
                ->addColumn('updated_at')->setDateTime()->notNull()
                    ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
                ->addIndex('class')->unique()
                ->addIndex('parent_class')
                // ->addForeignKey($column, $refColumn, $refTable)->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ;
        // Just sample functions
        // ->setVersion("1.1")
        //     ->addTable('test4')->setPrimaryKey('id')->setInt(8)
        //     ->dropColumn('col_2','test3_groups')
        //     ->dropColumn('col_3','test3_groups')
        // ->setVersion("1.2")
        //      ->dropColumn('col_4','test3_groups')
        //      ->renameColumn('col_5','col_6','test3_groups')
        // ->setVersion("2.1")
        //     ->addTable('test6')->setPrimaryKey('id')->setInt(8)->unsigned()
        // ->setVersion("3.2")
        //     ->addTable('test7')->setPrimaryKey('id')->setInt(8)->unsigned();
     }
 }

<?php
/**
 * Class VSModuleInstall
 */

class VSSettingInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị cấu hình");
        $this->_setDescription("Module quản lý các thông tin cấu hình trong VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("1.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản trị cấu hình')->setIcon('cogs');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('setting_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('groups_parent_id')->setVarchar(32)->setInt(11)->unsigned()->defaultValue(0)->addComment('ID cha')
                ->addColumn('groups_key')->setVarchar(64)->addComment('Mã khóa của nhóm, không có 2 khóa trùng nhau')->notNull()
                ->addColumn('groups_name')->setVarchar(255)->addComment('Tên setting_groups')
                ->addColumn('created_at')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
                ->addColumn('updated_at')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
                ->addIndex('groups_key')->unique()
                ->addIndex('groups_parent_id')
            ->addTable('settings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('setting_groups_id')->setInt(11)->unsigned()->addComment('ID của nhóm, là khóa phụ liên kết đến bảng setting_groups')
                ->addColumn('module_class')->setVarchar(255)->addComment('Tên module')->notNull()
                ->addColumn('field_type')->setVarchar(10)->defaultValue('text')->addComment('Loại field (text | yesno | textarea)')
                ->addColumn('type')->setTinyInt(1)->defaultValue(1)->addComment('Loại settings (0: admin | 1:both | 2: public)')
                ->addColumn('key')->setVarchar(64)->addComment('Mã khóa của cấu hình, không có 2 khóa trùng nhau')
                ->addColumn('value')->setText()->addComment('Giá trị của cấu hình')->notNull()
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả thông tin cấu hình')->notNull()
                ->addColumn('created_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')->notNull()
                ->addColumn('updated_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')->notNull()
                ->addIndex('key')->unique()
                ->addIndex(array('setting_groups_id', 'module_class', 'type'))
                ->addForeignKey('setting_groups_id', 'id', 'setting_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        // ->addForeignKey('test3_id','id','test3')->fkDelete('CASCADE')->fkUpdate('CASCADE')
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

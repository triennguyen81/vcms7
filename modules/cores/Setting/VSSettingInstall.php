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
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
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
            ->addColumn('parent_id')->setInt(11)->unsigned()->defaultValue(0)->notNull()->addComment('ID cha')
            ->addColumn('key')->setVarchar(64)->addComment('Mã khóa của nhóm, không có 2 khóa trùng nhau')->notNull()
            ->addColumn('name')->setVarchar(255)->addComment('Tên setting_groups')
            ->addColumn('created_at')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
            ->addColumn('updated_at')->setDateTime()->notNull()->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
            ->addIndex('key')->unique()
            ->addIndex('parent_id')
            ->addTable('settings')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('setting_groups_id')->setInt(11)->unsigned()->addComment('ID của nhóm, là khóa phụ liên kết đến bảng setting_groups')->notNull()
            ->addColumn('module_class')->setVarchar(255)->addComment('Tên module')->notNull()
            ->addColumn('field_type')->setVarchar(20)->addComment('Loại field (text | textarea | list_option)')->defaultValue('text')->notNull()
            ->addColumn('type')->setTinyInt(1)->defaultValue(1)->addComment('Loại settings (0: admin | 1:both | 2: public)')
            ->addColumn('key')->setVarchar(64)->addComment('Mã khóa của cấu hình, không có 2 khóa trùng nhau')->notNull()
            ->addColumn('value')->setText()->addComment('Giá trị của cấu hình')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả thông tin cấu hình')
            ->addColumn('created_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')->notNull()
            ->addColumn('updated_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')->notNull()
            ->addIndex('key')->unique()
            ->addIndex(array('setting_groups_id', 'module_class', 'type'))
            ->addForeignKey('setting_groups_id', 'id', 'setting_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
    }

    public function createData()
    {
        VSSettingBackend::s('global_vcms_key', 'smtp');
        VSSettingBackend::s('global_admin_lang', 'vi');
        VSSettingBackend::s('global_public_lang', 'vi');
        VSSettingBackend::s('global_public_email_driver', 'smtp');
        VSSettingBackend::s('global_public_email_host', 'smtp.gmail.com');
        VSSettingBackend::s('global_public_email_port', '587');
        VSSettingBackend::s('global_public_email_from_address', 'cms@vietsol.net');
        VSSettingBackend::s('global_public_email_from_name', 'Admin');
        VSSettingBackend::s('global_public_email_encryption', 'tls');
        VSSettingBackend::s('global_public_email_username', 'cms@vietsol.net');
        VSSettingBackend::s('global_public_email_password', 'csm@kt2015');
        VSSettingBackend::s('global_public_email_sendmail', '/usr/sbin/sendmail -bs');
        VSSettingBackend::s('global_public_email_pretend', 'false');
    }
}

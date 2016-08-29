<?php
/**
 * Class VSSettingInstall
 * @category Module
 * @package Setting
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.2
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
        $this->_setTitle("Cấu hình hệ thống");
        $this->_setDescription("Module quản lý các thông tin cấu hình trong VCMS");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        // $this->_setDependencies(array('dep1','dep2'));
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Cấu hình', 'setting/dev')->setIcon('cogs');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('setting_groups')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->defaultValue(0)->notNull()->addComment('ID cha')
                ->addColumn('key')->setVarchar(64)->addComment('Mã khóa của nhóm, không có 2 khóa trùng nhau')->notNull()
                ->addColumn('name')->setVarchar(255)->addComment('Tên setting_groups')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex('key')->unique()
                ->addIndex('parent_id')
            ->addTable('settings')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('setting_groups_id')->setInt(11)->unsigned()->addComment('ID của nhóm, là khóa phụ liên kết đến bảng setting_groups')->notNull()
        // ->addColumn('module_class')->setVarchar(255)->addComment('Tên module')->notNull()
                ->addColumn('field_type')->setText()->addComment('Loại field (number | text | textarea | rte | boolean | image)')
                ->addColumn('key')->setVarchar(64)->addComment('Mã khóa của cấu hình, không có 2 khóa trùng nhau')->notNull()
                ->addColumn('value')->setText()->addComment('Giá trị của cấu hình')
                ->addColumn('created_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')->notNull()
                ->addColumn('updated_at')->setDateTime()->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')->notNull()
                ->addIndex('key')->unique()
                ->addIndex('setting_groups_id')
                ->addForeignKey('setting_groups_id', 'id', 'setting_groups')->fkDelete('CASCADE')->fkUpdate('CASCADE')

            ->setVersion("1.1")->addTable('settings')
            ->addColumn('title')->setVarchar(255)->addComment('Tiêu đề của cấu hình')
            ->addColumn('type')->setTinyInt(2)->defaultValue(1)->addComment('Loại cấu hình (1: root dev | 2: admin)')
            ->addColumn('description')->setVarchar(255)->addComment('Mô tả thông tin cấu hình')
        ;
    }

    public function createData()
    {
        VSSetting::s('global_admin_lang', 'vi');
        VSSetting::s('global_public_lang', 'vi');
        VSSetting::s('global_public_email_driver', 'smtp');
        VSSetting::s('global_public_email_host', 'smtp.gmail.com');
        VSSetting::s('global_public_email_port', '587');
        VSSetting::s('global_public_email_from_address', 'cms@vietsol.net');
        VSSetting::s('global_public_email_from_name', 'Admin');
        VSSetting::s('global_public_email_encryption', 'tls');
        VSSetting::s('global_public_email_username', 'cms@vietsol.net');
        VSSetting::s('global_public_email_password', 'csm@kt2015');
        VSSetting::s('global_google_site_verification', '');
        VSSetting::s('global_google_analytics_code', '');
        VSSetting::s('global_meta_author', 'Viet Solution');
    }
}

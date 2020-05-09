<?php
/**
 * Class VSLanguageInstall
 * @category Module
 * @package Language
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Language 1.0
 */

class VSLanguageInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle('Ngôn ngữ hệ thống');
        $this->_setDescription('Chức năng quản lý ngôn ngữ frontend và backend, công cụ hỗ trợ dịch ngôn ngữ đối với website sử dụng nhiều ngôn ngữ.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5.4'); // Compatible version of CMS
        $this->_setDependencies('Module');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Ngôn ngữ', 'language/all')->setIcon('language');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('languages')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addColumn('code')->setVarchar(8)->notNull()->addComment('Mã languages')
                ->addColumn('name')->setVarchar(64)->addComment('Tên languages')
                ->addColumn('native')->setVarchar(64)->addComment('Tên gốc languages')
                ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Tình trạng (Bật | Tắt)')
                ->addColumn('created_at')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
                ->addColumn('updated_at')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
                ->addIndex('code')->unique()
            ->addTable('lang_items')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('languages_id')->setTinyInt(3)->notNull()->unsigned()->addComment('Id language')
                // ->addColumn('module_class')->setVarchar(32)->notNull()->addComment('Module class')
                ->addColumn('group')->setVarchar(32)->notNull()->addComment('Nhóm lang items')
                ->addColumn('type')->setTinyInt(4)->defaultValue(1)->notNull()->addComment('Loại lang items (0: admin | 1: public)')
                ->addColumn('key')->setVarchar(255)->notNull()->addComment('Key lang items')
                ->addColumn('value')->setText()->addComment('Giá trị lang items')
                ->addColumn('created_at')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->addComment('Thời gian tạo')
                ->addColumn('updated_at')->setDateTime()->notNull()
                ->defaultValue('CURRENT_TIMESTAMP')->onUpdate('CURRENT_TIMESTAMP')->addComment('Thời gian cập nhật')
                ->addIndex('languages_id')
                ->addIndex('value')->fullText()
                ->addForeignKey('languages_id', 'id', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE');
    }

    public function initData()
    {
        $language  = VSLanguage::getInstance();
        $languages = array(
            array(
                'code'   => 'vi',
                'name'   => 'Vietnamese',
                'native' => 'Tiếng Việt',
                'status' => 1,
            ),
            array(
                'code'   => 'en',
                'name'   => 'English',
                'native' => 'English',
                'status' => 0,
            ),
            array(
                'code'   => 'ja',
                'name'   => 'Japanese',
                'native' => '日本語',
                'status' => 0,
            ),
            array(
                'code'   => 'ko',
                'name'   => 'Korean',
                'native' => '한국어',
                'status' => 0,
            ),
            array(
                'code'   => 'zh',
                'name'   => 'Chinese',
                'native' => '简体中文',
                'status' => 0,
            ),
        );

        foreach ($languages as $data) {
            if (!$language->add($data)) {
                throw new Exception('Có lỗi xảy ra trong quá trình tạo data cho ngôn ngữ');
            }
        }

        return true;
    }
}

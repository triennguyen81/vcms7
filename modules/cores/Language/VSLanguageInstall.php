<<<<<<< HEAD
<?php
/**
 * Class VSLanguageInstall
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
        $this->_setTitle("Ngôn ngữ hệ thống");
        $this->_setDescription("Chức năng quản lý ngôn ngữ frontend và backend, công cụ hỗ trợ dịch ngôn ngữ đối với website sử dụng nhiều ngôn ngữ.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Ngôn ngữ','language')->setIcon('language');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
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
            ->addColumn('module_class')->setVarchar(32)->notNull()->addComment('Module class')
            ->addColumn('group')->setVarchar(32)->notNull()->addComment('Nhóm lang items')
            ->addColumn('type')->setTinyInt(4)->defaultValue(1)->notNull()->addComment('Loại lang items (0: admin | 1: both | 2: public)')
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

    public function createData()
    {
        $language = VSLanguage::getInstance();
        $languages     = array(
            array(
                'languages_code'   => 'vi',
                'languages_name'   => 'Vietnamese',
                'languages_native' => 'Tiếng Việt',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'en',
                'languages_name'   => 'English',
                'languages_native' => 'English',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'ja',
                'languages_name'   => 'Japanese',
                'languages_native' => '日本語',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'ko',
                'languages_name'   => 'Korean',
                'languages_native' => '한국어',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'zh',
                'languages_name'   => 'Chinese',
                'languages_native' => '简体中文',
                'languages_status' => 1,
            ),
        );

        foreach ($languages as $data) {
            if (!$language->add($data)) {
                throw new Exception("Có lỗi xảy ra trong quá trình tạo data cho ngôn ngữ");
            }
        }

        return true;
    }
}
=======
<?php
/**
 * Class VSLanguageInstall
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
        $this->_setTitle("Ngôn ngữ hệ thống");
        $this->_setDescription("Chức năng quản lý ngôn ngữ frontend và backend, công cụ hỗ trợ dịch ngôn ngữ đối với website sử dụng nhiều ngôn ngữ.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Ngôn ngữ','language')->setIcon('language');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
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
            ->addColumn('type')->setTinyInt(4)->defaultValue(1)->notNull()->addComment('Loại lang items (0: admin | 1: both | 2: public)')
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

    public function createData()
    {
        $language = VSLanguage::getInstance();
        $languages     = array(
            array(
                'languages_code'   => 'vi',
                'languages_name'   => 'Vietnamese',
                'languages_native' => 'Tiếng Việt',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'en',
                'languages_name'   => 'English',
                'languages_native' => 'English',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'ja',
                'languages_name'   => 'Japanese',
                'languages_native' => '日本語',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'ko',
                'languages_name'   => 'Korean',
                'languages_native' => '한국어',
                'languages_status' => 1,
            ),
            array(
                'languages_code'   => 'zh',
                'languages_name'   => 'Chinese',
                'languages_native' => '简体中文',
                'languages_status' => 1,
            ),
        );

        foreach ($languages as $data) {
            if (!$language->add($data)) {
                throw new Exception("Có lỗi xảy ra trong quá trình tạo data cho ngôn ngữ");
            }
        }

        return true;
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f

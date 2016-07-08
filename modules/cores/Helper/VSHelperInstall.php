<?php
/**
 * Class VSHelperInstall
 */

class VSHelperInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Hướng dẫn sử dụng");
        $this->_setDescription("Module giúp quản lý và tạo nội dung hướng dẫn sử dụng.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Language');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Hướng dẫn', 'helper')->setIcon('question-circle')
//            ->addMenu('Menu con','actionname')->setIcon('list')
        ;
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
            ->addTable('helpers')->setPrimaryKey('id')->setInt(11)->unsigned()
            ->addColumn('languages_id')->setTinyInt(3)->unsigned()->notNull()->defaultValue(0)->addComment('Id ngôn ngữ')
            ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề hướng dẫn')
            ->addColumn('path')->setVarchar(255)->addComment('Đường dẫn chức năng')
            ->addColumn('content')->setText()->defaultValue(0)->addComment('Nội dung hướng dẫn')
            ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addIndex(array('languages_id', 'path'))->unique()
            ->addIndex(array('title', 'content'))->fullText()
            ->addForeignKey('languages_id', 'id', 'languages')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function createData()
    {
        $helperModel = VSModel::getInstance()->load('Helper');
        $langId      = VSLanguageBackend::getInstance()->getContentLanguage()->getId();
        $helpers     = array(
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý ngôn ngữ',
                'helpers_path'         => 'language',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/KHhZbx5dDL8" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý tin tức',
                'helpers_path'         => 'news',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/HNa2H01GHVg" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý tài khoản quản trị cms',
                'helpers_path'         => 'admin',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/O1BOF6o9Hao" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý menu',
                'helpers_path'         => 'menu',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/TLP1Xc3Kjrk" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý thông tin liên hệ',
                'helpers_path'         => 'contact',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/HZrJAfrAoeo" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý phân quyền hệ thống',
                'helpers_path'         => 'permission/index',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/lANFekduT1s" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý đường dẫn hệ thống',
                'helpers_path'         => 'path',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/t4lGCNwX-S0" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý file',
                'helpers_path'         => 'file/index',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/XOqdS0-OGj4" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
            array(
                'helpers_languages_id' => $langId,
                'helpers_title'        => 'Hướng dẫn sử dụng module quản lý đơn hàng',
                'helpers_path'         => 'order',
                'helpers_content'      => '<iframe width="560" height="315" src="https://www.youtube.com/embed/ATyOWdOSAfo" frameborder="0" allowfullscreen></iframe>',
                'helpers_status'       => 1,
            ),
        );

        foreach ($helpers as $data) {
            if (!$helperModel->add($data)) {
                throw new VSException("Có lỗi xảy ra trong quá trình tạo các hướng dẫn sử dụng cms mặc định");
            }
        }

        return true;
    }
}

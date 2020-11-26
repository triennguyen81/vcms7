<?php
/**
 * Class VSFormbuilderInstall
 *
 * @category  Module
 * @package   Formbuilder
 * @author    asmking <nguyen.nd@vietsol.net>
 * @author    BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version   1.0
 * @since     VCMS 7.4.1, Formbuilder 1.0
 */

class VSFormquestionInstall extends VSInstaller implements VSInstallerInterface
{
    private static $__instance = null;

    /**
     * GetInstance
     *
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
        $this->_setTitle("Form question");
        $this->_setDescription("Module quản lý câu hỏi.");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5.4"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản lý câu hỏi', 'formquestion')->setIcon('form')
            ->addMenu('Danh sách câu hỏi', 'formquestion/index')->setIcon('list')
            ->addMenu('Danh sách trả lời', 'formquestion/answer')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('questions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->addComment("Tiêu đề")
                ->addColumn('description')->setText()->addComment("mô tả câu hỏi")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
            ->addTable('question_answers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('question_id')->setInt(11)->unsigned()->addComment('Id câu hỏi')
                ->addColumn('name')->setVarchar(100)->addComment('tên người trả lời')
                ->addColumn('email')->setVarchar(50)->addComment('email người trả lời')
                ->addColumn('phone')->setVarchar(25)->addComment('sđt người trả lời')
                ->addColumn('content')->setText()->addComment('nội dung câu trả lời')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('question_id', 'id', 'questions')->fkDelete('CASCADE')->fkUpdate('NO ACTIVE')
        ->addVersion("1.1")
            ->addTable('questions')
                ->addColumn('order')->setInt(11)->defaultValue(0)->addComment('Thứ tự');
        parent::_init();
    }

    public function initData()
    {
    }
}

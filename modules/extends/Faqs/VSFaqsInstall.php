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

class VSFaqsInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("FAQs");
        $this->_setDescription("Module quản lý FAQs.");
        $this->_setClass($this);
        $this->_setVersion("1.1"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5.4"); // Compatible version of CMS
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Quản lý FAQs', 'faqs')->setIcon('form')
            ->addMenu('Danh sách câu hỏi', 'faqs/index')->setIcon('list');
        // Adding settings

        // Table schema
        $this->_installerData->addVersion("1.0")
            ->addTable('faqs')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addName('Tên FAQs',255)
                ->addColumn('description')->setText()->addComment("mô tả câu hỏi")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('name')->fulltext()
            ->addTable('faqs_questions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('faqs_id')->setInt(11)->unsigned()->addComment("Câu hỏi")
                ->addColumn('question')->setText()->addComment('Câu trả lời')
                ->addColumn('answer')->setText()->addComment('Câu trả lời')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('question')->fulltext()
                ->addForeignKey('faqs_id', 'id', 'faqs')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion("1.1")
            ->addTable('faqs_objects')
                ->addColumn('faqs_id')->setInt(11)->unsigned()->addComment('FAQs Id')
                ->addColumn('object_id')->setInt(11)->unsigned()->addComment('object id')
                ->addColumn('object_type')->setVarchar(20)->addComment("object type")
                ->addIndex(['faqs_id', 'object_type', 'object_id'])->unique()
                ->addForeignKey('faqs_id','id','faqs')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ;
        parent::_init();
    }

    public function initData()
    {
    }
}

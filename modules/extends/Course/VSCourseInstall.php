<?php
/**
 * Class VSCourseInstall
 * @category Module
 * @package Course
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.0
 * @since VCMS 7.0, Course 1.0
 */
class VSCourseInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản trị Course");
        $this->_setDescription("Module quản lý Course");
        $this->_setClass($this);
        $this->_setVersion("1.0.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
        $this->_setDependencies(['File','Language']);
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('dep1','dep2'));

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Khoá học', 'course')->setIcon('book');
        // Adding settings
        // Table schema

        $this->_installerData->addVersion("1.0")
            ->addTable('course')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên Khoá học')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('order')->setInt(10)->defaultValue(0)->notNull()->addComment('Thứ tự Khoá học')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
        ;

        parent::_init();
    }

    public function initData()
    {
        // Some default settings
        VSSetting::s('course_fileinput_show_image', 1);
        VSSetting::s('course_file_image_limit', 20);
    }

}

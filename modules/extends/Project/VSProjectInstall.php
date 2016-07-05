<?php
/**
 * Class VSCompanyInstall
 */

class VSProjectInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Dự án");
        $this->_setDescription("Module quản lý các dự án.");
        $this->_setClass($this);
        $this->_setVersion("1.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.0"); // Compatible version of CMS
        // $this->_setParentClass('SampleClass');
        $this->_setDependencies('Virtual','Label');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Dự án','project')->setIcon('th-list')
            ->addMenu('Lĩnh vực','pfields')->setIcon('flag')
            ->addMenu('Trạng thái','pstatus')->setIcon('flag')
            ->addMenu('Tình trạng','pcircumstance')->setIcon('flag')
            ->addMenu('Danh sách dự án','project/index')->setIcon('th-list')
            ->addMenu('Danh sách website','project/website')->setIcon('globe');
        // Adding settings

        // Table schema
        $this->_installerData->setVersion("1.0")
        /**
         * Project schema. A project must belong to one or more fields or subjects.
         * But VCMS already supported multiple categories so no schema here for it.
         */
            ->addTable('projects')->setPrimaryKey('id')->setSmallInt(6)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên dự án')
                ->addColumn('code')->setVarchar(12)->notNull()->addComment('Mã dự án')
                ->addColumn('start_date')->setDate()->addComment('Ngày bắt đầu')
                ->addColumn('end_date')->setDate()->addComment('Ngày kết thúc')
                ->addColumn('parent_id')->setMediumInt(8)->notNull()->defaultValue(0)->addComment('Id dự án cha')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','code'))->fullText()
                ->addIndex('code')->unique()
                ->addIndex(array('parent_id','start_date','end_date'))
        /**
         * Website schema. A website must belong to one or more fields or subjects.
         * But VCMS already supported multiple categories so no schema here for it.
         */
            ->addTable('websites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('name')->setVarchar(128)->notNull()->addComment('Tên website')
                ->addColumn('homepage')->setVarchar(1024)->addComment('URL Trang chủ')
                ->addColumn('description')->setVarchar(255)->addComment('Mô tả website')
                ->addColumn('launched_date')->setDate()->addComment('Ngày bắt đầu hoạt động')
                ->addColumn('domain_age')->setDate()->addComment('Tuổi đời tên miền')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','homepage','description'))->fullText()
        /**
         * Website & project relationship schema. A website can have many projects for it.
         * A projects can have many website as well.
         */
            ->addTable('projects_websites')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('projects_id')->setSmallInt(6)->unsigned()->notNull()->addComment('Id dự án')
                ->addColumn('websites_id')->setInt(11)->unsigned()->notNull()->addComment('Id website')
                ->addIndex(array('projects_id','websites_id'))->unique()
                ->addForeignKey('projects_id', 'id', 'projects')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('websites_id', 'id', 'websites')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Keywords schema. Keywords is belong to one or more fields or subjects.
         * But VCMS already supported multiple categories so no schema here for it.
         */
            ->addTable('keywords')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('keyword')->setVarchar(64)->notNull()->addComment('Từ khoá')
                ->addIndex('keyword')->fullText()
        /**
         * Keywords & website relationship. One website can have many keywords.
         * One keyword can be in many websites.
         */
             ->addTable('websites_keywords')
                 ->addColumn('websites_id')->setInt(11)->unsigned()->notNull()->addComment('Id website')
                 ->addColumn('keywords_id')->setInt(11)->unsigned()->notNull()->addComment('Id keyword')
                 ->addColumn('landingpage')->setVarchar(1024)->addComment('Đường dẫn URL cho landing page')
                 ->addIndex(array('websites_id','keywords_id'))->unique()
                 ->addIndex('landingpage')->fullText()
                 ->addForeignKey('websites_id', 'id', 'websites')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                 ->addForeignKey('keywords_id', 'id', 'keywords')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

    }

    public function createData() {
        $virtualModel = VSModel::getInstance()->load('Virtual');
        $virtualModel->add(array(
            'virtuals_name' => "Lĩnh vực",
            'virtuals_into' => "Lĩnh vục dự án thực hiện",
            'virtuals_class' => "pfields",
            'virtuals_parent_class' => "Label",
            'virtuals_status' => 1
        ),false);
        $virtualModel->add(array(
            'virtuals_name' => "Trạng thái",
            'virtuals_into' => "Trạng thái dự án",
            'virtuals_class' => "pstatus",
            'virtuals_parent_class' => "Label",
            'virtuals_status' => 1
        ),false);
        $virtualModel->add(array(
            'virtuals_name' => "Tình trạng",
            'virtuals_into' => "Tình trạng dự án",
            'virtuals_class' => "pcircumstance",
            'virtuals_parent_class' => "Label",
            'virtuals_status' => 1
        ),false);
    }
}

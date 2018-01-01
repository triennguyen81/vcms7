<?php
/**
 * Class VSProjectInstall
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Project 1.0
 */

class VSProjectInstall extends VSInstaller implements VSInstallerInterface {
	private static $__instance = null;

	/**
	 * GetInstance
	 * @return $__instance
	 */
	public static function getInstance() {
		if (null === self::$__instance) {
			self::$__instance = new self();
		}

		return self::$__instance;
	}

    public function __construct()
    {
        // These must be declared, the latest info of module
        $this->_setTitle('Dự án');
        $this->_setDescription('Module quản lý dự án');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies(array('Admin','Permission'));
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

	public function init() {
		// Adding menu
		$this->addMenu('Dự án', 'project')->setIcon('calendar')
		;
		// Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('projects')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('parent_id')->setInt(11)->unsigned()->addComment('Id dự án cha')
                ->addColumn('name')->setVarchar(128)->addComment('Tên dự án')
                ->addColumn('description')->setVarchar(512)->addComment('Mô tả dự án')
                ->addColumn('code')->setVarchar(32)->addComment('Mã dự án')
                ->addColumn('color')->setVarchar(6)->addColumn('Màu sắc đại diện mã RGB')
                ->addColumn('priority')->setTinyInt(3)->unsigned()->addComment('Độ ưu tiên')
                ->addColumn('start_time')->setDateTime()->addComment('Thời gian bắt đầu')
                ->addColumn('end_time')->setDatetime()->addComment('Thời gian kết thúc')
                ->addColumn('value')->setDecimal()->unsigned()->addComment('Giá trị dự án')
                ->addColumn('cost')->setDecimal()->unsigned()->addComment('Chi phí sản xuất')
                ->addColumn('creator_id')->setInt(11)->unsigned()->addColumn('Người tạo dự án')
                ->addColumn('status_id')->setInt(11)->unsigned()->addColumn('Id trạng thái')
                ->addCreatedAt()->addUpdatedAt()
            ->addTable('projects_roles')
                ->addColumn('project_id')->setInt(11)->unsigned()->addComment('Id dự án')
                ->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id người dùng')
                ->addColumn('group_id')->setTinyInt(3)->unsigned()->addComment('Id nhóm')
                ->addIndex(array('project_id','user_id', 'group_id'))->unique()
                ->addForeignKey('project_id','id','projects')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('user_id','id','admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('group_id','id','groups')->fkDelete('CASECADE')->fkUpdate('CASCADE')
            ->addTable('projects_clients')
                ->addColumn('project_id')->setInt(11)->unsigned()->addComment('Id dự án')
                ->addColumn('profile_id')->setInt(11)->unsigned()->addComment('Id profile khách hàng')
                ->addIndex(array('project_id','profile_id'))->unique()
                ->addForeignKey('project_id','id','projects')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;
        parent::_init();
    }

    public function initData()
    {

	}
}

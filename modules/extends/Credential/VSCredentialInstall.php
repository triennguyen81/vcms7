<?php
/**
 * Class VSCredentialInstall
 * @category Module
 * @package Credential
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.1
 * @since VCMS 7.5, Credential 1.0
 */

class VSCredentialInstall  extends VSInstaller implements VSInstallerInterface {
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
        $this->_setTitle('Thông tin đăng nhập');
        $this->_setDescription('Module quản lý các thông tin đăng nhập');
        $this->_setClass($this);
        $this->_setVersion('1.2'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies(array('Admin'));
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(array('article'));
        parent::__construct();
    }

	public function init() {
		// Adding menu
		$this->addMenu('Thông tin đăng nhập', 'credential')->setIcon('key')
		;
		// Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('credentials')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('creator_id')->setInt(11)->unsigned()->addComment('Id người tạo')
                ->addColumn('owner_id')->setInt(11)->unsigned()->addComment('Id người sở hữu')
                ->addColumn('name')->setVarchar(128)->addComment('Tên đăng nhập')
                ->addDescription()
                ->addColumn('username')->setVarchar(128)->addComment('Tài khoản đăng nhập')
                ->addColumn('alternative')->setVarchar(128)->addComment('Tài khoản thay thế')
                ->addColumn('password')->setText()->addComment('Mật khẩu')
                ->addColumn('location')->setVarchar(1024)->addComment('Địa chỉ')
                ->addColumn('share_type')->setTinyInt(1)->notNull()->defaultValue(0)->addComment('Kiểu chia sẻ: 0-Private|1-Specific group or User|2-Public')
                ->addColumn('note')->setVarchar(512)->addComment('Ghi chú')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(array('name','description'),'credential_ft_search')->fullText()
                ->addIndex(array('username','alternative','location'),'credential_search')
            ->addTable('credentials_shares')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('credential_id')->setInt(11)->unsigned()->addComment('Id đăng nhập')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng')
                ->addColumn('object_id')->setInt(11)->unsigned()->notNull()->addComment('ID được chia sẻ')
                ->addColumn('permission')->setTinyInt(3)->unsigned()->notNull()->defaultValue(1)->addComment('Quyền chia sẻ')
                ->addCreatedAt()
                ->addIndex(array('credential_id','object_type','object_id'))->unique()
                ->addIndex(array('credential_id','object_type','object_id','permission'))
                ->addIndex(array('object_type','object_id'))
                ->addForeignKey('credential_id','id','credentials')->fkDelete('CASCADE')->fkUpdate('CASCADE')
		->addVersion('1.0.1')
			->addTable('credential_request_shares')->setPrimaryKey('id')->setInt(11)->unsigned()
				->addColumn('credential_id')->setInt(11)->unsigned()->addComment('Id đăng nhập')
				->addColumn('user_id')->setInt(11)->unsigned()->addComment('Id user request')
				->addStatus()->addCreatedAt()->addUpdatedAt()
				->addIndex('status')
		->addVersion('1.1')
			->addTable('credential_request_shares')
				->addColumn('sharer_id')->setInt(11)->unsigned()->addComment('Id người được yêu cầu')
        ;
        parent::_init();
    }

    public function initData()
    {

	}
}

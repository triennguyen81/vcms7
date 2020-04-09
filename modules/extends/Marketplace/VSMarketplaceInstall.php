<?php
/**
 * Class VSMarketplaceInstall
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 * @since VCMS 7.5.3
 */

class VSMarketplaceInstall extends VSInstaller implements VSInstallerInterface {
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
        $this->_setTitle('Sàn thương mại');
        $this->_setDescription('Sàn giao dịch thương mại điện tử');
        $this->_setClass($this);
        $this->_setVersion('1.0.3'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies(['Product', 'User']);
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(['article']);
        parent::__construct();
    }

	public function init() {
		// Adding menu
		$this->addMenu('Sàn giao dịch', 'marketplace')->setIcon('balance-scale')
			->addMenu('Người bán', 'marketplace/sellers')->setIcon('users');
		// Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('sellers')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id user đăng ký seller')
                ->addColumn('name')->setVarchar(128)->addComment('Tên seller|Brandname')
                ->addEmail()
                // 0 - Chờ duyệt | 1 - Active | 40 - Banned
                ->addColumn('status')->setTinyInt(2)->unsigned()->notNull()->defaultValue(0)->addComment('Trạng thái')
                ->addForeignKey('user_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('seller_addresses')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('seller_id')->setInt(11)->unsigned()->notNull()->addComment('Id thành viên')
                ->addPhone()
                ->addColumn('country')->setVarchar(128)->addComment('Quốc gia')
                ->addColumn('address')->setVarchar(128)->addComment('Địa chỉ đường, số nhà')
                ->addColumn('address_2')->setVarchar(128)->addComment('Địa chỉ')
                ->addColumn('province')->setVarchar(100)->addComment('Tên Tỉnh thành')
                ->addColumn('city')->setVarchar(100)->addComment('Tên Tp/Quận/Huyện')
                ->addColumn('zip_code')->setVarchar(11)->addComment('Mã bưu điện')
                ->addColumn('default')->setTinyInt(1)->unsigned()->addComment('Mặc định')
                ->addForeignKey('seller_id', 'id', 'sellers')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('sellers_products')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('seller_id')->setInt()->unsigned()->addComment('Id người bán')
                ->addColumn('product_id')->setInt()->unsigned()->addComment('Id sản phẩm')
                ->addForeignKey('seller_id', 'id', 'sellers')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        //     ->addTable('seller_api_keys')->setPrimaryKey('id')->setInt()->unsigned()
        //         ->addColumn('seller_id')->setInt()->unsigned()->addComment('ID seller')
        //         ->addColumn('key')->setVarchar(64)->addComment('Khóa nhận diện')
        //         ->addForeignKey('seller_id', 'id', 'sellers')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        //         ->addIndex('key')->unique()
        // ->addVersion('1.0.2')
        //     ->addTable('seller_api_keys')
        //         ->addColumn('code')->setVarchar(8)->addComment('Mã truy cập')
        ->addVersion('1.0.3')
            // ->dropTable('seller_api_keys')
            ->addTable('seller_apis')
                ->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('seller_id')->setInt()->unsigned()->addComment('ID seller')
                ->addColumn('code')->setVarchar(8)->addComment('Mã truy cập')
                ->addColumn('key')->setVarchar(64)->addComment('Khóa nhận diện')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('seller_id', 'id', 'sellers')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('key')->unique()

        ;

        parent::_init();
    }

    public function initData()
    {
        // Some default settings

	}
}

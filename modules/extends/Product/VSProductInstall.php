<?php
/**
 * Class VSProductInstall
 * @category Module
 * @package Product
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nguyen Nguyen Dinh
 * @author Binh Dang Quang
 * @copyright 2004-2018 VCMS Group
 * @version 1.4
 * @since VCMS 7.1, Product 1.0
 */

class VSProductInstall extends VSInstaller implements VSInstallerInterface {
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
        $this->_setTitle('Sản phẩm');
        $this->_setDescription('Module quản lý Sản phẩm dành cho quản trị viên VCMS');
        $this->_setClass($this);
        $this->_setVersion('1.5'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.5'); // Compatible version of CMS
        $this->_setDependencies('Category');
        // ->_setParentClass('SampleClass');
        // ->_setDependencies(['article']);
        parent::__construct();
    }

	public function init() {
		// Adding menu
		$this->addMenu('Sản phẩm', 'product')->setIcon('product-hunt')
			->addMenu('Danh mục', 'category/index/product')->setIcon('th-list')
			->addMenu('Danh sách', 'product/index')->setIcon('product-hunt')
            ->addMenu('Cấu hình', 'setting/product')->setIcon('cog');
		// Adding settings

        // Table schema
        $this->_installerData->addVersion('1.0')
            ->addTable('products')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tên Sản phẩm')
                ->addColumn('slug')->setVarchar(128)->notNull()->addComment('Slug Sản phẩm')
                // Change to 'SKU' from version 1.1
                ->addColumn('code')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addColumn('intro')->setText()->addComment('Giới thiệu sản phẩm')
                ->addColumn('content')->setText()->addComment('Nội dung sản phẩm')
                // Change to 'quantity' from version 1.1
                ->addColumn('in_stock')->setInt(11)->addComment('Số sản phẩm tồn kho')
                ->addColumn('price')->setInt(11)->unsigned()->addComment('Giá bán')
                // Change to special_price from version 1.1
                ->addColumn('discount_price')->setInt(11)->unsigned()->addComment('Giá khuyến mãi')
                ->addColumn('title_tag')->setVarchar(150)->addComment('Tag tiêu đề Sản phẩm')
                ->addColumn('meta_keyword')->setVarchar(150)->addComment('Từ khóa Sản phẩm')
                ->addColumn('meta_description')->setVarchar(255)->addComment('Mô tả Sản phẩm')
                ->addColumn('lang')->setVarchar(2)->addComment('Mã Ngôn ngữ')
                ->addColumn('order')->setInt(10)->defaultValue(1)->addComment('Thứ tự Sản phẩm')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex(['title','sku'])->fullText()
                ->addIndex('sku')->unique()
                ->addIndex('slug')->unique()
            /**
             * Table store related products.
             */
            ->addTable('products_objects')
                ->addColumn('object_type')->setVarchar(32)->notNull()->addComment('Loại đối tượng chứa sản phẩm liên quan')
                ->addColumn('item_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa sản phẩm liên quan')
                ->addColumn('products_id')->setInt(11)->notNull()->unsigned()->addComment('ID sản phẩm liên quan')
                ->addIndex(['products_id', 'object_type', 'item_id'])->unique()
                ->addForeignKey('products_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.1')
            ->addTable('products')
                ->renameColumn('code','sku')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addColumn('type')->setTinyInt(1)->defaultValue(0)->addComment('Loại sản phẩm: Simple, Virtual, Configuration, Bundle, Group, Downloadable')
                ->renameColumn('in_stock','quantity')->setInt(11)->unsigned()->addComment('Số lượng sản phẩm')
                ->addColumn('weight')->setDecimal('10,2')->unsigned()->addComment('Trọng lượng sản phẩm')
                ->addColumn('has_weight')->setTinyInt(1)->addComment('Define cho virtual/simple')
                ->addColumn('visibility')->setTinyInt(1)->addComment('Cách thức hiển thị')
                ->modifyColumn('price')->setDecimal()->unsigned()->addComment('Giá bán')
                ->renameColumn('discount_price','special_price')->setDecimal()->unsigned()->addComment('Giá đặc biệt/khuyến mãi')
                ->addColumn('special_from')->setDateTime()->addComment('Thời gian bắt đầu áp dụng')
                ->addColumn('special_to')->setDateTime()->addComment('Thời gian kết thúc')
                ->addColumn('cost')->setDecimal()->unsigned()->addComment('Giá gốc')
                ->addColumn('new_from')->setDate()->addComment('Mới từ thời gian nào')
                ->addColumn('new_to')->setDate()->addComment('Mới từ thời gian nào')
            ->addTable('products_objects')
                ->renameColumn('products_id','product_id')->setInt(11)->notNull()->unsigned()->addComment('Id sản phẩm liên quan')
                ->renameColumn('item_id','object_id')->setInt(11)->unsigned()->notNull()->addComment('ID đối tượng chứa sản phẩm liên quan')
            ->addTable('product_bundle_options')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm cha')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tiêu đề tuỳ chọn')
                ->addColumn('key')->setVarchar(128)->notNull()->addComment('Tiêu đề tuỳ chọn')
                ->addColumn('input_type')->setTinyInt(1)->unsigned()->addComment('Kiểu nhập liệu')
                ->addColumn('required')->setTinyInt(1)->unsigned()->addComment('Bắt buộc hay không')
                ->addColumn('default_id')->setInt(11)->unsigned()->addComment('Sản phẩm default được chọn')
                ->addColumn('order')->setSmallInt(5)->unsigned()->addComment('Thứ tự tuỳ chọn')
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_bundle_items')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('option_id')->setInt(11)->unsigned()->addComment('Id tuỳ chọn')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm con')
                ->addColumn('order')->setSmallInt(5)->unsigned()->addComment('Thứ tự item')
                ->addColumn('default_quantity')->setInt(11)->unsigned()->addComment('Số lượng sản phẩm')
                ->addColumn('user_define')->setTinyInt(1)->unsigned()->addComment('Cho phép người dùng nhập số lượng')
                ->addForeignKey('option_id','id','product_bundle_options')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_options')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('title')->setVarchar(128)->notNull()->addComment('Tiêu đề tuỳ chọn')
                ->addColumn('type')->setTinyInt(1)->unsigned()->addComment('Kiểu nhập liệu')
                ->addColumn('required')->setTinyInt(1)->unsigned()->addComment('Bắt buộc hay không')
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_option_items')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('option_id')->setInt(11)->unsigned()->addComment('Id tuỳ chọn')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Giá tuỳ chọn')
                ->addColumn('price_type')->setTinyInt(1)->defaultValue(1)->unsigned()->addComment('Kiểu phần trăm hoặc cứng')
                ->addColumn('sku')->setVarchar(50)->addComment('Mã sản phẩm')
                ->addForeignKey('option_id','id','product_options')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addColumn('order')->setSmallInt(5)->unsigned()->addComment('Thứ tự item')
            ->addTable('product_option_items_text')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id tuỳ chọn')
                ->addColumn('max_characters')->setSmallInt(5)->unsigned()->notNull()->addComment('Giới hạn ký tự')
                ->addForeignKey('item_id','id','product_option_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_option_items_file')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id tuỳ chọn')
                ->addColumn('allowed_extensions')->setVarchar(128)->addComment('Giới hạn ký tự')
                ->addColumn('max_width')->setSmallInt(5)->unsigned()->addComment('Chiều rộng tối đa')
                ->addColumn('max_height')->setSmallInt(5)->unsigned()->addComment('Chiều cao tối đa')
                ->addForeignKey('item_id','id','product_option_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_option_items_select')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id tuỳ chọn')
                ->addColumn('title')->setVarchar(32)->notNull()->addComment('Tiêu đề tuỳ chọn')
                ->addForeignKey('item_id','id','product_option_items')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.2')
            ->addTable('products')
                // Dropped in version 1.3
                ->addColumn('bought')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Số lần được mua')
                ->addColumn('is_configuration')->setTinyInt(1)->unsigned()->notNull()->defaultValue(0)->addComment('Flag configuration product')
                ->addIndex(['is_configuration'])
            ->addTable('product_configurable_attributes')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm configurable')
                ->addColumn('attribute_id')->setInt(11)->unsigned()->addComment('Thuộc tính sử dụng')
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_configurable_products')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm configurable')
                ->addColumn('item_id')->setInt(11)->unsigned()->addComment('Id sản phẩm con')
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('item_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_user_group_price')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('user_group_id')->setSmallInt(5)->unsigned()->addComment('Id nhóm thành viên')
                ->addColumn('price')->setDecimal()->unsigned()->addComment('Giá bán')
                ->addIndex(['product_id','user_group_id'])
                ->addForeignKey('product_id','id','products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_tier_prices')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('quantity')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Số lượng áp dụng')
                ->addColumn('price')->setDecimal()->unsigned()->notNull()->defaultValue(0)->addComment('Giá áp dụng')
        ->addVersion('1.3')
            ->addTable('products')
                ->dropColumn('bought') // Move this one to tracking table
                ->addIndex('title')->fullText()
                ->addIndex('sku', 'sku_ft')->fullText()
            ->addTable('product_tracking')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('bought')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Số lần được mua')
                ->addColumn('views')->setMediumInt(8)->unsigned()->notNull()->defaultValue(0)->addComment('Số lượt xem')
                ->addColumn('date')->setDate()->addComment('Ngày')
                ->addIndex('product_id')
                ->addIndex('date')
                ->addIndex(['product_id', 'date'])->unique()
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.4')
            ->addTable('products')
                ->addColumn('unit_id')->setSmallInt(5)->unsigned()->addComment('Id đơn vị tính')
                ->addForeignKey('unit_id', 'id', 'product_units')->fkDelete('CASCADE')->fkUpdate('CASCADE')
            ->addTable('product_units')->setPrimaryKey('id')->setSmallInt(5)->unsigned()
                ->addColumn('title')->setVarchar(32)->addComment('Tên đơn vị')
            ->addTable('product_unit_exchanges')
                ->addColumn('product_id')->setInt(11)->unsigned()->addComment('Id sản phẩm')
                ->addColumn('from_unit_id')->setSmallInt(5)->unsigned()->addComment('Id đơn vị 1')
                ->addColumn('to_unit_id')->setSmallInt(5)->unsigned()->addComment('Id đơn vị 2')
                ->addColumn('quantity')->setSmallInt(5)->unsigned()->addComment('Số lượng quy đổi')
                ->addIndex('product_id')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('from_unit_id', 'id', 'product_units')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('to_unit_id', 'id', 'product_units')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ->addVersion('1.4.2')
            ->addTable('products')
                ->dropIndex('sku')
        ->addVersion('1.4.3')
            ->addTable('products')
                ->addIndex(['slug','lang'])->unique()
                ->dropIndex('slug')
		->addVersion('1.4.4')
			->addTable('products')
                ->addColumn('views')->setInt()->unsigned()->notNull()->defaultValue(0)->addComment('Tổng lượt xem')
        ->addVersion('1.5')
            ->addTable('product_owners')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('product_id')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Id Sản phẩm')
                ->addColumn('type')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Admin: 0|Public: 1')
                ->addColumn('owner_id')->setInt(11)->unsigned()->notNull()->defaultValue(0)->addComment('Id người tạo sản phẩm')
                ->addForeignKey('product_id', 'id', 'products')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        ;
        parent::_init();
    }

    public function initData()
    {
        // Some default settings
        VSSetting::s('product_fileinput_show_image', 1);
        VSSetting::s('product_file_image_limit', 20);
	}
}

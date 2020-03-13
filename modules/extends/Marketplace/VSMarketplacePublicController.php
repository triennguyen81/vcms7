<?php
/**
 * Class VSMarketplacePublicController
 * @category Module
 * @package Marketplace
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @author Nam Nguyen (nam.nv@vietsol.net)
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5.3
 */

require_once VS_EXTEND_PATH . 'Product'.DS. 'Type' . DS . 'VSLoader' . PHP_EXT;

class VSMarketplacePublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
        parent::__construct();

        $this->model = VSModel::load($this);

        // Module breadcrumb
        if (VSSetting::s(VSRequest::vs(0) . '_show_module_breadcrumb', 1)) {
            $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), VSRequest::vs(0));
        }
    }

    private function __runProduct($action = '') {
        require_once __DIR__.DS.'Product'.DS.'VSProductController'.PHP_EXT;
        $controllerProduct = VSMarketplaceProductController::getInstance();
        $controllerProduct->view = $this->view;
        $controllerProduct->request = $this->request;

        if(!VSSystem::hasMethod($controllerProduct, $action)) $this->error404();

        $controllerProduct->$action();
    }

    public function postProduct():void {
        $childAction = 'post'.$this->request->vs(2);
        
        $this->__runProduct($childAction);
    }

    /**
     * This action to split new flow to sub-controller that control product functions.
     *
     * @return void
     */
    public function product():void {
        $childAction = $this->request->vs(2);
        
        $this->__runProduct($childAction);
    }

    public function addProduct() {
        VSUserLoginHandler::check();

        // Identify product type
        $productType = VSRequest::vs(2);
        // Simple is default type
        if (empty($productType)
        || !defined('VSProductType::' . VSString::toUpper($productType))) {
            $productType = VSProductType::KEY[VSProductType::SIMPLE];
        }
        
        $productTypeValue = constant('VSProductType::' . VSString::toUpper($productType));

        // View setting
        $this->view->setTitle($this->lang->t('product_add_title', 'Thêm sản phẩm'));
        $this->view->removeNavByIndex(1);
        $this->view->addNav($this->lang->t('product_nav_mine', 'Sản phẩm của tôi'), 'product/mine');

        $this->view->render('Marketplace/Product/form', [
            'productType' => $productTypeValue,
        ]);
    }

    /**
     * Check seller profile
     *
     * @param VSUserEntity $user
     * @return VSMarketplaceEntity
     * @throws VSException
     */
    private function __checkSellerProfile(VSUserEntity $user):VSMarketplaceEntity {
        $sellerProfile = $this->model->loadSellerProfileByUser($user);

        try {
            if(null === $sellerProfile) {
                throw new VSException(
                    'Không tìm thấy tài khoản bán hàng của bạn, vui lòng đăng ký trước khi thực hiện chức năng yêu cầu.',
                    'marketplace_no_seller_account'
                );
            }
    
            if($sellerProfile->getStatus() == 0) {
                throw new VSException(
                    'Tài khoản bán hàng của bạn đang chờ duyệt để thực hiện chức năng yêu cầu',
                    'marketplace_seller_awaiting_approval'
                );
            }
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('user');
        }

        return $sellerProfile;
    }

    public function myProducts(): void
    {
        $user = VSUserLoginHandler::check();
        $profile = $this->__checkSellerProfile($user);

        $modelSellerProduct = VSModel::load($this->model, 'Product');

        $limit = $this->request->get('limit');
        if (empty(intval($limit))) {
            $limit = VSSetting::s('marketplace_product_limit', 20);
        }

        $products = $modelSellerProduct->getBySeller($profile, [
            'limit' => $limit,
        ]);

        VSFileHandler::requestFeatured('Product', VSArray::keys($products));

        $this->view->setTitle($this->lang->t('product_mime_title', 'Sản phẩm'));
        $this->view->removeNavByIndex(1);

        $this->view->render('Marketplace/Product/mine', [
            'products' => $products,
            'limit' => $limit,
        ]);
    }

    public function mySellerProfile()
    {
        $user = VSUserLoginHandler::check();
        $seller = $this->model->loadSellerProfileByUser($user);
        VSFileHandler::request('Marketplace', [$seller->getId()]);

        $this->view->render('Marketplace/Seller/myprofile', [
            'seller' => $user,
            'profile' => $seller,
        ]);
    }

    public function postRegisterSeller()
    {
        $user = VSUserLoginHandler::check();

        $postData = $this->validate->run($this->request->post(), [
            'name' => 'required',
            'email' => 'required|valid_email',
        ], false);

        $errors = $this->validate->getErrors($this);

        // Validating address
        $dataAddress = $this->validate->run($this->request->post('address'), [
            'phone' => 'required',
            'country' => 'required',
            'address' => 'required',
            'city' => 'required',
            'state' => 'required',
            'zip_code' => 'required',
        ]);

        if (false === $dataAddress) {
            $errors = VSArray::merge($errors, $this->validate->getErrors('marketplace_address'));
        }

        if (empty($this->request->post('files'))) {
            $errors[] = $this->lang->t('marketplace_seller_register_no_file', 'Bạn chưa upload hình ảnh ID hoặc Passport, bằng lái');
        }

        // Validating paid account
        $dataPayoneer = $this->validate->run($this->request->post('payoneer'), [
            'name' => 'required',
            'routing_number' => 'required|max_len,5',
            'number' => 'required|exact_len,13',
            // 'type' => 'required',
            // 'currency' => 'required',
            'deposit' => 'required',
        ]);
        
        if (false === $dataPayoneer) {
            $errors = VSArray::merge($errors, $this->validate->getErrors('marketplace_payoneer'));
        }

        // Custom validate for expired month and year
        $dataPayoneer = $this->request->post('payoneer');
        if(empty($dataPayoneer['expire_date']['month'])) {
            $errors[] = $this->lang->t('marketplace_seller_register_empty_month', 'Tháng hết hạng không được để trống');
        }

        if(empty($dataPayoneer['expire_date']['year'])) {
            $errors[] = $this->lang->t('marketplace_seller_register_empty_year', 'Năm hết hạn không được để trống');
        }

        if (empty($errors)) {
            try {
                $postData['user_id'] = $user->getId();

                $this->model->start();
                $seller = $this->model->add($postData);
                $this->model->end();

                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('marketplace_seller_register_success', 'Bạn đã hoàn tất form đăng ký bán hàng trên <b>%s</b>, chúng tôi sẽ xem xét và liên hệ với bạn trong thời gian sớm nhất.'),
                    VSSetting::s('global_website_name')
                ));

                VSRedirect::to('marketplace/mysellerprofile');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('Marketplace/Seller/register.form', [
            'seller' => $this->model->parseInput($this->request->post()),
        ]);
    }

    public function registerSeller()
    {
        VSUserLoginHandler::check();

        $this->view->setTitle($this->lang->t('marketplace_register_seller_title', 'Đăng ký seller'));
        $this->view->render('Marketplace/Seller/register.form');
    }
}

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

require_once VS_EXTEND_PATH . 'Product' . DS . 'Type' . DS . 'VSLoader' . PHP_EXT;
require_once __DIR__ . DS . 'Libraries' . DS . 'VSSeller' . PHP_EXT;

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

    private function __runProduct($action = '')
    {
        require_once __DIR__ . DS . 'Product' . DS . 'VSProductController' . PHP_EXT;
        $controllerProduct = VSMarketplaceProductController::getInstance($this);

        if (!VSSystem::hasMethod($controllerProduct, $action)) $this->error404();
        //ddd($action);
        $controllerProduct->$action();
    }

    public function postProduct(): void
    {
        $childAction = 'post' . $this->request->vs(2);

        $this->__runProduct($childAction);
    }

    /**
     * This action to split new flow to sub-controller that control product functions.
     *
     * @return void
     */
    public function product(): void
    {
        $childAction = $this->request->vs(2);

        $this->__runProduct($childAction);
    }

    public function mySellerProfile()
    {
        $user = VSUserLoginHandler::check();
        $seller = $this->model->loadSellerProfileByUser($user);
        //ddd($seller);
        VSFileHandler::request('Marketplace', [$seller->getId()]);
        //ddd($seller);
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

        // These one moved to Phase 2
        // Validating paid account
        // $dataPayoneer = $this->validate->run($this->request->post('payoneer'), [
        //     'name' => 'required',
        //     'routing_number' => 'required|max_len,5',
        //     'number' => 'required|exact_len,13',
        //     // 'type' => 'required',
        //     // 'currency' => 'required',
        //     'deposit' => 'required',
        // ]);

        // if (false === $dataPayoneer) {
        //     $errors = VSArray::merge($errors, $this->validate->getErrors('marketplace_payoneer'));
        // }

        // Custom validate for expired month and year
        // $dataPayoneer = $this->request->post('payoneer');
        // if(empty($dataPayoneer['expire_date']['month'])) {
        //     $errors[] = $this->lang->t('marketplace_seller_register_empty_month', 'Tháng hết hạng không được để trống');
        // }

        // if(empty($dataPayoneer['expire_date']['year'])) {
        //     $errors[] = $this->lang->t('marketplace_seller_register_empty_year', 'Năm hết hạn không được để trống');
        // }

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
    public function api(): void
    {
        $user = VSUserLoginHandler::check();
        $seller = VSSeller::checkProfile($user);

        $modelAPI = VSModel::load($this->model, 'SellerApi');
        $api = $modelAPI->getBySeller($seller);

        // If API has not been created, auto creating it.
        if (null === $api) {
            try {
                $secretKey = VSString::randomText(64);

                $data = [
                    // Need to push some user data to auto create relationship data
                    'user_id' => $user->getId(),
                    'user_email' => $user->getEmail(),
                    'seller_id' => $seller->getId(),
                    'code' => VSString::toUpper(VSString::randomText(8)),
                    'key' => VSPassword::hash($secretKey)
                ];

                 // E.g: http://gpf.me/rest/marketplace/
                $apiUrl = VSSetting::s('marketplace_pfs_api_url');
                if (empty($apiUrl)) {
                    throw new VSException('API URL is empty');
                }
                // Add function
                $apiUrl .= 'createapi';
                $response = VSRequest::doPost($data, $apiUrl);

                $dataResponse = VSJson::decode($response->body);
                if ($dataResponse['status'] != true) {
                    throw new VSException($dataResponse['message']);
                }

                $modelAPI->start();
                $apiId = $modelAPI->add($data);
                $api = $modelAPI->getItem($apiId);

                VSAlert::setSuccess($dataResponse['message']);
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t(
                        'marketplace_seller_api_create_success',
                        'API key <b>%s</b> vừa được khởi tạo. Vì lý do bảo mật, key được mã hóa khi lưu trên database của chúng tôi, <b><u>vui lòng copy để lưu lại key này</u></b>.'
                    ),
                    $secretKey
                ));

                $modelAPI->end();
            } catch (VSException $e) {
                $modelAPI->back();
                VSAlert::setError($e->message());
            }
        }

        $this->view->render('Marketplace/Seller/api', [
            'api' => $api
        ]);
    }

    /**
     * Generate new API key but keep API code.
     *
     * @return void
     */
    public function getNewKey(): void
    {
        $user = VSUserLoginHandler::check();
        $seller = VSSeller::checkProfile($user);
        
        try {
            $modelAPI = VSModel::load($this->model, 'SellerApi');
            $api = $modelAPI->getBySeller($seller);

            if(null === $api) {
                throw new VSException('API của bạn không tồn tại', 'marketplace_seller_api_not_found');
            }
            // Change new API key
            $secretKey = VSString::randomText(64);

            $data = [
                // Need to push some user data to auto create relationship data
                'user_id' => $user->getId(),
                'user_email' => $user->getEmail(),
                'seller_id' => $seller->getId(),
                'code' => $api->getCode(),
                'key' => VSPassword::hash($secretKey)
            ];

            // E.g: http://gpf.me/rest/marketplace/
            $apiUrl = VSSetting::s('marketplace_pfs_api_url');
            if (empty($apiUrl)) {
                throw new VSException('API URL is empty');
            }

            // Add function
            $apiUrl .= 'newapikey';
            $response = VSRequest::doPost($data, $apiUrl);

            $dataResponse = VSJson::decode($response->body);
            if ($dataResponse['status'] != true) {
                throw new VSException($dataResponse['message']);
            }

            $modelAPI->start();
            $api = $modelAPI->updateSellerAPI($seller,$api->getCode(),$data['key']);

            VSAlert::setSuccess($dataResponse['message']);
            VSAlert::setSuccess(VSString::format(
                $this->lang->t(
                    'marketplace_seller_api_create_success',
                    'API key <b>%s</b> vừa được khởi tạo. Vì lý do bảo mật, key được mã hóa khi lưu trên database của chúng tôi, <b><u>vui lòng copy để lưu lại key này</u></b>.'
                ),
                $secretKey
            ));

            $modelAPI->end();
        } catch (VSException $e) {
            $modelAPI->back();
            VSAlert::setError($e->message());
        }

        $this->view->render('Marketplace/Seller/api', [
            'api' => $api
        ]);
    }
}

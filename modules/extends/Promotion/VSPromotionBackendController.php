<?php
/**
 * Class VSPromotionBackendController
 * @category Module
 * @package Promotion
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSPromotionBackendController extends VSControllerBackend
{
    private static $__instance = null;

    /**
     * getInstance
     * @return $instance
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
        $this->model        = VSModel::getInstance()->load($this);
        $this->modelProduct = VSModel::getInstance()->load('Product');

        $this->modelFile       = VSFile::getInstance();
        $this->modelCouponCode = VSModel::getInstance()->load($this->model, 'CouponCode/');
    }

    /**
     * View promotion detail include report and statistic.
     */
    public function detail() {
        $promotionId = $this->request->vs(2);

        try {
            $promotion = $this->model->getItem($promotionId);
            $modelStatistic = VSModel::getInstance()->load($this->model,"Statistic");
            $statistic = $modelStatistic->loadStatistic($promotion);

            $this->view->make(array(
                'promotion' => $promotion,
                'statistic' => $statistic
            ));
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to("promotion");
        }
    }

    public function postChangeCouponCodeLimit() {
        $couponCodeId = $this->request->post('couponCodeId');
        $limit = $this->request->post('limit');
        $result = array('status' => true);

        try {
            $this->modelCouponCode->editLimit($couponCodeId, $limit);
        }
        catch(VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function search()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'from'   => $this->request->get('from'),
            'to'     => $this->request->get('to')
        );

        try {
            $promotions = $this->model->search($title, array(), $extra);
            $this->view->render('promotion/index', array(
                'promotions'      => $promotions,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('promotion');
        }
    }

    /**
     * Remove object action.
     */
    public function postRemove()
    {
        $objectType = $this->request->vs(2);
        $itemId     = $this->request->post('itemId');
        $promotionId = $this->request->post('promotionId');

        $result = array(
            'status'  => true,
            'message' => "",
        );

        try {
            $promotion = $this->model->getItem($promotionId);
            $this->model->removeObject($promotion->getId(), $objectType, $itemId);
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postIndex() {
        $filters = VSArray::removeEmpty($this->request->post());
        VSRedirect::to("promotion&".VSURL::serialize($filters));
    }

    /**
     * Index action.
     */
    public function index()
    {
        try {
            $filters = VSArray::removeKeys($this->request->get(),array('vs','page'));
            $filters['sort'] = array($this->request->get('sort') => $this->request->get('order'));
            $filters['paging'] = true;

            $promotions = $this->model->getAll($filters);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
            // Reset filters
            $filters = array();
            $filters['sort'] = array($this->request->get('sort') => $this->request->get('order'));
            $filters['paging'] = true;
            $promotions = $this->model->getAll($filters);
        }

        $this->modelCouponCode->getForPromotions($promotions);

        $this->view->make(array(
            'promotions'   => $promotions,
        ));
    }

    /**
     * Rendering form for creating promotion.
     */
    public function create()
    {
        $this->view->renderWithFile('Promotion/form');
    }

    /**
     * Edit form action.
     */
    public function edit()
    {
        $id = intval($this->request->vs(2));

        try {
            $promotion   = $this->model->getItem($id);
            // Get product images if type is coupon codes
            $productImgs = array();
            $productImgs = $this->modelFile->getRepresentative("Product", VSArray::keys($promotion->products()));

            $this->view->renderWithFile('Promotion/form', array(
                'promotion'   => $promotion,
                'productImgs' => $productImgs,
                'listFiles'  => $this->modelFile->getDataByListIds('promotion', $id)
            ), $id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postSave()
    {
        $data = $this->request->post();
        $promotion = $this->_checkRequestId();

        // Parse and validate time
        if (!empty($data['start_date'])) {
            $startTime = VSDateTime::createFromFormat('d/m/Y H:i:s',
                $data['start_date'] . " " . $data['start_time'] . ":00");
        }
        if(!empty($data['end_date'])) {
            $endTime = VSDateTime::createFromFormat('d/m/Y H:i:s',
                $data['end_date'] . " " . $data['end_time'] . ":00");
        }
        if(isset($startTime) && isset($endTime) && $startTime->isLater($endTime)) {
            $errors[] = $this->lang->t('promotion_datetime_error', "Thời gian kết thúc không được nhỏ hơn thời gian bắt đầu");
        }
        // Basic validation
        $data = $this->validate->run($data, array(
            'title'      => 'required',
            'start_date' => 'required',
            'end_date'   => 'required',
        ), false);

        $errors = array();
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if ($data['type'] == VSPromotionType::EARN_COIN
        && false === $promotion) {
            if(!VSModule::checkInstall('Coin')) {
                $errors[] = $this->lang->t('promotion_coin_not_installed', "Module tích luỹ điểm chưa được cài đặt để thực sử dụng loại chương trình khuyến mãi này");
            }

            $productIds = $this->request->post('product_ids');
            if (empty($productIds)) {
                $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
            }
        }

        // Only check if product's empty for coupon code type
        if ($data['type'] == VSPromotionType::COUPON_CODE
        && false === $promotion) {
            $isValidCouponCode = GUMP::is_valid($data['coupon_code'], array(
            	'code' => 'alpha_numeric'
            ));
            if(true !== $isValidCouponCode) {
                $errors[] = $this->lang->t('promotion_coupon_code_invalid', "Định dạng mã coupon không đúng. Mã coupon chỉ được phép sử dụng ký tự 0-9, A-Z, a-z");
            }

            $productIds = $this->request->post('product_ids');
            if (empty($productIds)) {
                $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
            }

            if(empty($data['coupon_code']['code'])) {
                $errors[] = $this->lang->t('promotion_coupon_code_empty', "Bạn chưa tạo mã khuyến mãi");
            }

            if($data['coupon_code']['type'] == VSPromotionCouponCodeType::PRIVATE_CODE) {
                $userIds = $this->request->post('user_ids');
                if(empty($userIds)) {
                    $errors[] = $this->lang->t('promotion_user_empty',"Bạn chưa chọn thành viên nào");
                }
            }
        }

        if (empty($errors)) {
            try {
                $data['start'] = $startTime->toDateTimeString();
                $data['end']   = $endTime->toDateTimeString();

                $title = $this->request->post('title');

                if (false === $promotion) {
                    $promotionId = $this->model->add($data);
                } else {
                    $promotionId = $promotion->getId();
                    $this->model->edit($promotionId, $data);
                }

                if ($fileIds = $this->request->post('hd_file_promotion_ids')) {
                    VSFile::getInstance()->addData($fileIds, 'promotion', $promotionId);
                }

                $msg = sprintf($this->lang->t('promotion_save_success', "Sự kiện %s (#%d) được cập nhật thành công!"), $title, $promotionId);
                VSAlert::setSuccess($msg);
                VSRedirect::to('promotion' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        // Redisplay form with error message
        if (!empty($errors)) {
            VSAlert::setError($errors);
            // Promotion field
            // Current promotion
            $currentPromotion = $promotion;
            $promotion = $this->model->parseEntity($this->request->post(),'promotions_');
            if(isset($startTime)) $promotion->setStart($startTime->toDateTimeString());
            if(isset($endTime)) $promotion->setEnd($endTime->toDateTimeString());
            // Posted product ids
            $productIds = $this->request->post('product_ids');
            // Add products & users from current promotion
            if(false !== $currentPromotion) {
                $promotion->setType($currentPromotion->getType());
                $promotion->setTypeEntity($currentPromotion->typeEntity());
                $promotion->addProducts($currentPromotion->products());
                $promotion->addUsers($currentPromotion->users());
                $productIds = VSArray::add($productIds,$currentPromotion->productIds());
            }

            // Get products & its images
            $products = array();
            $productImgs = array();
            if(!empty($productIds)) {
                $modelProduct = VSModel::getInstance()->load("Product");
                $products = $modelProduct->getByIds($productIds);
                $productImgs = $this->modelFile->getRepresentative("Product", $productIds);
            }
            // Get users
            $users = array();
            $userIds = $this->request->post('user_ids');
            if(!empty($userIds)) {
                $modelUser = VSModel::getInstance()->load("User");
                $users = $modelUser->getByIds($userIds);
            }

            $this->view->renderWithFile('Promotion/form', array(
                'promotion' => $promotion,
                'products' => $products,
                'users' => $users,
                'productImgs' => $productImgs,
            ));
        }
    }

    /**
     * Action called for generate coupon code.
     * @return Json data
     */
    public function generateCouponCode()
    {
        $quantity = $this->request->vs(2);
        if (empty($quantity)) {
            $quantity = 1;
        }

        $codes      = array();
        $codeLength = VSSetting::s('promotion_coupon_code_length', 6);
        for ($i = 0; $i < $quantity; $i++) {
            $codes[] = VSString::randomText($codeLength);
        }

        VSJson::response($codes);
    }

    public function export(){

        $id = intval($this->request->vs(2));

        try {
            $promotion   = $this->model->getItem($id);
            VSFile::exportUserPromotion($promotion->couponCode()->users(),$promotion->couponCode()->getCode());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

    }
}

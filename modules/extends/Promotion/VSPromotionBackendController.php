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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý chương trình KM'), $link);
    }

    /**
     * View promotion detail include report and statistic.
     */
    public function detail()
    {
        $promotionId = $this->request->vs(2);

        try {
            $promotion        = $this->model->getItem($promotionId);
            $modelStatistic   = VSModel::getInstance()->load($this->model, "Statistic");
            $modelCCLogs      = VSModel::getInstance()->load($this->modelCouponCode, 'CouponCodeLog');
            $statistic        = $modelStatistic->loadStatistic($promotion);
            $orderCouponCodes = $modelCCLogs->getCodeByOrder(VSArray::keys($statistic->orders()));

            $collaborators = array();
            if (VSModule::checkInstall('Collaborator')) {
                $collaborators = VSModel::getInstance()->load('Collaborator')->getAll();
            }

            $this->view->make(array(
                'promotion'        => $promotion,
                'statistic'        => $statistic,
                'orderCouponCodes' => $orderCouponCodes,
                'collaborators'    => $collaborators,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to("promotion");
        }
    }

    public function postChangeCouponCodeLimit()
    {
        $couponCodeId = $this->request->post('couponCodeId');
        $limit        = $this->request->post('limit');
        $result       = array('status' => true);

        try {
            $this->modelCouponCode->editLimit($couponCodeId, $limit);
        } catch (VSException $e) {
            VSDebug::logError($e->message());

            $result['status']  = false;
            $result['message'] = $this->lang->t('global_error_parameters', 'Lỗi tham số');
        }

        VSJson::response($result);
    }

    public function postChangeCouponCodeCollaborator()
    {
        $couponCodeId      = $this->request->post('ccid');
        $collaboratorId    = $this->request->post('coid');
        $result            = array('status' => true);
        $modelCollaborator = VSModel::getInstance()->load('Collaborator');

        try {
            $this->modelCouponCode->addObjects($couponCodeId, 'Collaborator', array($collaboratorId));
            $result['name']    = empty($collaboratorId) ? '' : $modelCollaborator->getItem($collaboratorId)->getName();
            $result['message'] = $this->lang->t('promotion_coupon_code_change_collaborator_success', 'Gán mã khuyến mãi cho CTV thành công');
        } catch (VSException $e) {
            $result['status']  = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postFindFreeCollaborator()
    {
        $promotionId       = intval($this->request->post('promotionId'));
        $ccId              = intval($this->request->post('ccid'));
        $modelCollaborator = VSModel::getInstance()->load('Collaborator');

        $result = array(
            'items' => array(
                array(
                    'id'   => 0,
                    'text' => '-- ' . $this->lang->t('promotion_coupon_code_not_collaborator', 'Không chọn') . ' --',
                ),
            ),
        );

        $listCC          = $this->modelCouponCode->getByPromotionId($promotionId, true);
        $collaboratorIds = $this->modelCouponCode->getObjectIds(VSArray::keys($listCC), 'Collaborator');
        $allCollaborator = $modelCollaborator->getAll();
        $collaborators   = $modelCollaborator->getByIds($collaboratorIds);

        foreach ($allCollaborator as $id => $co) {
            if (!array_key_exists($id, $collaborators)) {
                $result['items'][] = array(
                    'id'   => $id,
                    'text' => $co->getName(),
                );
            }
        }

        VSJson::response($result);
    }

    public function search()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'from' => $this->request->get('from'),
            'to'   => $this->request->get('to'),
        );

        try {
            $promotions = $this->model->search($title, array(), $extra);
            $this->view->render('promotion/index', array(
                'promotions' => $promotions,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('promotion');
        }
    }

    /**
     * Remove object action.
     */
    public function postRemove()
    {
        $objectType  = $this->request->vs(2);
        $itemId      = $this->request->post('itemId');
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

    public function postIndex()
    {
        $filters = VSArray::removeEmpty($this->request->post());
        VSRedirect::to("promotion&" . VSURL::serialize($filters));
    }

    /**
     * Index action.
     */
    public function index()
    {
        try {
            $filters           = VSArray::removeKeys($this->request->get(), array('vs', 'page'));
            $filters['sort']   = array($this->request->get('sort') => $this->request->get('order'));
            $filters['paging'] = true;

            $promotions = $this->model->getAll($filters);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            // Reset filters
            $filters           = array();
            $filters['sort']   = array($this->request->get('sort') => $this->request->get('order'));
            $filters['paging'] = true;
            $promotions        = $this->model->getAll($filters);
        }

        $this->modelCouponCode->getForPromotions($promotions);

        $this->view->make(array(
            'promotions' => $promotions,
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
            $promotion = $this->model->getItem($id);
            // ddd($promotion);
            // Get product images if type is coupon codes
            $productImgs = array();
            $productImgs = $this->modelFile->getRepresentative("Product", VSArray::keys($promotion->products()));

            $collaborators = array();
            if (VSModule::checkInstall('Collaborator')) {
                $collaborators = VSModel::getInstance()->load('Collaborator')->getAll();
            }

            $this->view->renderWithFile('Promotion/form', array(
                'promotion'       => $promotion,
                'discountProduct' => $this->model->getDiscountProduct($promotion->getId()),
                'productImgs'     => $productImgs,
                'listFiles'       => $this->modelFile->getDataByListIds('promotion', $id),
                'couponCodes'     => $this->modelCouponCode->getAll($promotion->getId()),
                'collaborators'   => $collaborators,
            ), $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postSave()
    {
        $data      = $this->request->post();
        $promotion = $this->_checkRequestId();

        // Parse and validate time
        if (!empty($data['start_date'])) {
            $startTime = VSDateTime::createFromFormat('d/m/Y H:i:s',
                $data['start_date'] . " " . $data['start_time'] . ":00");
        }
        if (!empty($data['end_date'])) {
            $endTime = VSDateTime::createFromFormat('d/m/Y H:i:s',
                $data['end_date'] . " " . $data['end_time'] . ":00");
        }
        if (isset($startTime) && isset($endTime) && $startTime->isLater($endTime)) {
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
            if (!VSModule::checkInstall('Coin')) {
                $errors[] = $this->lang->t('promotion_coin_not_installed', "Module tích luỹ điểm chưa được cài đặt để thực sử dụng loại chương trình khuyến mãi này");
            }

            $productIds = $this->request->post('product_ids');
            if (empty($productIds)) {
                $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
            }
        }

        // Only check if product's empty for coupon code type
        if ($data['type'] == VSPromotionType::COUPON_CODE
            && $data['coupon_code']['type'] != VSPromotionCouponCodeType::MULTI_CODE
            && false === $promotion) {
            $isValidCouponCode = $this->validate->isValid($data['coupon_code'], array(
                'code' => 'alpha_numeric',
            ));
            if (true !== $isValidCouponCode) {
                $errors[] = $this->lang->t('promotion_coupon_code_invalid', "Định dạng mã coupon không đúng. Mã coupon chỉ được phép sử dụng ký tự 0-9, A-Z, a-z");
            }

            $productIds = $this->request->post('product_ids');
            if (empty($productIds)) {
                $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
            }

            if (empty($data['coupon_code']['code'])) {
                $errors[] = $this->lang->t('promotion_coupon_code_empty', "Bạn chưa tạo mã khuyến mãi");
            }

            if ($data['coupon_code']['type'] == VSPromotionCouponCodeType::PRIVATE_CODE) {
                $userIds = $this->request->post('user_ids');
                if (empty($userIds)) {
                    $errors[] = $this->lang->t('promotion_user_empty', "Bạn chưa chọn thành viên nào");
                }
            }
        }

        // if editing promotion and coupon code type is multi code
        /*if ($promotion !== false && $promotion->typeEntity()->getType() == VSPromotionCouponCodeType::MULTI_CODE) {
        $isValidCouponCode = $this->validate->isValid($data['coupon_code'], array(
        'code' => 'alpha_numeric',
        ));

        if (true !== $isValidCouponCode) {
        $errors[] = $this->lang->t('promotion_coupon_code_invalid', "Định dạng mã coupon không đúng. Mã coupon chỉ được phép sử dụng ký tự 0-9, A-Z, a-z");
        }

        if (empty($data['coupon_code']['code'])) {
        $errors[] = $this->lang->t('promotion_coupon_code_empty', "Bạn chưa tạo mã khuyến mãi");
        }
        }*/

        if (empty($errors)) {
            try {
                $data['start'] = $startTime->toDateTimeString();
                $data['end']   = $endTime->toDateTimeString();
                $title         = $this->request->post('title');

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
                $this->setMessage($msg);
                VSRedirect::to('promotion' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        // Redisplay form with error message
        if (!empty($errors)) {
            $this->setErrors($errors);
            // Promotion field
            // Current promotion
            $currentPromotion = $promotion;
            $promotion        = $this->model->parseEntity($this->request->post(), 'promotions_');
            if (isset($startTime)) {
                $promotion->setStart($startTime->toDateTimeString());
            }

            if (isset($endTime)) {
                $promotion->setEnd($endTime->toDateTimeString());
            }

            // Posted product ids
            $productIds = $this->request->post('product_ids');
            // Add products & users from current promotion
            if (false !== $currentPromotion) {
                $promotion->setType($currentPromotion->getType());
                $promotion->setTypeEntity($currentPromotion->typeEntity());
                $promotion->addProducts($currentPromotion->products());
                $promotion->addUsers($currentPromotion->users());
                $productIds = VSArray::add($productIds, $currentPromotion->productIds());
            }

            // Get products & its images
            $products    = array();
            $productImgs = array();
            if (!empty($productIds)) {
                $modelProduct = VSModel::getInstance()->load('Product');
                $products     = $modelProduct->getByIds($productIds);
                $productImgs  = $this->modelFile->getRepresentative('Product', $productIds);
            }
            // Get users
            $users   = array();
            $userIds = $this->request->post('user_ids');
            if (!empty($userIds)) {
                $modelUser = VSModel::getInstance()->load('User');
                $users     = $modelUser->getByIds($userIds);
            }

            $this->view->renderWithFile('Promotion/form', array(
                'promotion'   => $promotion,
                'products'    => $products,
                'users'       => $users,
                'productImgs' => $productImgs,
                'couponCodes' => $this->modelCouponCode->getAll($promotion->getId()),
            ));
        }
    }

    public function saveCouponCode()
    {
        $id         = intval($this->request->get('id'));
        $code       = $this->request->get('code');
        $couponCode = $this->modelCouponCode->getItem($id);

        if ($couponCode->getId()) {
            $isValidCouponCode = VSValidate::getInstance()->isValid(
                array('code' => $code),
                array('code' => 'alpha_numeric')
            );

            if ($isValidCouponCode !== true) {
                echo $this->lang->t('promotion_coupon_code_invalid', "Định dạng mã coupon không đúng. Mã coupon chỉ được phép sử dụng ký tự 0-9, A-Z, a-z");
            } else {
                $this->modelCouponCode->updateField($couponCode->getId(), 'code', $code);
                echo $this->lang->t('promotion_coupon_code_edit_code_success', 'Sửa mã khuyến mãi thành công');
            }
        } else {
            echo $this->lang->t('promotion_coupon_code_not_found', 'Không tìm thấy mã khuyến mãi này.');
        }
    }

    public function editCouponCode()
    {
        $id         = intval($this->request->vs(2));
        $couponCode = $this->modelCouponCode->getItem($id);
        $promotion  = $this->model->getItem($couponCode->getPromotionId());

        $this->view->render('Promotion/form.code', array(
            'couponCode' => $couponCode,
        ));
    }

    public function deleteCouponCode()
    {
        $id = intval($this->request->vs(2));

        try {
            $couponCode = $this->modelCouponCode->getItem($id);

            $this->modelCouponCode->remove($couponCode->getId());
            $msg = sprintf($this->lang->t('promotion_coupon_code_delete_success', "Đã xóa thành công mã coupon code %s"), $couponCode->getCode());
            $this->setMessage($msg);

            VSRedirect::to(VSRequest::vs(0) . '/edit/' . $couponCode->getPromotionId());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postUpdateCouponCodeLimit()
    {
        $limitModel = VSModel::getInstance()->load($this->modelCouponCode, 'CouponCodeLimit');

        $id    = $this->request->post('pk');
        $value = $this->request->post('value');

        try {
            $limitModel->updateLimit($id, $value);

            VSJson::response(array('status' => true, 'value' => $value));
        } catch (VSException $e) {
            VSJson::response(array(
                'message' => $e->message(),
                'status'  => false,
            ));
        }
    }

    public function postUpdateCouponMultiCode()
    {
        $id    = $this->request->post('pk');
        $value = $this->request->post('value');

        try {
            $this->modelCouponCode->updateField($id, 'code', $value);

            VSJson::response(array('status' => true, 'value' => $value));
        } catch (VSException $e) {
            VSJson::response(array(
                'message' => $e->message(),
                'status'  => false,
            ));
        }
    }

    public function postMultiUpdateCouponCode()
    {
        $promotionId = intval($this->request->vs(2));

        $this->postMultiUpdate('/edit/' . $promotionId, $this->modelCouponCode);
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

    public function export()
    {

        $id = intval($this->request->vs(2));

        try {
            $promotion = $this->model->getItem($id);
            VSFile::exportUserPromotion($promotion->couponCode()->users(), $promotion->couponCode()->getCode());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

    }
}

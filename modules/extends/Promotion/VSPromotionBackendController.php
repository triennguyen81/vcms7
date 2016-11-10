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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelProduct = VSModel::getInstance()->load('Product');

        $this->modelFile     = VSFile::getInstance();
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode/');
    }

    public function index() {
        $this->view->make(array(
            'list'  => $this->model->getAll(),
            'paging' => $this->model->getPagingElements(),
        ));
    }

    public function create()
    {
        $listProduct= $this->modelProduct->getAll();
        $listFiles  = $this->modelFile->getRepresentative('product', array_keys($listProduct));
        $this->view->renderWithFile('Promotion/form', array(
            'types' => VSPromotionType::getTypes(),
            // 'typeCode' => $this->getTypeCode(),
            'listProduct'  => $listProduct,
            'listFiles'  => $listFiles,
        ));
    }

    public function edit()
    {
        $id = intval($this->request->vs(2));

        $idsProduct=$this->model->getObjectById('product',$id);
        $listProduct=$this->modelProduct->getByIds($idsProduct);
        $idsCode=$this->model->getObjectById('code',$id);
        $listCode=$this->modelCode->getByIds($idsCode);

        try {
            $data       = $this->model->getItem($id);
            $arrData    = array(
                'data'       => $data,
                'edit'       => true,
                'type' => $this->getType(),
                'typeCode' => $this->getTypeCode(),
                'products' => $listProduct,
                'listCode' => $listCode,
            );
            $this->view->renderWithFile('Promotion/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postSave()
    {
        $data = $this->validate->run($this->request->post(), array(
            'promotions_title' => 'required',
            'promotions_start_date' => 'required',
            'promotions_end_date' => 'required'
        ), false);

        $errors = array();
        if ($data === false) {
            $errors = $this->validate->getErrors($this);
        }

        if(!empty($data['promotions_start_date'])
        && !empty($data['promotions_end_date'])) {
            $startTime = VSDatetime::createFromFormat('d/m/Y H:i:s',
                $data['promotions_start_date']." ".$data['promotions_start_time'].":00");
            $endTime = VSDatetime::createFromFormat('d/m/Y H:i:s',
                $data['promotions_end_date']." ".$data['promotions_end_time'].":00");

            if($startTime->isLater($endTime)) {
                $errors[] = $this->lang->t('promotion_datetime_error', "Thời gian kết thúc không được nhỏ hơn thời gian bắt đầu");
            }
        }

        // Only check if product's empty for coupon code type
        if($data['promotions_type'] == VSPromotionType::COUPON_CODE) {
            $productIds = $this->request->post('product_ids');
            if(empty($productIds)) {
                $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
            }
        }

        if(empty($errors)) {
            try {
                $data['promotions_start'] = $startTime->toDateTimeString();
                $data['promotions_end'] = $endTime->toDateTimeString();

                $id = $this->request->vs(2);
                $title = $this->request->post('promotions_title');

                if(empty($id)) {
                    $this->model->add($data);
                }
                else $this->model->edit($id,$data);

                $msg = sprintf($this->lang->t('promotion_save_success', "Sự kiện %s (#%d) được cập nhật thành công!"), $title, $id);
                $this->setMessage($msg);
                VSRedirect::to('promotion' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if(!empty($errors)) {
            $this->setErrors($errors);
            $this->view->render('Promotion/form', array(
                'data'       => $this->model->parseEntity($data),
            ));
        }
    }

    /**
     * Action called for generate coupon code.
     * @return Json data
     */
    public function generateCouponCode(){
        $quantity = $this->request->vs(2);
        if(empty($quantity)) $quantity = 1;

        $codes = array();
        $codeLength = VSSetting::s('promotion_coupon_code_length',6);
        for($i=0; $i < $quantity; $i++){
             $codes[]=VSString::randomText($codeLength);
        }

        VSJson::response($codes);
    }
}

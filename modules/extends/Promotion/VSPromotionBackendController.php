<?php
/**
 * Class VSPromotionBackendController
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
        $this->categoryModel = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelFile     = VSFile::getInstance();
        $this->modelCouponCode = VSModel::getInstance()->load($this->model,'CouponCode');
    }
    public function getType(){
        return array(
            1 => $this->lang->t('promotion_type_1', "Cộng điểm"),
            2 => $this->lang->t('promotion_type_2', "Giảm phần trăm"),
            3 => $this->lang->t('promotion_type_3', "Giảm giá trực tiếp"),
        );
    }
   public function getTypeCode(){
        return array(
            1 => $this->lang->t('promotion_type_code_1', "Mã 1 lần"),
            2 => $this->lang->t('promotion_type_code_2', "Mã nhiều lần"),
        );
    }
    public function index() {
        $this->view->make(array(
            'list'  => $this->model->getAll(),
            'type' => $this->getType(),
            'paging' => $this->model->getPagingElements(),
        ));
    }

    public function create()
    {
        $listProduct= $this->modelProduct->getAll();
        $listFiles  = $this->modelFile->getRepresentative('product', array_keys($listProduct));
        $this->view->renderWithFile('Promotion/form', array(
            'types' => VSPromotionType::getTypes(),
            'typeCode' => $this->getTypeCode(),
            'listProduct'  => $listProduct,
            'listFiles'  => $listFiles,
        ));
    }
    public function postNew()
    {
        $data = $this->validate->run($this->request->post(), array(
            'promotions_title' => 'required',
            'promotions_start_date' => 'required',
            'promotions_end_date' => 'required',
        ), false);


        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
            ));
            return;
        }
        //check date time promotion value
        $dateStart = strtotime(VSDatetime::parseInputDate($data['promotions_start_date']));
        $dateEnd = strtotime(VSDatetime::parseInputDate($data['promotions_end_date']));

        if($dateStart< strtotime(date("Y/m/d"))){
            $msg = $this->lang->t('promotion_startday_error', "Ngày bắt đầu không được nhỏ hơn ngày hiện tại");
            $this->setErrors($msg);
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
            ));
            return;
        }
        if( $dateStart > $dateEnd){
            $msg = $this->lang->t('promotion_add_day_error', "Ngày kết thúc không được nhỏ hơn ngày bắt đầu");
            $this->setErrors($msg);
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
            ));
            return;
        }
        //end checking
        try {
            $promotionId = $this->model->add($data);

            if ($promotionId) {
                if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $this->model->addObjects('product', $promotionId, $listProductIds);
                }
                if(VSSession::get('codesPromotion')){
                    $codeIds=array();
                    foreach (VSSession::get('codesPromotion') as $key => $value) {
                        $dataCode['codes_title']=$value;
                        $codeIds[]=$this->modelCode->add($dataCode);
                    }
                    $this->model->addObjects('code', $promotionId, $codeIds);
                }
                // if(VSSession::get('codesPromotionN')){
                //     foreach (VSSession::get('codesPromotionN') as $key => $value) {
                //         $dataCode['codes_title']=$value;
                //         $idCode=$this->modelCode->add($dataCode);
                //         $this->model->addCodesObjects('product', $idCode, $key);
                //     }
                // }
            }

            $msg = $this->lang->t('promotion_add_success', "Thêm sự kiện mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('promotion' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Promotion/form', array(
                'data'       => $this->model->parseEntity($data),
            ));
        }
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

        $productIds = $this->request->post('product_ids');
        if(empty($productIds)) {
            $errors[] = $this->lang->t('promotion_products_empty', "Bạn chưa chọn sản phẩm nào cho chương trình");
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

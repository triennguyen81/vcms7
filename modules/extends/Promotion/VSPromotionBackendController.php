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
        $this->modelCode = VSModel::getInstance()->load($this->model,'Code');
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
                'data'       => $this->model->getEntity($this->request->post()),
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
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        if( $dateStart > $dateEnd){
            $msg = $this->lang->t('promotion_add_day_error', "Ngày kết thúc không được nhỏ hơn ngày bắt đầu");
            $this->setErrors($msg);
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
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
                'data'       => $this->model->getEntity($data),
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
    public function postEdit()
    {
        $paging     = $this->model->getPagingElements();

        $data = $this->validate->run($this->request->post(), array(
            'promotions_title' => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Promotion/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
                'edit'       => true,
            ));
            return;
        }

        $dateStart = DateTime::createFromFormat('d/m/Y', VSRequest::post('promotions_start_date'));
        $dateStart=strtotime($dateStart->format('Y-m-d'));
        $dateEnd = DateTime::createFromFormat('d/m/Y', VSRequest::post('promotions_end_date'));
        $dateEnd =strtotime($dateEnd->format('Y-m-d'));

        if($dateStart< strtotime(date("Y/m/d"))){
            $msg = $this->lang->t('promotion_startday_error', "Ngày bắt đầu không được nhỏ hơn ngày hiện tại");
            $this->setErrors($msg);
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        if( $dateStart > $dateEnd){
            $msg = $this->lang->t('promotion_add_day_error', "Ngày kết thúc không được nhỏ hơn ngày bắt đầu");
            $this->setErrors($msg);
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        $id    = $this->request->post('promotions_id');
        $title = $this->request->post('promotions_title');

        try {
            $this->model->edit($id, $data);

            if ($id) {
                 if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $this->model->addObjects('product', $id, $listProductIds);
                }
                if(VSSession::get('codesPromotion')){
                    $codeIds=array();
                    foreach (VSSession::get('codesPromotion') as $key => $value) {
                        $dataCode['codes_title']=$value;
                        $codeIds[]=$this->modelCode->add($dataCode);
                    }
                    $this->model->addObjects('code', $id, $codeIds);
                }
            }

            $msg = sprintf($this->lang->t('promotion_edit_success', "Sự kiện %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('promotion' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Promotion/form', array(
                'data'       => $data,
                'edit'       => true,
            ), $id);
        }
    }
    public function creatCode(){
        $quantity = VSRequest::vs(2);
        $codes=array();

        for($i=0;$i<$quantity;$i++){
             $codes[]=VSString::randomText(6);
        }

        VSSession::set('codesPromotion',$codes);

        $html=$this->view->render('Promotion/code',array(
            'codes'       => $codes,
        ));

    }
    public function postCreatCodeN(){

        echo "<pre>";
        print_r($this->request->post());
        echo "</pre>";
        exit;
        $listId=$this->request->post()['list_products'];
        $codes=array();
        $listProduct=array();

        foreach ($listId as $key => $value) {
            $codes[$value]=VSString::randomText(6);
            $listProduct[$value]=$this->modelProduct->getItem($value);
        }

        VSSession::set('codesPromotionN',$codes);

        $this->view->render('Promotion/code',array(
            'codes'       => $codes,
            'listProduct'       => $listProduct,
        ));
    }
    public function getItemProduct(){
       $item=$this->modelProduct->getItem(VSRequest::vs(2));
       $file=reset($this->modelFile->getRepresentative('product', array($item->getId())));
       $html=$this->view->render('Promotion/itemproduct',array(
            'item'       => $item,
            'file'       => $file
        ));
    }
}

<?php
/**
 * Class VSEventBackendController
 */

class VSEventBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load('event');
        // $this->modelCode = VSModel::getInstance()->load($this->model,'code');
    }
    public function getType(){
        return array(
            1 => $this->lang->t('event_type_1', "Cộng điểm"),
            2 => $this->lang->t('event_type_2', "Giảm phần trăm"),
            3 => $this->lang->t('event_type_3', "Giảm giá trực tiếp"),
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
        $this->view->renderWithFile('Event/form', array(
            'type' => $this->getType()
        ));
    }
    public function postNew()
    {
        
        $data = $this->validate->run($this->request->post(), array(
            'events_title' => 'required',
            'events_start_date' => 'required',
            'events_end_date' => 'required',
        ), false);


        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }

        $dateStart = DateTime::createFromFormat('d/m/Y', VSRequest::post('events_start_date'));
        $dateStart=strtotime($dateStart->format('Y-m-d'));
        $dateEnd = DateTime::createFromFormat('d/m/Y', VSRequest::post('events_end_date'));
        $dateEnd =strtotime($dateEnd->format('Y-m-d'));
        
        if($dateStart< strtotime(date("Y/m/d"))){
            $msg = $this->lang->t('event_startday_error', "Ngày bắt đầu không được nhỏ hơn ngày hiện tại");
            $this->setErrors($msg);
            $this->view->renderWithFile('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        if( $dateStart > $dateEnd){ 
            $msg = $this->lang->t('event_add_day_error', "Ngày kết thúc không được nhỏ hơn ngày bắt đầu");
            $this->setErrors($msg);
            $this->view->renderWithFile('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        try {
            $eventId = $this->model->add($data);

            if ($eventId) {                

                if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $this->model->addObjects('product', $eventId, $listProductIds);
                }
            }

            $msg = $this->lang->t('event_add_success', "Thêm sự kiện mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('event' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Event/form', array(
                'data'       => $this->model->getEntity($data),
            ));
        }
    }
    public function edit()
    {
        $id = intval($this->request->vs(2));

        try {
            $data       = $this->model->getItem($id);
            $arrData    = array(
                'data'       => $data,
                'edit'       => true,
                'type' => $this->getType()
            );
            $this->view->renderWithFile('Event/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function postEdit()
    {
        $paging     = $this->model->getPagingElements();

        $data = $this->validate->run($this->request->post(), array(
            'events_title' => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
                'edit'       => true,
            ));
            return;
        }

        $dateStart = DateTime::createFromFormat('d/m/Y', VSRequest::post('events_start_date'));
        $dateStart=strtotime($dateStart->format('Y-m-d'));
        $dateEnd = DateTime::createFromFormat('d/m/Y', VSRequest::post('events_end_date'));
        $dateEnd =strtotime($dateEnd->format('Y-m-d'));
        
        if($dateStart< strtotime(date("Y/m/d"))){
            $msg = $this->lang->t('event_startday_error', "Ngày bắt đầu không được nhỏ hơn ngày hiện tại");
            $this->setErrors($msg);
            $this->view->renderWithFile('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        if( $dateStart > $dateEnd){ 
            $msg = $this->lang->t('event_add_day_error', "Ngày kết thúc không được nhỏ hơn ngày bắt đầu");
            $this->setErrors($msg);
            $this->view->renderWithFile('Event/form', array(
                'data'       => $this->model->getEntity($this->request->post()),
            ));
            return;
        }
        $id    = $this->request->post('events_id');
        $title = $this->request->post('events_title');

        try {
            $this->model->edit($id, $data);

            if ($id) {
                 if (VSModule::checkInstall('product') && VSSetting::s(VSRequest::vs(0) . '_link_to_product', 0)) {
                    $listProductIds = VSRequest::post('list_products');
                    $this->model->addObjects('product', $eventId, $listProductIds);
                }
            }

            $msg = sprintf($this->lang->t('event_edit_success', "Sự kiện %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('event' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Article/form', array(
                'data'       => $data,
                'edit'       => true,
            ), $id);
        }
    }
}

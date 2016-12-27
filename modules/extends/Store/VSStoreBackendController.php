<?php
/**
 * Class VSStoreBackendController
 */

class VSStoreBackendController extends VSControllerBackend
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
    }

    public function index() {
        $listStore=$this->model->getAll();
        $outputData = array(
            'list' => $listStore,
        );
        $this->view->make($outputData);
    }
    public function create(){
        $this->view->renderWithFile('Store/form', array(
        ));
    }
    public function postNew(){
        $data=$this->request->post();
         $postData = $this->validate->run($data, array(
            'stores_name' => 'required',
        ), false);
        try {
            $articleId = $this->model->add($data);           

            $msg = $this->lang->t('store_add_success', "Thêm cửa hàng mới thành công!");
            $this->setMessage($msg);
            VSRedirect::to('store' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('store/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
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
                // 'listFiles'  => VSFile::getInstance()->getDataByListIds('article', $id),
            );           

            $this->view->renderWithFile('Store/form', $arrData, $id);
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postEdit()
    {
        $list       = $this->model->getAll();

        // $this->validate->filterRules(array(
        //     'content' => 'basic_tags',
        // ));

        $data = $this->validate->run($this->request->post(), array(
            'stores_name' => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->renderWithFile('Store/form', array(
                'data'       => $this->model->parseEntity($this->request->post()),
                'list'       => $list,
                'edit'       => true,
            ));
            return;
        }
        $id  = $this->request->post('id');
        try {
            $this->model->edit($id, $data);
            
            $msg = sprintf($this->lang->t('store_edit_success', "Cửa hàng %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('store' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->renderWithFile('Store/form', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
                'edit'       => true,
            ), $id);
        }
    }
}

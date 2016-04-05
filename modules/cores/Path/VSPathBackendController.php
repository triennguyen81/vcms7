<?php
/**
 * Class VSPathBackendController
 */

class VSPathBackendController extends VSControllerBackend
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
        $this->view->addNav($this->lang->t('path_nav',"Đường dẫn hệ thống"),'path');
    }

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $value = $this->model->editField($id, $name, $value);
            VSJson::response(array('value'=> $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function postSearch() {
        $this->view->addNav($this->lang->t('path_nav_search',"Tìm đường dẫn"));
        $keyword = $this->request->post('keyword');
        $items = $this->model->search($keyword,array('real','alias','item_slug'));
        $paging  = $this->model->getPagingElements();

        $this->view->render("Path/index", array('items' => $items, 'paging' => $paging));
    }

    

    public function index()
    {
        $this->view->addNav($this->lang->t('path_nav_index',"Danh sách"));
        $items = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        $this->view->make(array('items' => $items, 'paging' => $paging));
    }

    public function postIndex()
    {
        $pathData = $this->validate->run($this->request->post(), array(
            'paths_real' => 'required',
            'paths_alias'  => 'required',
        ));

        $paths = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        if ($pathData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'pathdata' => $this->model->getEntity($this->request->post()),
                'items'    => $paths,
                'paging'     => $paging,
            ));
            return;
        }

        try {
            $this->model->add($pathData);
            $msg = $this->lang->t('path_add_success', "Thêm đường dẫn mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'pathdata' => $pathData,
                'items'    => $paths,
                'paging'     => $paging,
            ));
        }
    }
}

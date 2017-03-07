<?php
/**
 * Class VSRestBackendController
 * @category Module
 * @package Rest
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSRestBackendController extends VSControllerBackend
{
    private static $__instance = null;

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
        $this->model               = VSModel::getInstance()->load($this);
    }

    public function postEdit() {
        $data = $this->validate->run($this->request->post(), array(
            'rests_name' => 'required',
            'rests_secure'  => 'required',
        ), false);

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Rest/index',array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'paging'     => $paging,
                'edit' => true
            ));
            return;
        }

        $id = $this->request->post('rests_id');

        try {
            $item = $this->model->getItem($id);
            $this->model->edit($id, $data);

            $msg = sprintf($this->lang->t('rest_edit_success', "Chỉnh sửa thông tin REST %s thành công"),$item->getName());
            $this->setMessage($msg);
            VSRedirect::to('rest');
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->model->getEntity($data),
                'list'    => $list,
                'paging'     => $paging,
            ));
        }
    }

    public function edit() {
        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();
        $item = $this->model->getItem($this->request->vs(2));

        $this->view->render('Rest/index',array(
            'data' => $item,
            'list' => $list,
            'paging' => $paging,
            'edit' => true
        ));
    }

    public function postIndex() {
        $data = $this->validate->run($this->request->post(), array(
            'rests_name' => 'required',
            'rests_secure'  => 'required',
        ), false);

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'paging'     => $paging,
            ));
            return;
        }

        try {
            $this->model->add($data);

            $msg = $this->lang->t('rest_add_success', "Thêm REST mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('rest');
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->model->getEntity($data),
                'list'    => $list,
                'paging'     => $paging,
            ));
        }
    }

    /**
     * Generate alphanumeric text, length 32.
     */
    public function generateSecure() {
        $string = VSString::randomText(32);
        echo $string;
        exit();
    }

    public function index()
    {
        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        $this->view->make(array(
            'list' => $list,
            'paging' => $paging
        ));
    }
}

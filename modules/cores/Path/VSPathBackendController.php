<<<<<<< HEAD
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
        $this->view->addNav($this->lang->t('path_nav', "Đường dẫn hệ thống"), 'path');
    }

    public function switchView()
    {
        $view = VSSession::get('path_view_type');
        if ($view != 'content') {
            VSSession::set('path_view_type', 'content');
        } else {
            VSSession::set('path_view_type', 'redirect');
        }

        VSRedirect::to('path');
    }

    public function postAlias()
    {
        //$real = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $real        = $this->request->post('view');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');

        if ($destination == 'new') {
            if (empty($newInput)) {
                $this->setErrors($this->lang->t('path_no_input_new', "Bạn phải nhập vào đường dẫn mới"));
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->setValidate();
            $this->model->addByAlias($real, $alias);
            $msg = $this->lang->t('path_update_success', "Hệ thống đường dẫn được cập nhật thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Path/alias', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function postReal()
    {
        $real        = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $list        = $this->model->getAllByReal($real);
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');

        if ($destination == 'new') {
            if (empty($newInput)) {
                $this->setErrors($this->lang->t('path_no_input_new', "Bạn phải nhập vào đường dẫn mới"));
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->setValidate();
            $this->model->addByReal($real, $alias);
            $msg = $this->lang->t('path_update_success', "Hệ thống đường dẫn được cập nhật thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Path/real', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function confirm()
    {
        $type = $this->request->vs(2);

        $real       = VSSession::get('path_real');
        $alias      = VSSession::get('path_alias');
        $inputReal  = VSSession::get('path_input_real');
        $inputAlias = VSSession::get('path_input_alias');

        switch ($type) {
            case 'real':
                $list   = $this->model->getAllByReal($real);
                $render = "Path/real";
                break;
            case 'alias':
                $list   = $this->model->getAllByReal($alias);
                $render = "Path/alias";
                break;
        }

        $this->view->render($render, array(
            'list'       => $list,
            'real'       => $real,
            'alias'      => $alias,
            'inputreal'  => $inputReal,
            'inputalias' => $inputAlias,
            'redirect'   => VSPath::REDIRECT,
        ));
    }

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $value = $this->model->editField($id, $name, $value);
            VSJson::response(array('value' => $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t('path_nav_search', "Tìm đường dẫn"));
        $keyword = $this->request->post('keyword');
        $list    = $this->model->search($keyword, array('real', 'alias', 'item_slug'));
        $paging  = $this->model->getPagingElements();

        $this->view->render("Path/index", array(
            'list'        => $list,
            'paging'      => $paging,
            'nonredirect' => VSPath::NON_REDIRECT,
        ));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('path_nav_index', "Danh sách"));
        $list   = $this->model->getAll();
        $paging = $this->model->getPagingElements();

        $this->view->make(array(
            'list'        => $list,
            'paging'      => $paging,
            'nonredirect' => VSPath::NON_REDIRECT,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'paths_real'  => 'required',
            'paths_alias' => 'required',
        ));

        $list   = $this->model->getAll();
        $paging = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'        => $this->model->getEntity($this->request->post()),
                'list'        => $list,
                'paging'      => $paging,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
            return;
        }

        try {
            $data = $this->model->validate($data['paths_real'], $data['paths_alias']);
            if ($data !== true) {
                $this->model->add($data);
            }
            $msg = $this->lang->t('path_add_success', "Thêm đường dẫn mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'        => $this->model->getEntity($data),
                'list'        => $list,
                'paging'      => $paging,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
        }
    }
}
=======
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
        $this->view->addNav($this->lang->t('path_nav', "Đường dẫn hệ thống"), 'path');
    }

    public function switchView()
    {
        $view = VSSession::get('path_view_type');
        if ($view != 'content') {
            VSSession::set('path_view_type', 'content');
        } else {
            VSSession::set('path_view_type', 'redirect');
        }

        VSRedirect::to('path');
    }

    public function postAlias()
    {
        //$real = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $real        = $this->request->post('view');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');

        if ($destination == 'new') {
            if (empty($newInput)) {
                $this->setErrors($this->lang->t('path_no_input_new', "Bạn phải nhập vào đường dẫn mới"));
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/alias', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->setValidate();
            $this->model->addByAlias($real, $alias);
            $msg = $this->lang->t('path_update_success', "Hệ thống đường dẫn được cập nhật thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Path/alias', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function postReal()
    {
        $real        = $this->request->post('real');
        $alias       = $this->request->post('alias');
        $destination = $this->request->post('destination');
        $newInput    = $this->request->post('input_new');
        $list        = $this->model->getAllByReal($real);
        $inputReal   = VSSession::get('path_input_real');
        $inputAlias  = VSSession::get('path_input_alias');
        // ddd($real, $alias, $destination, $newInput, $inputReal, $inputAlias);

        if ($destination == 'new') {
            if (empty($newInput)) {
                $this->setErrors($this->lang->t('path_no_input_new', "Bạn phải nhập vào đường dẫn mới"));
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
            // Change alias to new input
            $alias = $newInput;

            try {
                $this->model->validate($real, $alias);
            } catch (VSException $e) {
                $this->view->render('Path/real', array(
                    'list'       => $list,
                    'real'       => $real,
                    'alias'      => $alias,
                    'inputreal'  => $inputReal,
                    'inputalias' => $inputAlias,
                    'redirect'   => VSPath::REDIRECT,
                ));
                return;
            }
        } else {
            $alias = $destination;
        }

        try {
            $this->model->setValidate();
            $this->model->addByReal($real, $alias);
            $msg = $this->lang->t('path_update_success', "Hệ thống đường dẫn được cập nhật thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Path/real', array(
                'list'       => $list,
                'real'       => $real,
                'alias'      => $alias,
                'inputreal'  => $inputReal,
                'inputalias' => $inputAlias,
                'redirect'   => VSPath::REDIRECT,
            ));
        }
    }

    public function confirm()
    {
        $type = $this->request->vs(2);

        $real       = VSSession::get('path_real');
        $alias      = VSSession::get('path_alias');
        $inputReal  = VSSession::get('path_input_real');
        $inputAlias = VSSession::get('path_input_alias');

        switch ($type) {
            case 'real':
                $list   = $this->model->getAllByReal($real);
                $render = "Path/real";
                break;
            case 'alias':
                $list   = $this->model->getAllByReal($alias);
                $render = "Path/alias";
                break;
        }

        $this->view->render($render, array(
            'list'       => $list,
            'real'       => $real,
            'alias'      => $alias,
            'inputreal'  => $inputReal,
            'inputalias' => $inputAlias,
            'redirect'   => VSPath::REDIRECT,
        ));
    }

    public function postUpdateField()
    {
        $id    = $this->request->post('pk');
        $name  = $this->request->post('name');
        $value = $this->request->post('value');

        try {
            $value = $this->model->editField($id, $name, $value);
            VSJson::response(array('value' => $value));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function postSearch()
    {
        $this->view->addNav($this->lang->t('path_nav_search', "Tìm đường dẫn"));
        $keyword = $this->request->post('keyword');
        $list    = $this->model->search($keyword, array('real', 'alias', 'item_slug'));
        $paging  = $this->model->getPagingElements();

        $this->view->render("Path/index", array(
            'list'        => $list,
            'paging'      => $paging,
            'nonredirect' => VSPath::NON_REDIRECT,
        ));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('path_nav_index', "Danh sách"));
        $list   = $this->model->getAll();
        $paging = $this->model->getPagingElements();

        $this->view->make(array(
            'list'        => $list,
            'paging'      => $paging,
            'nonredirect' => VSPath::NON_REDIRECT,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'paths_real'  => 'required',
            'paths_alias' => 'required',
        ));

        $list   = $this->model->getAll();
        $paging = $this->model->getPagingElements();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data'        => $this->model->getEntity($this->request->post()),
                'list'        => $list,
                'paging'      => $paging,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
            return;
        }

        try {
            $data = $this->model->validate($data['paths_real'], $data['paths_alias']);
            if ($data !== true) {
                $this->model->add($data);
            }
            $msg = $this->lang->t('path_add_success', "Thêm đường dẫn mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('path');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data'        => $this->model->getEntity($data),
                'list'        => $list,
                'paging'      => $paging,
                'edit'        => true,
                'nonredirect' => VSPath::NON_REDIRECT,
            ));
        }
    }
}
>>>>>>> 64722b36a35888b47a721b046d85af430aa1a85f

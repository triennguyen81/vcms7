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
    }

    public function postEdit()
    {
        if ($this->request->post('cancel')) {
            VSRedirect::to('helper');
            return;
        }

        $paths = $this->model->getAll();
        $this->validate->filterRules(array(
            'helpers_content' => 'basic_tags',
        ));
        $pathData = $this->validate->run($this->request->post(), array(
            'helpers_title' => 'required',
            'helpers_path'  => 'required',
        ), false);
        if ($pathData === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('helper/index', array(
                'pathdata' => $this->model->getEntity($this->request->post()),
                'items'    => $paths,
                'edit'       => true,
                'paging'     => $paging,
            ));
            return;
        }

        $helperId = $this->request->post('helpers_id');

        try {
            $helper = $this->model->getItem($helperId);
            $this->model->edit($helperId, $pathData);
            $msg = sprintf($this->lang->t('path_edit_success', "Nội dung hướng dẫn %s (#%d) được cập nhật thành công"),
                $helper->getTitle(), $helperId);
            $this->setMessage($msg);
            VSRedirect::to('helper');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('helper/index', array(
                'pathdata' => $pathData,
                'items'    => $paths,
                'edit'       => true,
                'paging'     => $paging,
            ));
        }
    }

    public function edit()
    {
        $helperId = $this->request->vs(2);

        try {
            $helper  = $this->model->getItem($helperId);
            $paths = $this->model->getAll();
            $paging  = $this->model->getPagingElements();
            $this->view->render('helper/index', array(
                'items'    => $paths,
                'pathdata' => $helper,
                'edit'       => true,
                'paging'     => $paging,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('helper');
        }
    }

    public function index()
    {
        $items = $this->model->getAll();
        $paging  = $this->model->getPagingElements();

        $this->view->make(array('items' => $items, 'paging' => $paging));
    }

    public function postIndex()
    {
        $pathData = $this->validate->run($this->request->post(), array(
            'paths_real' => 'required',
            'paths_alias'  => 'required',
        ), false);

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
            $pathData['paths_languages_id'] = $this->lang->getContentLanguage()->getId();
            $pathData['paths_item_slug'] = '@global';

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

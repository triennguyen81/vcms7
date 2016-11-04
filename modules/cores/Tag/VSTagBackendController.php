<?php
/**
 * Class VSTagBackendController
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS GroupGroup
 * @version 1.0
 */
class VSTagBackendController extends VSControllerBackend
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
        $this->model = VSModel::getInstance()->load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('tag_index_header', 'Quản lý thẻ nội dung'), $link);
    }

    public function postUpdateField($model = '')
    {
        $name = $this->request->post('name');
        // Normal text update, just pass to parent
        if ($name != 'tags_slug') {
            parent::postUpdateField();
            return;
        }

        $id    = $this->request->post('pk');
        $value = $this->request->post('value');
        try {
            $newValue = $this->model->editSlug($id, $value);
            VSJson::response(array('value' => $newValue));
        } catch (VSException $e) {
            VSJson::response(array('status' => 'error', 'msg' => $e->message()));
        }
    }

    public function index()
    {
        $list = $this->model->getAll();
        $this->view->render('Tag/index', array(
            'list'   => $list,
            'paging' => $this->model->getPagingElements(),
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'tags_name' => 'required',
            'tags_slug' => 'required',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->parseEntity($this->request->post());
            $this->view->render('Tag/index', array(
                'data'   => $item,
                'list'   => $list,
                'paging' => $this->model->getPagingElements(),
            ));
            return;
        }

        try {
            $id  = $this->model->add($data);
            $msg = sprintf($this->lang->t('tags_add_success', "Thêm thẻ %s mới thành công!"), $data['tags_name']);
            $this->setMessage($msg);
            VSRedirect::to('tag');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('tag/index', array(
                'data' => $this->model->parseEntity($data),
                'list' => $list,
            ));
        }
    }

    public function edit()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
            $list = $this->model->getAll();
            $this->view->render('Tag/index', array(
                'list'   => $list,
                'data'   => $data,
                'edit'   => true,
                'paging' => $this->model->getPagingElements(),
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('tag');
        }
    }

    public function postEdit()
    {
        $list = $this->model->getAll();

        $data = $this->validate->run($this->request->post(), array(
            'tags_name' => 'required',
            'tags_slug' => 'required',
        ));

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('Tag/index', array(
                'data'   => $this->model->parseEntity($this->request->post()),
                'list'   => $list,
                'paging' => $this->model->getPagingElements(),
                'edit'   => true,
            ));
            return;
        }

        $id    = $data['tags_id'];
        $title = $data['tags_name'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('tags_edit_success', "Thẻ %s (#%d) được cập nhật thành công!"), $title, $id);
            $this->setMessage($msg);
            VSRedirect::to('tag');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('Tag/index', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }
}

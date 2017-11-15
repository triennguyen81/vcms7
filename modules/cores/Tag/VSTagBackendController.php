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
        $this->model = VSModel::load($this);

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('tag_index_header', 'Quản lý thẻ nội dung'), $link);
    }

    public function postSearch() {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search() {
        $keyword = $this->request->get('keyword');

        try {
            $tags = $this->model->getAll(array(
                'search' => $keyword,
                'count' => true
            ));

            $this->view->render('tag/index', array(
                'tags'         => $tags
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('tag');
        }
    }

    /**
     * Tag suggestion from remote data.
     * Called from themes/Admin/input.js.tpl
     */
    public function suggest() {
        $result = array();
        try {
            $keyword = $this->request->get('keyword');

            $tags = $this->model->suggest($keyword);

            foreach($tags as $tag) {
                $item['id'] = $tag->getName();
                $item['text'] = $tag->getName();
                $result['items'][] = $item;
            }
        }
        catch(VSException $e) {

        }

        $result['total'] = $this->model->getTotalRows();

        VSJson::response($result);
    }

    public function postUpdateField($model = '')
    {
        $name = $this->request->post('name');
        // Normal text update, just pass to parent
        if ($name != 'slug') {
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
        $tags = $this->model->getAll(array(
            'paging' => true,
            'count' => true
        ));

        $this->view->render('Tag/index', array(
            'tags'   => $tags,
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'name' => 'required',
            'slug' => 'required',
        ));

        $list = $this->model->getAll();

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $item = $this->model->parseEntity($this->request->post());
            $this->view->render('Tag/index', array(
                'data'   => $item,
                'list'   => $list,
            ));
            return;
        }

        try {
            $id  = $this->model->add($data);
            $msg = sprintf($this->lang->t('add_success', 'Thêm thẻ %s mới thành công!'), $data['name']);
            VSAlert::setSuccess($msg);
            VSRedirect::to('tag');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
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
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('tag');
        }
    }

    public function postEdit()
    {
        $list = $this->model->getAll();

        $data = $this->validate->run($this->request->post(), array(
            'name' => 'required',
            'slug' => 'required',
        ));

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Tag/index', array(
                'data'   => $this->model->parseEntity($this->request->post()),
                'list'   => $list,
                'edit'   => true,
            ));
            return;
        }

        $id    = $data['id'];
        $title = $data['name'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('edit_success', 'Thẻ %s (#%d) được cập nhật thành công!'), $title, $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('tag');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Tag/index', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }
}

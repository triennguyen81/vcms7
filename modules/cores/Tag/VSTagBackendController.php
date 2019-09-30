<?php
/**
 * Class VSTagBackendController
 * @category Module
 * @package Tag
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS GroupGroup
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

    public function search() {
        $keyword = $this->request->get('keyword');

        try {
            $tags = $this->model->getAll(array(
                'search' => $keyword,
                'count' => true
            ));

            $this->view->render('Tag/all', array(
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
        $result = [];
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
            VSJson::response(['value' => $newValue]);
        } catch (VSException $e) {
            VSJson::response(['status' => 'error', 'msg' => $e->message()]);
        }
    }

    public function all() {
        $tags = $this->model->getAll(array(
            'paging' => true,
            'count' => true
        ));

        $this->view->render('Tag/all', array(
            'tags'   => $tags,
        ));
    }

    public function index() {
        $this->all();
    }

    public function postSave()
    {
        $data = $this->validate->run($this->request->post(), array(
            'name' => 'required',
            'slug' => 'required',
        ));
        $id    = 0;
        $edit  = false;
        $list  = $this->model->getAll();
        $id    = $data['id'];
        $title = $data['name'];
        if ($id != 0) {
            $edit = true;
        }
        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $item = $this->model->parseInput($this->request->post());
            $this->view->render('Tag/all', array(
                'data' => $item,
                'tags' => $list,
                'edit' => $edit,
            ));
            return;
        }

        try {
            if ($id == 0) {
                $id  = $this->model->add($data);
                $msg = sprintf($this->lang->t('add_success', 'Thêm thẻ %s mới thành công!'), $data['name']);
                VSAlert::setSuccess($msg);
                VSRedirect::to('tag/all');
            }
            else{
                $this->model->edit($id, $data);
                $msg = sprintf($this->lang->t('edit_success', 'Thẻ %s (#%d) được cập nhật thành công!'), $title, $id);
                VSAlert::setSuccess($msg);
                VSRedirect::to('tag/all');
            }
            
            
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Tag/all', array(
                'data' => $this->model->parseInput($data),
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
            //echo '<pre>';  print_r($list); echo'</pre>';
            $this->view->render('Tag/all', array(
                'tags'   => $list,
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
            $this->view->render('Tag/all', array(
                'data'   => $this->model->parseInput($this->request->post()),
                'list'   => $list,
                'edit'   => true,
            ));
            return;
        }

        $id    = $this->request->vs(2);
        $title = $data['name'];

        try {
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('edit_success', 'Thẻ %s (#%d) được cập nhật thành công!'), $title, $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('tag/all');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Tag/all', array(
                'data' => $data,
                'list' => $list,
                'edit' => true,
            ));
        }
    }
}

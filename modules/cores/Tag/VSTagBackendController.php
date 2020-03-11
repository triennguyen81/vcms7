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
        $tags = $this->model->getAll([
            'paging' => true,
            'count' => true
        ]);

        $this->view->render('Tag/all', [
            'tags'   => $tags
        ]);
    }

    public function index() {
        $this->all();
    }

    public function postSave()
    {
        $tag = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), [
            'name' => 'required',
            'slug' => 'required',
        ], false);
        
        $errors = $this->validate->getErrors($this);
        
        if(empty($errors)) {
            try {
                $this->model->start();

                if (null === $tag) {
                    $tagId  = $this->model->add($data);
                    $tag = $this->model->getItem($tagId);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('tag_add_success', 'Thêm thẻ <b>%s</b> (#%d) mới thành công!'),
                        $tag->getName(), $tag->getId()
                    ));
                }
                else {
                    $this->model->edit($tag->getId(), $data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('tag_edit_success', 'Thẻ <b>%s</b> (#%d) được cập nhật thành công!'),
                        $tag->getName(), $tag->getId()
                    ));
                }
                
                $this->model->end();
                
                VSRedirect::to('tag/all');
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('Tag/all', [
            'tag' => $this->model->parseInput($this->request->post()),
            'tags' => $this->model->getAll([ 'paging' => true ])
        ]);
    }

    public function edit()
    {
        $tag = $this->_checkRequestId();

        try {
            $this->view->render('Tag/all', [
                'tags'   => $this->model->getAll([ 'paging' => true ]),
                'tag'   => $tag
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());

            VSRedirect::to('tag/all');
        }
    }
}

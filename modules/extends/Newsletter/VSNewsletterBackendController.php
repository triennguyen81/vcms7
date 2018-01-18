<?php
/**
 * Class VSNewsletterBackendController
 */

class VSNewsletterBackendController extends VSControllerBackend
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

        $this->model         = VSModel::load($this);
        $this->modelCategory = VSModel::load('Category');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));

        $this->view->make(array(
            'list'       => $this->model->getAll(),
            'categories' => $categories,
        ));
    }

    public function edit()
    {
        $id = intval(VSRequest::vs(2));

        try {
            $item       = $this->model->getItem($id);
            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $this->view->render('Newsletter/index', array(
                'item'       => $item,
                'list'       => $this->model->getAll(),
                'categories' => $categories,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postSave()
    {
        $item = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'link'  => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();

                if ($item !== false) {
                    $this->model->edit($item->getId(), $data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('newsletter_edit_success', 'Nội dung bản tin <b>%s (#%d)</b> được cập nhật thành công!'),
                        $item->getTitle(), $item->getId()
                    ));
                } else {
                    $itemId = $this->model->add($data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('article_add_success', 'Thêm nội dung mới <b>%s (#%d)</b> cho bản tin thành công!'),
                        $data['title'], $itemId
                    ));
                }

                $this->model->end();

                VSRedirect::to(VSRequest::vs(0) . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $this->model->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $categories = $this->modelCategory->getByModule($this->request->vs(0));

            $this->view->render('Newsletter/index', array(
                'item'       => $this->model->parseInput($this->request->post()),
                'categories' => $categories,
                'list'       => $this->model->getAll(),
            ));
        }
    }
}

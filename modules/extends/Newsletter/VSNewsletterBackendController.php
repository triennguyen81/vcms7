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
        $this->modelContent  = VSModel::load($this->model, 'Content');
        $this->modelCategory = VSModel::load('Category');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_nav', ucfirst(VSRequest::vs(0))), $link);
    }

    public function index()
    {
        $this->view->make(array(
            'list' => $this->model->getAll(),
        ));
    }

    public function edit()
    {
        $id = intval(VSRequest::vs(2));

        try {
            $item = $this->model->getItem($id);

            $this->view->render('Newsletter/index', array(
                'item' => $item,
                'list' => $this->model->getAll(),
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
            'intro' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->model->start();

                if ($item !== false) {
                    $this->model->edit($item->getId(), $data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('newsletter_edit_success', 'Bản tin <b>%s (#%d)</b> được cập nhật thành công!'),
                        $item->getTitle(), $item->getId()
                    ));
                } else {
                    $itemId = $this->model->add($data);

                    VSAlert::setSuccess($this->lang->t('newsletter_add_success', 'Thêm bản tin mới thành công!'));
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
            $this->view->render('Newsletter/index', array(
                'item' => $this->model->parseInput($this->request->post()),
                'list' => $this->model->getAll(),
            ));
        }
    }

    public function contents()
    {
        $id = intval(VSRequest::vs(2));

        try {
            $newsletter = $this->model->getItem($id);
            $this->model->loadObjects('Article', array($newsletter->getId() => $newsletter));
            if (!empty($newsletter->getObjects('Article'))) {
                VSFileHandler::requestFeatured('Article', VSArray::keys($newsletter->getObjects('Article')));
            }

            $categories = $this->modelCategory->getByModule('Newsletter');
            VSArray::shift($categories);

            $this->modelContent->loadByCategories($categories, $newsletter->getId());

            $this->view->addNav($newsletter->getTitle(), 'newsletter/edit/' . $newsletter->getId() . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            $this->view->render('Newsletter/contents.index', array(
                'categories' => $categories,
                'newsletter' => $newsletter,
                'objects'    => $this->model->getOrderObjects($newsletter->getId(), 'Article'),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function contentsEdit()
    {
        $contentId    = intval(VSRequest::vs(2));
        $newsletterId = intval(VSRequest::vs(3));

        try {
            $newsletter = $this->model->getItem($newsletterId);
            $this->model->loadObjects('Article', array($newsletter->getId() => $newsletter));
            if (!empty($newsletter->getObjects('Article'))) {
                VSFileHandler::requestFeatured('Article', VSArray::keys($newsletter->getObjects('Article')));
            }

            $item       = $this->modelContent->getItem($contentId);
            $categories = $this->modelCategory->getByModule('Newsletter');
            VSArray::shift($categories);

            $this->modelContent->loadByCategories($categories, $newsletter->getId());

            $this->view->addNav($newsletter->getTitle(), 'newsletter/edit/' . $newsletter->getId() . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            $this->view->render('Newsletter/contents.index', array(
                'item'       => $item,
                'contents'   => $this->modelContent->getAll($newsletter->getId()),
                'categories' => $categories,
                'newsletter' => $newsletter,
                'objects'    => $this->model->getOrderObjects($newsletter->getId(), 'Article'),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postContentsSave()
    {
        $newsletterId = $this->request->post('newsletter_id');

        try {
            $newsletter = $this->model->getItem($newsletterId);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $item = $this->_checkRequestId($this->modelContent);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'link'  => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $this->modelContent->start();

                if ($item !== false) {
                    $this->modelContent->edit($item->getId(), $data);

                    VSAlert::setSuccess(VSString::format($this->lang->t('newsletter_contents_edit_success', 'Nội dung <b>%s (#%d)</b> của bản tin <b>%s (#%d)</b> được cập nhật thành công!'),
                        $item->getTitle(), $item->getId(), $newsletter->getTitle, $newsletter->getId()));
                } else {
                    $itemId = $this->modelContent->add($data);

                    VSAlert::setSuccess(VSString::format($this->lang->t('newsletter_contents_add_success', 'Thêm nội dung mới cho bản tin <b>%s (#%d)</b> thành công!')),
                        $newsletter->getTitle(), $newsletter->getId());
                }

                $this->modelContent->end();

                VSRedirect::to('newsletter/contents/' . $newsletter->getId());
            } catch (VSException $e) {
                $this->modelContent->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            $this->view->render('Newsletter/contents.index', array(
                'item'       => $this->model->parseInput($this->request->post()),
                'contents'   => $this->modelContent->getAll($newsletter->getId()),
                'categories' => $this->modelCategory->getByModule('Newsletter'),
                'newsletter' => $newsletter,
            ));
        }
    }

    public function postMultiUpdateContents()
    {
        try {
            $newsletter = $this->model->getItem($this->request->vs(2));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->postMultiUpdate('/contents/' . $newsletter->getId(), $this->modelContent);
    }

    public function postUpdateContentField()
    {
        $this->postUpdateField($this->modelContent);
    }

    public function contentsDelete()
    {
        $this->delete($this->modelContent);
    }

    public function postMultiUpdateObjects()
    {
        try {
            $newsletter = $this->model->getItem($this->request->vs(2));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $postData = $this->request->post();

        if (isset($postData['action_multi_change_order']) && !empty($postData['object'])) {
            if (isset($postData['hdId']) && !empty($postData['hdId'])) {
                foreach ($postData['hdId'] as $k => $v) {
                    $this->model->updateObjectOrder($newsletter->getId(), $postData['object'], intval($v), intval($postData['chkOrder'][$k]));
                }

                VSAlert::setSuccess($this->lang->t('global_multi_change_order_success', 'Cập nhập thứ tự thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_change_order_empty', 'Không có đối tượng nào được chọn để cập nhật thứ tự.'));
            }
        }

        if (!empty($postData['action_multi_delete']) && !empty($postData['object'])) {
            if (isset($postData['chkId']) && !empty($postData['chkId'])) {
                $this->model->removeObjects($newsletter->getId(), $postData['object'], $postData['chkId']);

                VSAlert::setSuccess($this->lang->t('global_multi_delete_success', 'Xóa các đối tượng đã chọn thành công.'));
            } else {
                VSAlert::setError($this->lang->t('global_multi_delete_empty', 'Không có đối tượng nào được chọn để xóa.'));
            }
        }

        VSRedirect::to('newsletter/contents/' . $newsletter->getId());
    }

    public function postAddObjects()
    {
        try {
            $newsletter = $this->model->getItem($this->request->vs(2));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $object       = $this->request->post('object');
        $objectIds    = $this->request->post('object_ids');
        $objectOrders = $this->request->post('object_orders');

        try {
            $this->model->addObjects($newsletter->getId(), $object, $objectIds, $objectOrders);

            VSAlert::setSuccess(VSString::format($this->lang->t('newsletter_add_objects_success', 'Thêm các đối tượng cho bản tin <b>%s (#%d)</b> thành công!')), $newsletter->getTitle(), $newsletter->getId());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('newsletter/contents/' . $newsletter->getId());
    }

    public function removeObject()
    {
        try {
            $newsletter = $this->model->getItem($this->request->vs(2));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $object   = $this->request->vs(3);
        $objectId = $this->request->vs(4);

        try {
            $this->model->removeObjects($newsletter->getId(), $object, array($objectId));

            VSAlert::setSuccess(VSString::format($this->lang->t('newsletter_remove_object_success', 'Gỡ bỏ đối tượng cho bản tin <b>%s</b> thành công!')), $newsletter->getTitle());
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to('newsletter/contents/' . $newsletter->getId());
    }
}

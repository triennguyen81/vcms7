<?php
/**
 * Class VSEmailBackendController
 */

class VSEmailBackendController extends VSControllerBackend
{
    private static $__instance = null;
    const IDS                  = 'email_ids';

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
        $this->model = VSModel::load($this);

        if (VSModule::checkInstall('Newsletter')) {
            $this->modelNewsletter = VSModel::load('Newsletter');
            $this->modelCategory   = VSModel::load('Category');

            $this->view->addGlobal('newsletterInstalled', 1);
        }

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function postSend()
    {
        VSJson::process(function () {
            $postData = $this->request->get();
            $result   = array('status' => true, 'message' => '');
            $valid    = array(
                'title'   => 'required',
                'content' => 'required',
            );
            $content = $postData['content'];

            if ($postData['content_selected'] == 'newsletter') {
                unset($valid['content']);
                $valid['content_newsletter'] = 'required';
                $content                     = $postData['content_newsletter'];
            }

            $data = VSValidate::getInstance()->run($postData, $valid, false);

            if ($data === false) {
                $result['status']   = false;
                $result['messages'] = $this->validate->getErrors($this);
            } else {
                $emailsSelected = $this->model->getByIds(VSSession::get(self::IDS));

                if (empty($emailsSelected)) {
                    $emailsSelected = $this->model->getAll(false);
                }
                ddd($content, $emailsSelected);
                $mail = VSMail::getInstance();

                if (!empty($data['from'])) {
                    $mail->setFrom($data['from'], $data['from_name']);
                }

                foreach ($emailsSelected as $email) {
                    $mail->setTo($email->getEmail(), $email->getName());
                }

                $mail->setSubject($data['title']);
                $mail->setMessage($content);
                $mail->send();

                $result['html'] = $this->view->render('Email/send.message', $vars, false);
            }

            return $result;
        });
    }

    public function send()
    {
        if (VSModule::checkInstall('Newsletter')) {
            $categories = $this->modelCategory->getByModule('Newsletter');
            VSArray::shift($categories);

            $this->modelNewsletter->loadByCategories($categories, array('status' => 1));

            $this->view->addGlobal('categories', $categories);
            $this->view->addGlobal('list', $this->model->getByIds(VSSession::get(self::IDS)));
        }

        $this->view->make();
    }

    public function index()
    {
        $this->view->make(array(
            'items'  => $this->model->getAll(),
            'paging' => $this->model->getPagingElements(),
            'list'   => $this->model->getByIds(VSSession::get(self::IDS)),
        ));
    }

    public function create()
    {
        $this->view->render('email/add_edit');
    }

    public function edit()
    {
        $id    = intval(VSRequest::vs(2));
        $email = $id ? $this->model->getItem($id) : array();
        $this->view->render('email/add_edit', array(
            'email' => $email,

        ));
    }
    public function postSave()
    {
        $id     = intval(VSRequest::vs(2));
        $emails = $id ? $this->model->getItem($id) : array();
        // $listCategory  = $this->modelCategory->getByModule($this);
        $this->validate->filterRules(array(
            'order'  => 'intval',
            'status' => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'title' => 'required',
                'email' => 'valid_email',
            )
        );

        if ($postData === false) {
            VSAlert::setError($this->validate->getErrors($this));

            $this->view->render('email/add_edit', array(
                // 'listCategory'  => $listCategory,
                'email' => $this->model->parseEntity($this->request->post()),
            ));

            return;
        }

        // Add new
        if (empty($emails)) {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('email/add_edit', array(
                    // 'listCategory'  => $listCategory,
                    'email' => $this->model->parseEntity($this->request->post()),
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm email thành công.');
        } else {
            // Edit
            try {
                $this->model->edit($emails->getId(), $postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('email/add_edit', array(
                    // 'listCategory'  => $listCategory,
                    'email' => $emails,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa Email thành công.');
        }

        VSAlert::setSuccess($msg);

        VSRedirect::to(VSRequest::vs(0));
    }

    public function postSelect()
    {
        VSJson::process(function () {
            $id  = $this->request->post('id');
            $ids = VSSession::get(self::IDS);

            if (empty($ids)) {
                $ids = array($id);
            } else {
                $ids[] = $id;
            }

            $idsSelected = $this->model->getByIds($ids);

            VSSession::set(self::IDS, VSArray::keys($idsSelected));

            $dataHTML = $this->view->pureRender('Email/list.selected', array(
                'list' => $idsSelected,
            ), false);

            return array('data' => $dataHTML);
        });
    }

    public function postUnSelect()
    {
        VSJson::process(function () {
            $id  = $this->request->post('id');
            $ids = VSSession::get(self::IDS);

            if (empty($ids)) {
                return array('data' => '');
            }

            VSArray::removeKeys($ids, VSArray::keys($ids, $id));

            $idsSelected = $this->model->getByIds($ids);

            VSSession::set(self::IDS, $ids);

            $dataHTML = $this->view->pureRender('Email/list.selected', array(
                'list' => $idsSelected,
            ), false);

            return array('data' => $dataHTML);
        });
    }

    public function export()
    {
        $emails = $this->model->getAll(true);
        VSFile::getInstance()->downloadExcel($emails);
    }
}

<?php
/**
 * Class VSEmailBackendController
 */

class VSEmailBackendController extends VSControllerBackend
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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    public function postSend()
    {
        $result = array('status' => true);
        $vars = array('status' => true);

        try {
            $valid = array(
                'to'      => 'required|valid_email',
                'title'   => 'required',
                'content' => 'required'
            );

            $data = $this->validate->run($this->request->post(), $valid, false);

            if($data === false) {
                $vars['status'] = false;
                $vars['messages'] = $this->validate->getErrors($this);
            }
            else {
                $mail = VSMail::getInstance();
                $mail->notSetFrom();
                $mail->setFrom($data['from'], $data['from_name']);
                $mail->setTo($data['to'], $data['to_name']);
                $mail->setSubject($data['title']);

                $content = $data['use_html'] == 1 ? $data['content'] : nl2br($data['content']);
                $mail->setMessage($content);

                $mail->send();
            }
        } catch (VSException $e) {
            $vars['status']   = false;
            $vars['messages']  = array($e->message());
            $result['status'] = false;
        }

        $result['html'] = $this->view->render('Email/send.message', $vars, false);

        VSJson::response($result);
    }

    public function send()
    {
        $this->view->make();
    }

    public function index()
    {
        $this->view->make(array(
            'items'  => $this->model->getAll(),
            'paging' => $this->model->getPagingElements(),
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
        // $listCategory  = $this->modelCategory->getModuleCategories($this);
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
            $this->setErrors($this->validate->getErrors($this));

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
                $this->setErrors($e->message());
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
                $this->setErrors($e->message());
                $this->view->render('email/add_edit', array(
                    // 'listCategory'  => $listCategory,
                    'email' => $emails,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa Email thành công.');
        }

        $this->setMessage($msg);

        VSRedirect::to(VSRequest::vs(0));
    }

    public function export()
    {
        $emails = $this->model->getAll(true);
        VSFile::getInstance()->downloadExcel($emails);
    }
}

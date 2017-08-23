<?php
/**
 * Class VSCollaboratorBackendController
 * @category Module
 * @package Collaborator
 * @author DinhNguyen <nguyen.dn@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCollaboratorBackendController extends VSControllerBackend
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
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý CTV'), $link);
    }

    /**
     * Rendering index page.
     */
    public function index()
    {
        $filters           = $this->request->get();
        $filters['paging'] = true;
        // Get list of collaborators
        $collaborators = $this->model->getAll($filters);

        $this->view->make(array(
            'items'      => $collaborators,
            'exportVars' => VSURL::serialize(VSArray::removeKeys($filters, array('vs', 'page'))),
        ));
    }

    public function postIndex()
    {
        $filters = VSArray::removeEmpty($this->request->post());
        VSRedirect::to("collaborator&" . VSURL::serialize($filters));
    }

    public function add()
    {
        $this->view->render('Collaborator/form');
    }

    public function edit()
    {
        try {
            $collaborator = $this->model->getItem(intval(VSRequest::vs(2)));

            $this->view->render('Collaborator/form', array(
                'data' => $collaborator,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function postSave()
    {
        $id           = intval(VSRequest::vs(2));
        $collaborator = false;

        if (!empty($id)) {
            try {
                $collaborator = $this->model->getItem($id);
            } catch (VSException $e) {
                VSDebug::logError('Edit collaborator error: ' . $e->message());
                VSRedirect::to(VSRequest::vs(0));
            }
        }

        $postData = $this->request->post();

        $condValid = array(
            'name'  => 'required',
            'email' => 'required|valid_email',
            'phone' => 'required',
        );

        $postData   = $this->validate->run($postData, $condValid);
        $listErrors = $this->validate->getErrors($this);

        if ($collaborator) {
            if ($collaborator->getEmail() != VSRequest::post('email') && $this->model->checkExistEmail(VSRequest::post('email'), $collaborator->getEmail())) {
                $listErrors[] = $this->lang->t('collaborator_add_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        } else {
            if ($this->model->checkExistEmail(VSRequest::post('email'))) {
                $listErrors[] = $this->lang->t('collaborator_add_error_email_duplicated', 'Email này đã được sử dụng.');
            }
        }

        if (!empty($listErrors)) {
            $this->setErrors($listErrors);
            $this->view->render('Collaborator/form', array(
                'data' => $this->model->parseEntity(VSRequest::post()),
            ));
            return;
        }

        if ($collaborator) {
            try {
                $collaboratorId = $this->model->edit($collaborator->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('Collaborator/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_edit_success', 'Sửa tài khoản CTV thành công.'));
        } else {
            try {
                $collaboratorId = $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->render('Collaborator/form', array(
                    'data' => $this->model->parseEntity(VSRequest::post()),
                ));
                return;
            }

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản CTV thành công.'));
        }

        VSRedirect::to(VSRequest::vs(0));
    }
}

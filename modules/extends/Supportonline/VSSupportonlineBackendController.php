<?php
/**
 * Class VSSupportonlineBackendController
 */

class VSSupportonlineBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__labelKey        = 'spdepartment';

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
        $this->model      = VSModel::getInstance()->load($this);
        $this->modelLabel = VSModel::getInstance()->load('Label');

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('supportonline_index_header', 'Hỗ trợ trực tuyến'), $link);
    }

    public function index()
    {
        $listLabel = $this->modelLabel->getModuleLabels($this->__labelKey);
        $this->view->make(array(
            'items'  => $this->model->getAll(),
            'labels' => $listLabel,
        ));
    }

    public function edit()
    {
        $id = intval(VSRequest::vs(2));
        try {
            $supportOnline = $id ? $this->model->getItem($id) : array();
            $labels        = $this->modelLabel->getModuleLabels($this->__labelKey);
            $this->view->render('Supportonline/index', array(
                'labels' => $labels,
                'data'   => $supportOnline,
                'items'  => $this->model->getAll(),
                'edit'   => true,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('supportonline');
        }
    }

    public function postSave()
    {
        $id = intval(VSRequest::vs(2));

        $this->validate->filterRules(array(
            'order'  => 'intval',
            'status' => 'intval',
        ));
        $data = $this->validate->run($this->request->post(),
            array(
                'name'  => 'required',
                'email' => 'valid_email',
            )
        );

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));

            $this->view->render('Supportonline/index', array(
                'items'  => $this->model->getAll(),
                'labels' => $this->modelLabel->getModuleLabels($this->__labelKey),
                'data'   => $this->model->parseEntity($this->request->post()),
                'error'  => true,
            ));

            return;
        }

        $data['lang']=VSLanguageBackend::getInstance()->getContentLanguage()->getCode();
        $data['labels'] = $this->request->post('support_online_labels');

        // Add new
        if (empty($id)) {
            try {
                $this->model->add($data);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('Supportonline/index', array(
                    'items'  => $this->model->getAll(),
                    'labels' => $this->modelLabel->getModuleLabels($this->__labelKey),
                    'data'   => $this->model->parseEntity($data),
                    'error'  => true,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm tài khoản hỗ trợ trực tuyến thành công.');
        } else {
            // Edit
            try {
                $this->model->edit($id, $data);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('Supportonline/add_edit', array(
                    'items'  => $this->model->getAll(),
                    'labels' => $this->modelLabel->getModuleLabels($this->__labelKey),
                    'data'   => $this->model->parseEntity($data),
                    'error'  => true,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa tài khoản hỗ trợ trực tuyến thành công.');
        }

        VSAlert::setSuccess($msg);

        VSRedirect::to(VSRequest::vs(0));
    }
}

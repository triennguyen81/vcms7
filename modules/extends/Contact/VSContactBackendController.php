<?php
/**
 * Class VSContactBackendController
 */

class VSContactBackendController extends VSControllerBackend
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
        $moduleUrl   = VSRequest::vs(1) ? '' : VSRequest::vs(0);

        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', "Quản lý thông tin liên hệ"), $moduleUrl);
    }

    public function index()
    {

        $outputData = array(

            'items'   => $this->model->getAll(),

            'content' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),

            'address' => VSLanguagePublic::getInstance()->t('contact_address'),

        );

        $this->view->make($outputData);

    }

    public function view()
    {

        $id = $this->request->vs(2);

        try {

            $data = $this->model->getItem($id);

        } catch (VSException $e) {

            $this->setErrors($e->message());

            VSRedirect::to('contact');

        }

        $this->view->render('Contact/index', array(

            'data'    => $data,

            'items'   => $this->model->getAll(),

            'view'    => true,

            'content' => VSString::htmlDecode(VSLanguagePublic::getInstance()->t('contact_content')),

            'address' => VSLanguagePublic::getInstance()->t('contact_address'),

        ));

        if ($data->getView() != 3) {
            $this->model->updateField($id, 'contacts_view', VSContactModel::VIEWED);
        }

    }

    public function postSave()
    {

        $info = VSRequest::post();

        $this->validate->filterRules(array(

            'contact_info' => 'htmlencode',

        ));

        $data = $this->validate->run($this->request->post(), array(), false);

        VSLanguagePublic::getInstance()->set('contact_content', VSString::htmlEncode($info['contact_info']));

        VSLanguagePublic::getInstance()->set('contact_address', $info['add_map']);

        VSLanguagePublic::getInstance()->set('contact_company_name', $info['add_name']);

        VSRedirect::to('contact');

    }

    public function postView()
    {

        $info = VSRequest::post();

        $this->mail = VSMail::getInstance();

        $this->mail->setTo($info['contact-email'], $info['name']);

        $this->mail->setSubject(BASE_URL . ": Trả lời liên hệ");

        $this->mail->setMessage($info['contact_reply']);

        try {

            $this->mail->send();

        } catch (VSException $e) {

            $this->setErrors($e->message());

            VSRedirect::to('contact');

        }

        $this->model->updateField($info['id'], 'contacts_reply', $info['contact_reply']);

        $this->model->updateField($info['id'], 'contacts_view', VSContactModel::REPLIED);

        VSRedirect::to('contact');

    }

}

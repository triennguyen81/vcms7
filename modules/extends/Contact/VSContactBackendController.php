<?php
/**
 * Class VSContactBackendController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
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

        $this->model      = VSModel::getInstance()->load($this);
        $this->publicLang = VSLanguagePublic::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý thông tin liên hệ'), $link);
    }

    public function index()
    {
        // ddd($this->lang, $this->publicLang);
        $this->view->make(array(
            'items'          => $this->model->getAll(),
            'paging'         => $this->model->getPagingElements(),
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Nội dung trang liên hệ')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ));
    }

    public function view()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
        $this->view->render('Contact/index', array(
            'data'           => $data,
            'items'          => $this->model->getAll(),
            'view'           => true,
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Noi dung lien he')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ));

        if ($data->getView() != 3) {
            $this->model->updateField($id, 'view', VSContactModel::VIEWED);
        }
    }

    public function postSave()
    {
        $info = VSRequest::post();

        $this->validate->filterRules(array(
            'contact_info' => 'htmlencode',
        ));

        $data = $this->validate->run($this->request->post(), array(), false);

        $this->publicLang->set('contact_content', VSString::htmlEncode($info['contact_info']));
        $this->publicLang->set('contact_gmap_address', $info['add_map']);
        $this->publicLang->set('global_company_name', $info['add_name']);
        VSRedirect::to(VSRequest::vs(0));
    }

    public function postView()
    {
        $info       = VSRequest::post();
        $this->mail = VSMail::getInstance();
        $this->mail->setTo($info['contact-email'], $info['name']);
        $this->mail->setSubject($this->lang->t(VSRequest::vs(0) . '_reply_subject', '[Viet Solution] Trả lời liên hệ'));
        $this->mail->setMessage($info['contact_reply']);

        try {
            $this->mail->send();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('contact');
        }

        $this->model->updateField($info['id'], 'reply', $info['contact_reply']);
        $this->model->updateField($info['id'], 'view', VSContactModel::REPLIED);

        VSRedirect::to(VSRequest::vs(0));
    }
}

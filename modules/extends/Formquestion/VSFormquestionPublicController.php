<?php
/**
 * Class VSReviewPublicController
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Product 1.0
 */

class VSFormquestionPublicController extends VSControllerPublic
{
    private static $__instance = null;
    public $model;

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
        $this->modelAnswer = VSModel::load($this->model, 'Answer');
    }
    public function index()
    {
        $questions = $this->model->getAll();
        $this->view->render('Formquestion/index', ['questions' => $questions]);
    }
    public function postSend()
    {
        $postData = $this->request->post();
        $valid    = [
            'name'        => 'required',
            'email' => 'required|valid_email',
            'phone'   => 'required',
        ];
        $data   = $this->validate->run($this->request->post(), $valid, false);
        $errors = $this->validate->getErrors($this);
        
        if (empty($errors)) {
            try {
                $this->modelAnswer->start();
                $id=$this->modelAnswer->add($data);
                if (VSSetting::s('formquestion_notify_admin', 1)) {
                    $this->_notifyAdmin($id);
                }
                $this->modelAnswer->end();
                if (!empty($this->request->get('ajax'))) {
                    VSJson::response([
                        'status'  => true,
                        'message' => "Bạn đã gởi câu trả lời thành công",
                    ]);
                }
                VSAlert::setSuccess("Bạn đã gởi câu trả lời thành công");
                VSRedirect::to(VSRequest::referrer());
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }
        if (!empty($this->request->get('ajax'))) {
            VSJson::response([
                'status'  => false,
                'message' => $errors,
            ]);
        }
        VSAlert::setError($errors);
        VSRedirect::to(VSRequest::referrer());
    }
    public function _notifyAdmin($id)
    {
        if (empty($id)) {
            return;
        }

        $answer = $this->modelAnswer->getItem($id);
        // Send notification to admin email
        $mail = VSMail::getInstance();
        // This for make custom sender for specific module
        if (!empty(VSSetting::s('formquestion_admin_email', 'truyen.nq@vietsol.net'))) {
            $config = VSSetting::s('formquestion_admin_email', '');

        } else {
            $config = VSSetting::s('email_admin_address', '');
        }

        $emails = [];
        $list   = explode(PHP_EOL, $config);
        foreach ($list as $line) {
            $emails[] = [
                'address' => VSString::getFirst($line, ' '),
                'name'    => VSString::removeFirst($line, ' '),
            ];
        }

        foreach ($emails as $email) {
            $mail->addTo($email['address'], $email['name']);
        }

        // Just for developer debug
        if (DEBUG) {
            $toDevEmail = VSSetting::s('email_dev_address', 'tech@vietsol.net');
            $toDevName  = VSSetting::s('email_dev_name', 'VS System Adminstrator');
            $mail->addCc($toDevEmail, $toDevName);
        }

        $subject = $this->lang->t(VSRequest::vs(0) . '_email_notify_subject', 'Liên hệ từ website') . ' ' . VSSetting::s('global_website_name', 'Viet Solution');
        $mail->setSubject($subject);
        $mail->setMessage($this->view->render('Formquestion/email.notify.admin', [
            'answer' => $answer,
        ], false));

        return $mail->send();
    }
}

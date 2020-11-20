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

class VSReviewPublicController extends VSControllerPublic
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
    }

    public function postSend()
    {
        $postData = $this->request->post();
        $valid    = [
            'rate'        => 'required|integer|max_numeric,5',
            'object_type' => 'required|alpha',
            'object_id'   => 'required|integer',
        ];

        $moduleName = 'Review';
        if (!empty($postData['object_type'])) {
            $moduleName = $postData['object_type'];
        }

        if (VSSetting::s(strtolower($moduleName) . '_rate_require_email', 1)) {
            $valid['email'] = 'required|valid_email';
        }

        $data   = $this->validate->run($this->request->post(), $valid, false);
        $errors = $this->validate->getErrors($this);
        
        if (empty($errors)) {
            try {
                if (!empty($data['name'])) {
                    $data['first_name'] = $data['name'];
                }
                
                if(VSSetting::s('review_comment_input_nl2br', 1)) {
                    $data['comment'] = nl2br($data['comment']);
                }

                $this->model->start();
                $reviewId=$this->model->add($data);
                $this->model->end();
                if (VSSetting::s(VSRequest::vs(0) . '_notify_admin_by_email', 1)) {

                    $this->_notifyAdmin($reviewId);
                }
                $message = $this->lang->t('review_send_success', 'Bạn đã gửi đánh giá thành công');
                if (!empty($this->request->get('ajax'))) {
                    VSJson::response([
                        'status'  => true,
                        'message' => $message,
                    ]);
                }

                VSAlert::setSuccess($message);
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
    public function _notifyAdmin($reviewId)
    {
        if (empty($reviewId)) {
            return;
        }

        $review = $this->model->getItem($reviewId);
        // Send notification to admin email
        $mail = VSMail::getInstance();
        // This for make custom sender for specific module
        if (!empty(VSSetting::s('review_admin_email', 'truyen.nq@vietsol.net'))) {
            $config = VSSetting::s('review_admin_email', '');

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
        $mail->setMessage($this->view->render('Review/email.notify.admin', [
            'review' => $review,
        ], false));

        return $mail->send();
    }
}

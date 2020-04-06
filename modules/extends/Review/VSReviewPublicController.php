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
                $this->model->add($data);
                $this->model->end();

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
}

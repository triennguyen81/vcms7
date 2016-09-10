<?php
/**
 * Class VSCommentPublicController
 * @category Module
 * @package Comment
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSCommentPublicController extends VSControllerPublic
{
    private static $__instance = null;
    const CAPTCHA              = 'comment_captcha';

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

        $this->model   = VSModel::getInstance()->load($this);
        $this->captcha = VSCaptcha::getInstance();
    }

    public function captcha()
    {
        $captcha = $this->captcha->createCaptcha();
        VSSession::set(self::CAPTCHA, $captcha);

        echo "<img src='" . $captcha['image_src'] . "'/>";
    }

    public function postSend()
    {
        $commentModel = VSModel::getInstance()->load('Comment');
        $result       = array(
            'error_msg'   => array(),
            'success_msg' => '',
        );
        $data = $this->validate->run($this->request->post(), array(
            'comments_title'   => 'required',
            'comments_content' => 'required',
            'comments_rate'    => 'required',
        ));

        if ($data === false) {
            $result['error_msg'] = $this->validate->getErrors($this);
            VSJson::response($result);
            return;
        }

        $captcha = VSSession::get(self::CAPTCHA);
        if ($captcha['code'] != $data['captcha_code']) {
            $result['error_msg'][] = $this->lang->t('comment_captcha_invalid', 'Mã chống spam không đúng.');
            VSJson::response($result);
            return;
        }

        $moduleName = VSString::unicodeAlphaNumeric(VSRequest::vs(2));
        if (!VSModule::checkInstall($moduleName)) {
            $result['error_msg'][] = $this->lang->t('comment_module_not_installed', 'Module sử dụng chức năng bình luận chưa được cài đặt.');
            VSJson::response($result);
            return;
        }

        $data['comments_object_type'] = $moduleName;
        $data['comments_item_id']     = intval(VSRequest::vs(3));

        try {
            $this->model->add($data);
        } catch (VSException $e) {
            $result['error_msg'][] = $e->message();
            VSJson::response($result);
            return;
        }

        $result['success_msg'] = $this->lang->t(strtolower("comment_{$moduleName}_success"), 'Bình luận đã được gửi thành công.');

        VSJson::response($result);
    }
}

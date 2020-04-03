<?php
/**
 * Class VSCaptchaEntity
 * @category Library
 * @package Captcha
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since 7.3
 */

class VSCaptchaEntity {
    private $__code = '';
    private $__imageURL = '';

    public function code() {
        return $this->__code;
    }

    public function imageURL() {
        return $this->__imageURL;
    }

    public function __construct($data = array()) {
        if(!empty($data)) {
            $this->__code = $data['code'];
            $this->__imageURL = $data['image_src'];
        }
    }
}

<?php
/**
 * Class VSImageEntity
 * @category Library
 * @package Image
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5.2
 */

class VSImageEntity {
    private $__URL = '';
    private $__path = '';

    public function base64() {
        return 'data:'.mime_content_type($this->__path).';base64,'.base64_encode(file_get_contents($this->__path));
    }

    public static function createFromURL($url = '') {
        $instance = new self();
        $instance->__URL = new VSURLEntity($url);
        $instance->__path = VSString::replace($url, BASE_URL);

        return $instance;
    }

    public function __toString() {
        if(VSSetting::s('file_image_to_base64', 0)) {
            return $this->base64();
        }

        return $this->__URL->__toString();
    }

    public function __construct() {}
}

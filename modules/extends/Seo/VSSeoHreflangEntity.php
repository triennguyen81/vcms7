<?php
/**
 * Class VSSeoHreflangEntity
 * @category Module
 * @package SEO
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, SEO 1.1
 */

class VSSeoHreflangEntity extends VSEntity {
    public function isGroupItem() {
        return $this->getObjectId() == $this->getAlternativeId();
    }
}

<?php
/**
 * Class VSLocationAreaEntity
 * @category Module
 * @package Location
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Location 1.0
 */

class VSLocationAreaEntity extends VSBinaryTreeEntity {
    public function __toString() {
        return $this->getTitle();
    }
}

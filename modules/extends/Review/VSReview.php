<?php
/**
 * Class VSReview
 * The review of an object that contain review items.
 * @category Module
 * @package Review
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @since VCMS 7.5, Review 1.0
 */

class VSReview {
    private $__average = 0;
    private $__total = 0;
    private $__items = [];

    public function total() {
        return $this->__total;
    }
    
    public function average() {
        return $this->__average;
    }

    public function addItems($items = []) {
        $this->__items = $items;

        return $this;
    }
    public function getItems($items = []) {
        return $this->__items;
    }
    public function __construct($average = 0, $total = 0) {
        $this->__average = $average;
        $this->__total = $total;
    }
}

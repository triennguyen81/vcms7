<?php
/**
 * Class VSLabelEntity
 * @category Module
 * @package Label
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

require_once VS_LIBS_PATH . "BinaryTree/VSBinaryTreeEntity.php";

class VSLabelEntity extends VSBinaryTreeEntity
{
    private static $__instance = null;
    private $__items = array();

    public function getItems() {
        return $this->__items;
    }

    public function hasItem() {
        if(count($this->__items) > 0) return true;

        return false;
    }

    public function addItem($item) {
        if(!$item instanceof VSEntity) {
            throw new VSException(__METHOD__." - Item must be instance of VSEntity");
        }
        $this->__items[$item->getId()] = $item;
    }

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

    public function getLabelTitle($shiftLevel = 0, $levelShiftChar = "---")
    {
        if (empty($this->getTitle()) || $this->isRoot()) {
            return 'Root';
        }

        $level = $this->getLevel() - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return str_repeat($levelShiftChar, $level) . ' ' . $this->getTitle();
    }
}

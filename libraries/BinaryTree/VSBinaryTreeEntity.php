<?php
/**
 * Class VSBinaryTreeEntity
 * @category Library
 * @package BinaryTree
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSBinaryTreeEntity extends VSEntity
{
    private static $__instance = null;
    private $__level = 0;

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
    }

    public function size() {
        return ($this->getRight() - $this->getLeft() + 1) / 2;
    }

    public function hasChildren() {
        if($this->isLeaf()) return false;
        else return true;
    }

    public function getLevel($shiftLevel=0) {
        $level = $this->__level - $shiftLevel;
        if($level < 0) $level = 0;
        return $level;
    }

    public function setLevel($level=0) {
        $this->__level = intval($level);
    }

    public function isRoot()
    {
        if (strstr($this->getKey(), '@')) {
            return true;
        }

        return false;
    }

    public function isLeaf()
    {
        if ($this->getRight() == ($this->getLeft() + 1)) {
            return true;
        }

        return false;
    }

    public function isSuperRoot()
    {
        if ($this->getParentId() == 0) {
            return true;
        }

        return false;
    }
}

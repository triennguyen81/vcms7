<?php
/**
 * Class VSBinaryTreeEntity
 */

class VSBinaryTreeEntity extends VSEntity
{
    private static $__instance = null;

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

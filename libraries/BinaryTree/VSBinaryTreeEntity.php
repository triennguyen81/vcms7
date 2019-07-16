<?php
/**
 * Class VSBinaryTreeEntity
 * @category Library
 * @package BinaryTree
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBinaryTreeEntity extends VSEntity
{
    private static $__instance = null;
    private $__level           = 0;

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

    /**
     * Getting size of this node.
     * @return integer - Node size, the total number of nodes from this node.
     */
    public function size()
    {
        return ($this->getRight() - $this->getLeft() + 1) / 2;
    }

    public function hasChildren()
    {
        return !$this->isLeaf();
    }

    public function getLevel($shiftLevel = 0)
    {
        $level = $this->__level - $shiftLevel;
        if ($level < 0) {
            $level = 0;
        }

        return $level;
    }

    public function setLevel($level = 0)
    {
        $this->__level = intval($level);
    }

    public function isRoot()
    {
        if (substr($this->getKey(), 0, 1) == '@') {
            return true;
        }

        return false;
    }

    public function isLeaf()
    {
        return $this->getRight() == ($this->getLeft() + 1);
    }

    public function isSuperRoot()
    {
        if ($this->getParentId() == 0) {
            return true;
        }

        return false;
    }

    public function isDescendant(VSBinaryTreeEntity $node)
    {
        if ($this->getLeft() > $node->getLeft() && $this->getRight() < $node->getRight()) {
            return true;
        }

        return false;
    }
}

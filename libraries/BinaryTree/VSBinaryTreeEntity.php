<?php
/**
 * Class VSBinaryTreeEntity
 */

class VSBinaryTreeEntity extends VSEntity
{
    public function __construct()
    {
    }

    public function isRoot() {
        if(strstr($this->getKey(),'@')) return true;

        return false;
    }

    public function isLeaf() {
        if($this->getRight() == ($this->getLeft()+1)) return true;

        return false;
    }

    public function isSuperRoot() {
        if($this->getParentId() == 0) return true;

        return false;
    }
}

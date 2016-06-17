<?php
/**
 * Class VSSupportonlineEntity
 */

class VSSupportonlineEntity extends VSEntity
{
    protected $_labelIds = array();
    protected $_labels   = array();

    public function hasYahoo()
    {
        if (!empty($this->getYahoo())) {
            return true;
        }

        return false;
    }

    public function hasSkype()
    {
        if (!empty($this->getSkype())) {
            return true;
        }

        return false;
    }

    public function isInLabel($id)
    {
        if (in_array($id, $this->_labelIds)) {
            return true;
        }

        return false;
    }

    public function addLabels($labels = array())
    {
        if (!is_array($labels)) {
            return;
        }

        $this->_labels   = array_merge($labels, $this->_labels);
        $this->_labelIds = array_merge(array_keys($labels), $this->_labelIds);
    }

    public function addLabelIds($ids = array())
    {
        if (!is_array($ids)) {
            return;
        }

        $this->_labelIds = array_merge($ids, $this->_labelIds);
    }

    public function __construct()
    {
    }
}

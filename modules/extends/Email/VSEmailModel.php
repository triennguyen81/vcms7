<?php
/**
 * Class VSEmailModel
 */

class VSEmailModel extends VSModelBackend
{
    protected $_tableName   = TABLE_PREFIX . 'emails';
    protected $_primaryKey  = 'emails_id';
    protected $_fieldPrefix = 'emails_';
    protected $_emails      = array();

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this, 'VSEmailEntity');
    }

    /**
     * get all emails in table
     * @param  boolean $getDisabled just get any emails with status=1 if false, otherwise get all
     * @return array array object email entity
     */
    public function getAll($getDisabled = true)
    {
        $elements = array();

        if (!$getDisabled) {
            $elements['where'][$this->_fieldPrefix . 'status'] = 1;
        }

        $elements['order'] = $this->_primaryKey . ' DESC';
        $list              = $this->getPaging($elements);
        $data              = array();

        foreach ($list as $k => $v) {
            $item                         = clone $this->_entity->init($v);
            $data[$item->getId()]         = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $data;
    }

    public function getByEmail($email = '')
    {
        if (empty($email)) {
            return [];
        }

        $data = $this->get(array(), array($this->_fieldPrefix . 'email' => $email));

        if (empty($data)) {
            return [];
        }

        return $this->parseEntity($data[0]);
    }

    /**
     * check email exist in database
     * @param  string $email  email need check
     * @param  string $except check any email except this email
     * @return int return amount of email in database
     */
    public function checkExistEmail($email = '', $except = '')
    {
        if (empty($email)) {
            return 0;
        }

        $where = $this->_fieldPrefix . "email='$email'";

        if (!empty($except)) {
            $where .= 'AND ' . $this->_fieldPrefix . "email!='$except'";
        }

        return $this->count($where);
    }
}

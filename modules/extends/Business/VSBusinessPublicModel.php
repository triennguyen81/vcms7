<?php
/**
 * Class VSBusinessPublicModel
 * @category Module
 * @package Business
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSBusinessPublicModel extends VSModelPublic
{
    protected $_tableName   = TABLE_PREFIX . 'businesses';
    protected $_primaryKey  = 'businesses_id';
    protected $_fieldPrefix = 'businesses_';

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    public function getAll()
    {
        $data = $this->getPaging(array(
            'where' => array($this->_fieldPrefix.'status' => 1),
            'pagesize' => VSSetting::s('business_admin_pagesize', 20),
            'order'    => $this->_primaryKey . ' DESC',
        ));

        $businesses = $this->parseEntities($data);

        return $businesses;
    }
}

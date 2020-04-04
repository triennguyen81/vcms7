<?php
/**
 * Class VSProfileLinkModel
 * @category Profile
 * @package Module
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2020 VCMS Team
 * @version 1.0
 * @since VCMS 7.5.3
 */

class VSProfileLinkModel extends VSModelBackend
{
    private static $__instance = null;
    protected $_tableName = TABLE_PREFIX . 'profile_links';
    protected $_primaryKey = 'profile_links_id';
    protected $_fieldPrefix = 'profile_links_';

    public function loadByProfiles($profiles = []):array {
        $profileIds = VSArray::parseInt(VSArray::keys($profiles));
        $sql = 'SELECT * FROM '.$this->_tableName.'
            WHERE '.$this->_fieldPrefix.'profile_id IN ('.VSString::implode(',', $profileIds).')';
        $data = $this->query($sql);

        $links = [];
        foreach($data as $row) {
            $link = $this->parseEntity($row);
            $links[$link->getId()] = $link;
            $profiles[$link->getProfileId()]->addLink($link);
        }

        return $links;
    }

    public function loadByProfile(VSProfileEntity $profile):array {
        $data = $this->get([], [
            $this->_fieldPrefix.'profile_id' => $profile->getId()
        ], 'ORDER BY '.$this->_fieldPrefix.'order');

        if(empty($data)) return [];

        $links = $this->parseEntities($data);
        $profile->setLinks($links);

        return $links;
    }

    /**
     * Get instance of object for Singleton.
     * @return $__instance - Instance of object.
     */
    public static function getInstance()
    {
        if (null === self::$__instance) {
            self::$__instance = new self();
        }

        return self::$__instance;
    }

    /**
     * Class constructor. A model need to load an enity.
     */
    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }
}

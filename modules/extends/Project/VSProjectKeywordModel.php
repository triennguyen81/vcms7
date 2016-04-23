<?php
/**
 * Class VSKeywordModel
 * @author BabyWolf (Tony Nguyen)
 */

class VSProjectKeywordModel extends VSModelBackend
{
    /**
     * Schema configuration
     */
    protected $_tableName   = TABLE_PREFIX . "keywords";
    protected $_primaryKey  = "keywords_id";
    protected $_fieldPrefix = "keywords_";
    /**
     * Websites - keywords schema
     */
    protected $_wkPrefix = "websites_keywords_";
    protected $_wkTable = TABLE_PREFIX."websites_keywords";
    /**
     * Project - websites schema
     */
    protected $_pwPrefix = "projects_websites_";
    protected $_pwTable = TABLE_PREFIX."projects_websites";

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
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);
    }

    private function __has($keyword = "") {
        if(empty($keyword)) return null;

        $result = $this->count(
            $this->_fieldPrefix.'keyword='.$this->doQuote($keyword)
        );
        if($result > 0) return true;

        return false;
    }

    /**
     * Get keyword entity from database by keyword.
     * @param $keyword (string) - keyword to get keyword entity.
     * @param instance of VSEntity.
     */
    public function getKeywordEntity($keyword = "") {
        if(empty($keyword)) return false;

        $data = $this->get(array(),array($this->_fieldPrefix.'keyword' => $keyword));
        if(empty($data)) return false;

        $item = clone $this->_entity->init(current($data));

        $this->_items[$item->getId()] = $item;

        return $item;
    }

    /**
     * Add list of keywords to a website.
     * @param $webId (int) - id of website to add.
     * @param $keywords (string) - list of keywords, separated by new line.
     * @return boolean - true if success.
     */
    public function addKeywords($webId=0,$keywords="") {
        if(empty($webId)) {
            throw new VSException("Item id cannot be empty to add projects");
        }

        if(empty($keywords)) return; // nothing need to do next

        $this->_noCommit = true;
        $data = array($this->_wkPrefix.'websites_id' => intval($webId));

        /**
         * Processing input keywords, insert new keyword if its doesn't exist.
         * Otherwise, just get list of keywords entity.
         */
        $rows = explode("\n",$keywords);
        $vlString = array();
        $values   = array();
        foreach($rows as $row) {
            $row = trim($row,"\t\r\0\x0B /:;-_=+`!@#$%^&[]{}\"'<>?,.");
            if(empty($row)) continue;

            $parts = explode("=",$row);
            $keyword = trim($parts[0]);
            // Ignore process if keyword is empty
            if(empty($keyword)) continue;

            if($this->__has($keyword)) {
                $itemId = $this->getKeywordEntity($keyword)->getId();
            }
            else {
                $itemId = $this->add(array($this->_fieldPrefix.'keyword' => $keyword));
            }

            $data[$this->_wkPrefix.'keywords_id'] = $itemId;
            $data[$this->_wkPrefix.'landingpage'] = empty($parts[1])?"":trim($parts[1]);

            $values = array_merge(array_values($data),$values);
            $vlString[]                               = "(?,?,?)";
        }

        $sqlString = "INSERT INTO " . $this->_wkTable." (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);

        $result = $this->query($sqlString, $values);
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dự án cho website", 'website_add_project_error');
        }


        return true;
    }

    public function getByProject($projectId = 0) {
        if(empty($projectId)) return array();

        $sql = "SELECT k.* FROM ".$this->_tableName." k ".
            "LEFT JOIN ".$this->_wkTable." wk ON wk.".$this->_wkPrefix."keywords_id=k.".$this->_primaryKey." ".
            "LEFT JOIN ".$this->_pwTable." pw ON wk.".$this->_wkPrefix."websites_id = pw.".$this->_pwPrefix."websites_id ".
            "WHERE pw.".$this->_pwPrefix."projects_id=".intval($projectId);

        $data = $this->query($sql);
        $keywords = array();
        foreach($data as $v) {
            $item = $this->getEntity($v);
            $keywords[$item->getId()] = $item;
            $this->_items[$item->getId()] = $item;
        }

        return $keywords;
    }

    public function getAll()
    {
        $elms = array();
        $elms['order'] = $this->_fieldPrefix.'keyword';

        $data = $this->getPaging($elms);
        $projects = array();
        foreach ($data as $k => $v) {
            $project = clone $this->_entity->init($v);
            $projects[$project->getId()] = $project;
        }

        $this->_items = array_merge($projects,$this->_items);

        return $projects;
    }
}

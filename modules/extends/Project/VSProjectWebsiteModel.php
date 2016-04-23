<?php
/**
 * Class VSProjectWebsiteModel
 * @category Module
 * @package Project
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */
class VSProjectWebsiteModel extends VSModelBackend
{
    /**
     * Schema configuration
     */
    // Default
    protected $_tableName   = TABLE_PREFIX . "websites";
    protected $_primaryKey  = "websites_id";
    protected $_fieldPrefix = "websites_";
    // Projects - websites
    protected $_pwPrefix = "projects_websites_";
    protected $_pwTable = TABLE_PREFIX."projects_websites";

    // Extend model
    private $__keywordModel = null;

    public function getItem($itemId = 0, $reload = false) {
        $item = parent::getItem($itemId,$reload);
        $sql = "SELECT ".$this->_pwPrefix."projects_id FROM ".$this->_pwTable.
            " WHERE ".$this->_pwPrefix."websites_id=".$itemId;
        $data = $this->query($sql);
        $ids = array();
        foreach($data as $v) {
            $ids[] = $v[$this->_pwPrefix.'projects_id'];
        }
        $item->addProjectIds($ids);

        return $item;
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

    public function __construct()
    {
        parent::__construct();
        $this->_entity = VSEntity::getInstance()->load($this);

        $this->__keywordModel = VSModel::getInstance()->load($this,'VSKeywordModel');
    }

    /**
     * Check if home page exist
     * @param $homepage (string) - home page to check.
     * @return boolean.
     */
    private function __has($homepage = "",$ignoreId=0) {
        if(empty($homepage)) return null;

        $result = $this->count(
            $this->_fieldPrefix.'homepage='.$this->doQuote($homepage).
            (empty($ignoreId)?"":" AND ".$this->_fieldPrefix.'id <> '.intval($ignoreId))
        );

        if($result > 0) return true;

        return false;
    }

    private function __addLabels($itemId, $labelIds) {
        try {
            $this->__labelModel = VSModel::getInstance()->load('Label');
            $this->__labelModel->setNoCommit();
            $this->__labelModel->addLabels($this, $itemId, $labelIds);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }
    }

    /**
     * Overwrite add method of VSModelBackend.
     * @param $data (array) - data to add.
     * @return boolean - true if success.
     */
    public function add($data = array()) {
        // Ignore transaction commit of parent process
        $this->_noCommit = true;
        // Make sure homepage just only return domain or subdomain, no URI
        $homepage = str_replace(array("https","http","://"),"",$data[$this->_fieldPrefix.'homepage']);
        $homepage = trim($homepage,"/ ");
        if(strpos($homepage,"/")!==false) $homepage = strstr($homepage,"/",true);
        // Check if homepage exists
        if($this->__has($homepage)) {
            throw new VSException("Website với địa chỉ %s đã tồn tại",
                'project_website_duplicate', $homepage
            );
        }

        $data[$this->_fieldPrefix.'homepage'] = $homepage;

        // Starting transaction
        $this->start();
        // Adding data for website first
        parent::setNoCommit();
        $itemId = parent::add($data);
        $this->__addLabels($itemId,$data['websites_fields']);
        try {
            $this->__addProjects($itemId, $data[$this->_fieldPrefix.'projects']);
            $this->__keywordModel->addKeywords($itemId, $data[$this->_fieldPrefix.'keywords']);
        }
        catch(VSException $e) {
            $this->back();
            throw $e;
        }

        $this->end();

        return true;
    }

    /**
     * Add projests for a website.
     * @param $itemId (int) - Id of website.
     * @param $ids (array) - Id of projects.
     * @return boolean.
     */
    private function __addProjects($itemId = 0, $ids = array()) {
        if(empty($itemId)) {
            throw new VSException("Item id cannot be empty to add projects");
        }

        // First deleting current relationship
        $deleteString = "DELETE FROM " . $this->_pwTable." WHERE " .
            "`".$this->_pwPrefix."websites_id`= ?";

        $result = $this->query($deleteString, array($itemId));

        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'category_add_object_error');
        }
        // If no project ids passed, no thing to do next
        if(empty($ids)) return;

        $data = array($this->_pwPrefix.'websites_id' => intval($itemId));

        $vlString = array();
        $values   = array();
        foreach ($ids as $id) {
            $data[$this->_pwPrefix.'projects_id'] = intval($id);
            $values                                   = array_merge(array_values($data), $values);
            $vlString[]                               = "(?,?)";
        }
        $sqlString = "INSERT INTO " . $this->_pwTable." (" . VSDatabase::getColumnString('', array_keys($data)) . ")";
        $sqlString .= " VALUES " . implode(",", $vlString);

        $result = $this->query($sqlString, $values);
        if ($result === false) {
            throw new VSException("Có lỗi xảy ra trong quá trình thêm dự án cho website", 'website_add_project_error');
        }

        return true;

    }

    public function getAll()
    {
        $elms = array();
        $elms['order'] = $this->_fieldPrefix.'name';

        $data = $this->getPaging($elms);
        $websites = array();
        foreach ($data as $k => $v) {
            $website = $this->getEntity($v);
            $websites[$website->getId()] = $website;
            $this->_items[$website->getId()] = $website;
        }

        return $websites;
    }
}

<?php
class VSContentModel extends VSModelBackend {
     private static $__instance = null;
     protected $_tableName      = TABLE_PREFIX . 'contents';
     protected $_primaryKey     = 'contents_id';
     protected $_fieldPrefix    = 'contents_';

     private $__adminModel;

     public function getItem($itemId = 0, $reload = false) {
         $item = parent::getItem($itemId,$reload);

         // Set grade
         $labelModel = VSModel::getInstance()->load('Label');
         $item->setGrade($labelModel->getItem($item->getGradeId()));

         // Set request data
         // Get user objects
         $users = $this->__adminModel->getAdmins(array($item->getUserId()));
         $item->setUser($users[$item->getUserId()]);

         // Get project objects
         $projectModel  = VSModel::getInstance()->load('Project');
         $projects = $projectModel->getByIds(array($item->getProjectsId()));
         $item->setProject($projects[$item->getProjectsId()]);

         return $item;
     }

     public function add($data = array()) {
         $data[$this->_fieldPrefix.'user_id'] = VSAdmin::getInstance()->getAuthenticatedAdmin()->getId();

         // Begin transaction
         $this->start();
         $this->setNoCommit();
         $contentId = parent::add($data);

         // Updating content id to request
         $contentRequestModel = VSModel::getInstance()->load($this,'Request');
         $contentRequestModel->setNoCommit();

         $requestId = $data['content_requests_id'];
         if(!empty($requestId)) {
             $request = $contentRequestModel->getItem($requestId);
             $request->setContentId($contentId);
             $request->setStatus(VSContentRequestEntity::WRITTEN);
             $contentRequestModel->edit($requestId,$request->getMappingData());
         }

         // Add suggesting title
         $suggestTitleData = array('content_title_suggests_contents_id' => $contentId);
         $contentTitleSuggestModel = VSModel::getInstance()->load($this, 'TitleSuggest');
         $contentTitleSuggestModel->setNoCommit();
         foreach($contentTitles as $k => $title) {
             $suggestTitleData['content_title_suggests_title'] = $title;
             $contentTitleSuggestModel->add($suggestTitleData);
         }

         $this->end();

         return $contentId;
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
         $this->__adminModel = VSModel::getInstance()->load('Admin');
     }

     public function getAll($filters = array())
     {
         // Get content type
         $labelModel = VSModel::getInstance()->load('Label');
         $labels = $labelModel->getModuleLabels('ctype');

         $sql = "SELECT * FROM ".$this->_tableName;
         $where = array();
         if(isset($filters['start'])) {
             $where[] = $this->_fieldPrefix."created_at >= ".$this->doQuote($filters['start']);
         }
         if(isset($filters['end'])) {
             $where[] = $this->_fieldPrefix."created_at <= ".$this->doQuote($filters['end']);
         }

         if(count($where) > 0) {
            $sql .= " WHERE ".implode(" AND ",$where);
         }

         $sql .= " ORDER BY ".$this->_fieldPrefix."created_at DESC";

         $data     = $this->getPagingByCustomSQL($sql);
         $items = array();
         $userIds = array();
         $projectIds = array();
         foreach ($data as $k => $v) {
             $item                     = clone $this->_entity->init($v);

             $userIds[] = $item->getUserId();
             $projectIds[] = $item->getProjectsId();

             if($item->getGradeId())
                $item->setGrade($labels[$item->getGradeId()]);

             $items[$item->getId()] = $item;
             $this->_items[$item->getId()] = $item;
         }

         $userIds = array_unique($userIds);
         $projectIds = array_unique($projectIds);

         $users = $this->__adminModel->getAdmins($userIds);
         // Get project objects
         $projectModel  = VSModel::getInstance()->load('Project');
         $projects = $projectModel->getByIds($projectIds);

         foreach($items as $k => $item) {
             $item->setUser($users[$item->getUserId()]);
             $item->setProject($projects[$item->getProjectsId()]);
         }

         return $items;
     }
}

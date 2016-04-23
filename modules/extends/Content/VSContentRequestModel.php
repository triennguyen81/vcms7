<?php
class VSContentRequestModel extends VSModelBackend {
     private static $__instance = null;

     protected $_tableName      = TABLE_PREFIX . 'content_requests';
     protected $_primaryKey     = 'content_requests_id';
     protected $_fieldPrefix    = 'content_requests_';

     protected $_crkTable = TABLE_PREFIX."content_requests_keywords";
     protected $_crkPrefix = "content_requests_keywords_";

     private $__adminModel;

     public function assign($id = 0, $assignId = 0) {
         if(empty($assignId)) {
             throw new VSException(
                "Không thể xác định Id người nhận để phân bổ",
                'content_request_assign_empty_id'
            );
         }
         // Make sure assigned user existed
         $assignUser = $this->__adminModel->getItem($assignId);
         $request = $this->getItem($id);

         $request->setAssignId($assignId);
         $request->setStatus(VSContentRequestEntity::ASSIGNED);

         $result = $this->update($request->getMappingData(),array($this->_primaryKey => $id));
         if($request===false) {
             throw new VSException(
                "Có lỗi xảy ra trong quá trình cập nhật yêu cầu",'content_request_assign_error'
             );
         }

         return $assignUser;
     }

     public function getItem($itemId = 0, $reload = false) {
         $item = parent::getItem($itemId);
         // Set grade
         $labelModel = VSModel::getInstance()->load('Label');
         $item->setGrade($labelModel->getItem($item->getGradeId()));

         // Set request data
         // Get user objects
         $userIds = array($item->getUserId());
         if(!empty($item->getAssignId())) $userIds[] = $item->getAssignId();

         $users = $this->__adminModel->getAdmins($userIds);
         $item->setUser($users[$item->getUserId()]);
         if(isset($users[$item->getAssignId()])) $item->addAssign($users[$item->getAssignId()]);

         // Get project objects
         $projectModel  = VSModel::getInstance()->load('Project');
         $projects = $projectModel->getByIds(array($item->getProjectsId()));
         $item->setProject($projects[$item->getProjectsId()]);
         // Get keywords
         $sql = "SELECT * FROM ".$this->_crkTable." WHERE ".
            $this->_crkPrefix."content_requests_id = ".$item->getId();
         $crkData = $this->query($sql);
         $keywordIds = array();
         foreach($crkData as $data) {
             $keywordIds[] = $data[$this->_crkPrefix.'keywords_id'];
         }
         $keywordModel = VSModel::getInstance()->load($projectModel,'Keyword');
         $keywords = $keywordModel->getByIds($keywordIds);
         $item->addKeywords($keywords);

         return $item;
     }

     public function addMulti($projectId = 0, $posts = array()) {
         if(empty($posts)) {
             throw new VSException(
                "Không có bài viết yêu cầu được gửi đi hoặc có lỗi xảy ra trong quá trình gửi dữ liệu",
                'content_request_empty'
            );
         }

         $userId = VSAdmin::getInstance()->getAuthenticatedAdmin()->getId();
         $data = array(
             $this->_fieldPrefix.'user_id' => $userId,
             $this->_fieldPrefix.'projects_id' => intval($projectId),
             $this->_fieldPrefix.'status' => VSContentRequestEntity::ACTIVE
         );

         $commentModel = VSModel::getInstance()->load('Comment');
         $language = VSLanguageBackend::getInstance();

         $cmData = array(
             'comments_author_id' => $userId,
             'comments_title' => $language->t('content_request_comment_title',"Ghi chú, thông tin bổ sung"),
             'comments_object_type' => 'ContentRequest'
         );

         // Begin transaction
         $this->start();
         $vlString = array();
         $values = array();
         $ckData = array();
         foreach($posts as $id => $post) {
             if(empty($post['type'])) continue;

             $data[$this->_fieldPrefix.'grade_id'] = intval($post['type']);
             $data[$this->_fieldPrefix.'title'] = empty($post['title'])?"":$post['title'];
             $requestId = $this->add($data);

             if(isset($post['keywords'])) {
                 $ckData[$this->_crkPrefix.'content_requests_id'] = $requestId;
                 $isMain = 0;
                 foreach($post['keywords'] as $keywordId) {
                     if(isset($post['main'])) {
                         if($post['main'] == $keywordId) {
                             $isMain = 1;
                         }
                     }
                     $ckData[$this->_crkPrefix.'keywords_id'] = $keywordId;
                     $ckData[$this->_crkPrefix.'main'] = $isMain;
                     $values = array_merge(array_values($ckData),$values);

                     $vlString[] = "(?,?,?)";
                 }
             }

             if(!empty($post['comment'])) {
                 $cmData['comments_item_id'] = $requestId;
                 $cmData['comments_content'] = $post['comment'];
                 $commentModel->add($cmData);
             }
         }

         if(!empty($vlString)) {
             $sqlString = "INSERT INTO " . $this->_crkTable . " (" . VSDatabase::getColumnString('', array_keys($ckData)) . ")";
             $sqlString .= " VALUES " . implode(",", $vlString);

             $result = $this->query($sqlString, $values);

             if ($result === false) {
                 $this->back();
                 throw new VSException("Có lỗi xảy ra trong quá trình thiết lập danh mục cho bài viết", 'label_add_object_error');
             }
         }

         // Ignore commit if flag has been set to true
         if ($this->_noCommit === false) {
             $this->end();
         }

         return true;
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

     public function getAll($userIds = array(), $assignIds = array())
     {
         // Get content type
         $labelModel = VSModel::getInstance()->load('Label');
         $labels = $labelModel->getModuleLabels('ctype');

         $sql = "SELECT * FROM ".$this->_tableName;

         if(!empty($userIds)) {
            $where[] = $this->_fieldPrefix.'user_id IN ('.implode(",", $userIds).')';
         }
         if(!empty($assignIds)) {
             $where[] = $this->_fieldPrefix.'assign_id IN ('.implode(",",$assignIds).')';
         }

         if(!empty($where)) $sql .= " WHERE ".implode(" AND ", $where);

         // Data order
         $sql .= " ORDER BY ".$this->_fieldPrefix."created_at DESC";

         $data     = $this->getPagingByCustomSQL($sql);
         $items = array();
         $userIds = array();
         $projectIds = array();
         $assignIds = array();
         foreach ($data as $k => $v) {
             $item                     = $this->getEntity($v);

             $userIds[] = $item->getUserId();
             $projectIds[] = $item->getProjectsId();
             if(!empty($item->getAssignId())) $assignIds[] = $item->getAssignId();

             $item->setGrade($labels[$item->getGradeId()]);

             $items[$item->getId()] = $item;
             $this->_items[$item->getId()] = $item;
         }

         // Set request data
         // Get user objects
         $userIds = array_merge($userIds,$assignIds);
         $userIds = array_unique($userIds);

         $users = $this->__adminModel->getAdmins($userIds);
         // Get project objects
         $projectModel  = VSModel::getInstance()->load('Project');
         $projects = $projectModel->getByIds($projectIds);

         $projectIds = array_unique($projectIds);
         foreach($items as $k => $item) {
             $item->setUser($users[$item->getUserId()]);
             $item->setProject($projects[$item->getProjectsId()]);

             if(!empty($item->getAssignId())) $item->setAssign($users[$item->getAssignId()]);
         }

         return $items;
     }
}

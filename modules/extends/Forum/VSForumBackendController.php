<?php
/**
 * Class VSForumBackendController
 */

class VSForumBackendController extends VSControllerBackend
{
    private static $__instance = null;
    /**
     * getInstance
     * @return $instance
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
        $this->model = VSModel::getInstance()->load($this);
        $this->modelComment = VSModel::getInstance()->load($this->model,'ForumComment');
        $this->modelGroup = VSModel::getInstance()->load($this->model,'ForumGroup');
        $this->modelUser = VSModel::getInstance()->load('User');
        $this->modelCategory              = VSModel::getInstance()->load("VSCategoryModel");
    }

    public function deleteUser()
    {
        $groupId   = $this->request->vs(2);
        $userId  = $this->request->get('item_id');

        $response = array('result' => true, 'message' => '');

        try {
            $this->modelGroup->deleteUser($groupId, $userId);
            $response['message'] = $this->lang->t('elearning_delete_user_success', "Xoá user liên quan thành công!");
        } catch (VSException $e) {
            $response['result']  = false;
            $response['message'] = $e->message();
        }

        VSJson::response($response);
    }

    public function postListUser()
    {
        $itemIds = $this->request->post('chkId');
        $modelUser = VSModel::getInstance()->load("User");
        $items   = $modelUser->getByIds($itemIds);

        $this->view->render('Forum/list.users', array(
            'items'       => $items,
            'ajax'        => true,
        ));
    }

    /**
     * Listing user for admin add to class (an HTML container).
     */
    public function listUser()
    {
        $containerId = $this->request->get('containerUserId');

        // $filters               = $this->request->get();
        $filters['ignore_ids'] = $this->request->get('ignore_user_ids');
        try {
            // Get student
            $modelUser = VSModel::getInstance()->load("User");
            $users     = $modelUser->getAll($filters);

        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        $this->view->render('Forum/list.user', array(
            'users' => $users,
            'containerId' => $containerId
        ));
    }


    public function deleteGroup(){
        $itemId      = $this->request->vs(2);

         try{
            $title = $this->lang->t('global_object', "Đối tượng");
            $this->modelGroup->remove($itemId);
            $msg = sprintf($this->lang->t('elearning_class_delete_success', "%s (#%d) đã được xoá thành công"),$title, $itemId);
            $this->setMessage($msg);
         } catch (VSException $e) {
            $this->setErrors($e->message());
        }
         VSRedirect::to(VSRequest::referrer());
    }

    public function statusGroup(){
        $itemId = $this->request->get('item_id');
        $status = $this->request->get('status');
        $value=0;
        if($status=='enable')
            $value=1;

        $result = array(
            'status' => true,
            'message' => $this->lang->t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công")
        );


        try {
            $this->modelGroup->setStatus($itemId, $value);
            if($value == 1) {
                $result['message'] = $this->lang->t('global_enable_success',"Chuyển sang trạng thái kích hoạt thành công");
            }
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function editGroup(){
        $group = $this->_checkRequestId($this->modelGroup);
        $ids=$this->modelGroup->getUserIdsByGroup($group->getId());
        $idUsers=array();
        foreach ($ids as $key => $value) {
           $idUsers[]=$value['forum_group_users_user_id'];
        }
        $users=$this->modelUser->getByIds($idUsers);

        $this->view->renderWithFile('Forum/group.form', array(
            'data'     => $group,
            'users'    => $users
        ));
    }

    public function postSaveGroup(){
        $group = $this->_checkRequestId($this->modelGroup);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);
        
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                if ($group instanceof VSEntity) {
                    $this->modelGroup->edit($group->getId(), $data);
                    $msg = sprintf($this->lang->t('Forum_group_edit_success', "Nhóm %s (#%d) được cập nhật thành công!"), $group->getTitle(), $group->getId());
                } else {
                    $groupId = $this->modelGroup->add($data);
                    $msg         = $this->lang->t('Forum_group_add_success', "Thêm nhóm mới thành công!");
                }

                $this->setMessage($msg);
                VSRedirect::to('forum/group');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $this->setErrors($errors);
            $this->view->renderWithFile('Forum/group.form', array(
                'data'     => $this->model->parseEntity($data),
            ));
        }
    }

    public function createGroup(){
        $this->view->renderWithFile('Forum/group.form',array(

        ));
    }

    public function group(){
        $groups=$this->modelGroup->getAll();
        $this->view->make(array('groups'=>$groups));
    }

    public function index() {
       $filters = VSArray::removeKeys($this->request->get(),array('page','vs'));

        $topics = $this->model->getAll($filters);
        $userModel = VSModel::getInstance()->load('User');
        $categories = $this->modelCategory->getModuleCategories('Forum');
        $modelCategoryObject = VSModel::getInstance()->load($this->modelCategory,"Object");
        $modelCategoryObject->loadCategoriesForItems($topics,$categories);

        $this->view->make(array(
            'topics'      => $topics,
            'filters' => $filters,
            'category' =>$categories
        ));
    }


    public function create()
    {
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
        $this->view->renderWithFile('Forum/form', array(
            'categories' => $categories,
        ));
    }
    
    public function edit()
    {
        $topic = $this->_checkRequestId();

        try {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            
            $arrData = array(
                'categories' => $categories,
                'data'     => $topic,
                'edit'       => true
            );

            $this->view->renderWithFile('Forum/form', $arrData, $topic->getId());
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function postSave()
    {
        $topic = $this->_checkRequestId();
        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'intro' => 'required',
            'content' => 'required',
        ), false);
        $data['admin_id'] = VSSession::get('admin_id');
        if($data['admin_id'] == 0){
            unset($data['admin_id']);
        }
        $errors = $this->validate->getErrors($this);
        if (empty($errors)) {
            try {
                if ($topic instanceof VSEntity) {

                    $data['slug']=VSPath::getInstance()->doSlug($data['title']);
                    
                    $this->model->edit($topic->getId(), $data);

                    $msg         = sprintf($this->lang->t('Topics_edit_success', "Chủ đề %s (#%d) được cập nhật thành công!"), $title, $id);
                } else {
                    $topicId = $this->model->add($data);
                    $msg         = $this->lang->t('topics_add_success', "Thêm Chủ đề mới thành công!");
                }

                $this->setMessage($msg);
                VSRedirect::to('forum' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            $this->setErrors($errors);
            $this->view->renderWithFile('Forum/form', array(
                'topic'     => $this->model->parseEntity($data),
                'categories' => $categories,
            ));
        }
    }

    public function comment(){
        $topic = $this->_checkRequestId();

        try{
            $topicId = $this->request->vs(2);
            $filters['unlimit'] ='unlimit';
            $userList = $this->modelUser->getAll($filters);
            $comment = $this->modelComment->getCommentTopic($topicId);
            $arrData = array('topic' =>$topic,
                'comment' => $comment,
                'paging' => $this->modelComment->getPagingElements(),
                'user'  => $userList
                );
            $this->view->renderWithFile('Forum/comment', $arrData);
        } catch(VSException $e){
            $this->setErrors($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function deleteComment(){
        $commentId = $this->request->get('id');
        $commentItem = $this->modelComment->getItem($commentId);
        $topicId = $commentItem->getTopicsId();
        if($this->modelComment->remove($commentId)){
            $TopicsItem = $this->model->getItem($topicId);
            $dataTopic['comment'] = intval($TopicsItem->getComment()) - 1;
            $this->model->edit($topicId, $dataTopic);
           echo $dataTopic['comment'];
        } else{
            echo "DEL_FAIL";
        }
        return;
    }
    
    public function readComment(){
        $commentId = $this->request->get('id');
        $data['read'] = 1;
        if($this->modelComment->edit($commentId, $data)){
            echo "READ";
        } else{
            echo "READ_FAIL";
        }
        return;
    }
    public function postSearch() {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $title = $this->request->get('title');
        // Other filters
        $extra = array(
            'from'   => $this->request->get('from'),
            'to'     => $this->request->get('to')
        );
        try {
            
            $topics = $this->model->search($title, array(), $extra);
            // $adminModel = VSModel::getInstance()->load('Admin');
            // if (!empty($topics)) {
            //     // Get authors
            //     $authorIds = array();
            //     foreach ($topics as $article) {
            //         $authorIds[] = intval($article->getAuthorId());
            //     }
            //     $authorIds = array_unique($authorIds);
            //     $authors   = $adminModel->getAdmins($authorIds);
            // }

            // $users = $adminModel->getAll(true);

            $this->view->renderWithFile('forum/index', array(
                'topics'      => $topics,                
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('forum');
        }
    }
}   

<?php
class VSForumPublicController extends VSControllerPublic
{

    public function __construct()
    {
        parent::__construct();

        $this->model         = VSModel::getInstance()->load($this);
        $this->modelGroup         = VSModel::getInstance()->load($this->model,'ForumGroup');
        $this->modelCategory = VSModel::getInstance()->load('Category');
        $this->modelFile     = VSFile::getInstance();
        $this->modelUser = VSModel::getInstance()->load('User');
        $this->modelComment  = VSModel::getInstance()->load($this->model, 'ForumComment');
    }

    public function myTopics(){
        $user=$this->__checkLogin('forum/mytopics');
        $topics=$this->model->getByUserId($user->getId());

        $idTopics=$this->modelComment->getTopicIdsByUser($user->getId());
        $topicFollows=$this->model->getByIds($idTopics);

        $this->view->render('Forum/mytopics',array(
            'topics'=>$topics,
            'topicFollows'=>$topicFollows,
        ));
    }

    public function newest(){
        $categoryIds = intval(VSRequest::get('id'));
        $filters=array();
        $filters['sort']=array('id'=>'DESC');
        $topics=$this->model->getByCategoryIds(array($categoryIds),$filters);
        $this->view->render('Forum/item',array('topics'=>$topics));
    }

    public function commentest(){
        $categoryIds = intval(VSRequest::get('id'));
        $filters=array();
        $filters['sort']=array('comment'=>'DESC');
        $topics=$this->model->getByCategoryIds(array($categoryIds),$filters);
        $this->view->render('Forum/item',array('topics'=>$topics));
    }

    public function likest(){
        $categoryIds = intval(VSRequest::get('id'));
        $filters=array();
        $filters['sort']=array('like'=>'DESC');
        $topics=$this->model->getByCategoryIds(array($categoryIds),$filters);
        $this->view->render('Forum/item',array('topics'=>$topics));
    }

    public function postEditTopic(){
        $topicId = $this->request->post('id');
       
        $data = $this->validate->run(VSRequest::post(), array(
            'title' => 'required',
            'content' => 'required',
        ), false);

        $errors = $this->validate->getErrors($this);
        if (empty($errors)) {
            try {               
                $data['slug']=VSPath::getInstance()->doSlug($data['title']);

                $topic = $this->model->edit(intval($topicId),$data);
                VSAlert::setSuccess($this->lang->t('topics_edit_success', "Sửa chủ đề mới thành công! Admin sẽ xét duyệt và hiển thị chủ đề của bạn."));
                VSRedirect::to($data['return']);
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            VSRedirect::to($data['return']);
        }
    }

    public function postStickyTopic(){
        $topicId = $this->request->post('id');
        $sticky = $this->request->post('sticky');

        $result = array(
                'status' => true,
                'message' => $this->lang->t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công")
            );
        try{
            $this->model->setSticky($topicId, $sticky);
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postStatusTopics(){
       $data=$this->request->post();
       if(isset($data['check'])){
            try{
                $this->model->setMultiStatus($data['chkIds']);
                VSRedirect::to($data['return']);
            }catch (VSException $e) {
                $errors[] = $e->message();
            }
       }
       if(isset($data['delete'])){
            try{
                $this->model->deleteMulti($data['chkIds']);
                VSRedirect::to($data['return']);
            }catch (VSException $e) {
                $errors[] = $e->message();
            }
       }
    }

    public function postStatusTopic(){
        $topicId = $this->request->post('id');
        $status = $this->request->post('status');

        $value=0;
        if($status==1)
            $value=1;
        $result = array(
            'status' => true,
            'message' => $this->lang->t('global_disable_success',"Chuyển sang trạng thái vô hiệu hóa thành công")
        );


        try {
            $this->model->setStatus($topicId, $value);
            
        } catch (VSException $e) {
            $result['status'] = false;
            $result['message'] = $e->message();
        }

        VSJson::response($result);
    }

    public function postShowTopic(){
        $topicId = $this->request->post('id');
        $return = $this->request->post('return');
        $item=$this->model->getItem(intval($topicId));
        $this->view->render('Forum/edit',array('item'=>$item,'return'=>$return));
    }

    public function postDeleteTopic(){
         $topicId = $this->request->post('id');
         $this->model->remove($topicId);
         echo 'done';exit;
    }
    
    public function postTopic(){
        $user=$this->__checkLogin(VSRequest::vs(0).'/'.VSRequest::vs(1));

        $data = $this->validate->run(VSRequest::post(), array(
            'title' => 'required',
            'content' => 'required',
        ), false);
        $errors = $this->validate->getErrors($this);
        if (empty($errors)) {
            try {               
                $data['user_create']=$user->getId();
                $data['slug']=VSPath::getInstance()->doSlug($data['title']);

                $topicId = $this->model->add($data);   

                $modelCategory = VSModel::getInstance()->load('Category');
                $modelCategoryObject = VSModel::getInstance()->load($modelCategory,"Object");
                $categoryIds   = $data['topics_categories'];
                $modelCategoryObject->addToItem('Forum', $topicId, $categoryIds);

                VSAlert::setSuccess($this->lang->t('topics_post_success', "Đăng chủ đề mới thành công! Admin sẽ xét duyệt và hiển thị chủ đề của bạn."));
                VSRedirect::to($data['return']);
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);
            VSRedirect::to($data['return']);
        }
    }

    public function index()
    {
        
        $user=$this->__checkLogin('forum');
        //get category       
        $cates   = $this->modelCategory->getModuleCategories('Forum');
        array_shift($cates);
        $categories=array();
        foreach ($cates as $key => $value) {
            $value->count=$this->model->countCategory($value->getId());
            $categories[$value->getId()]=$value;
        }    

        //get last post
        $topics=$this->model->loadForCategories($categories,2);
        $idUser=array();
        foreach ($topics as $key => $value) {
            $idUser[]=$value->getUserCreate();
        }
        $users=$this->modelUser->getByIds($idUser);

        $this->view->make(array(
            'categories' => $categories,
            'users'       => $users
        ));
    }

    public function category()
    {
        $user=$this->__checkLogin('forum');

        $group=$this->modelGroup->getByUserId($user->getId());

        $id = intval($this->request->vs(2));
        // Get category
        try {
            $category = $this->modelCategory->getItem($id);
        } catch (VSException $e) {
            $this->error404();
        }

        // Get category path to build breadcrumb
        $categoryPath = $this->modelCategory->getPath($id);
        if(!empty($categoryPath)) VSArray::shift($categoryPath);
        if(!empty($categoryPath)) VSArray::pop($categoryPath);
        // Build breadcrumb
        foreach ($categoryPath as $pathItem) {
            $this->view->addNav($pathItem->getTitle(), $pathItem->getPath());
        }

        // Set meta information
        // Title tag
        $titleTag = $category->getTitleTag();
        if(empty($titleTag)) $titleTag = $category->getTitle();
        $this->view->setTitleTag($titleTag);

        // Meta description
        $description = $category->getDescription();
        if(empty($description)) {
            $defaultText = $this->lang->t('product_default_category_meta_description',"Sản phẩm %s cao cấp chất lượng");
            $categoryText = $titleTag;
            $parentTitles = array();
            foreach($categoryPath as $pathItem) {
                $parentTitles[] = $pathItem->getTitle();
            }
            $categoryText = $titleTag;
            if(!empty($parentTitles)) $categoryText .= " (".VSString::implode(" - ", $parentTitles).")";

            $description = sprintf($defaultText,$categoryText);
        }
        if(intval($this->request->get('page')) > 1) {
            $description .= ". ".$this->lang->t('global_page',"Trang")." ".$this->request->get('page');
        }
        $this->view->setMetaDescription($description);

        $this->view->setMetaKeyword($category->getKeyword());
        // Get products
        $filters['limit'] = VSSetting::s($this->request->vs(0) . '_category_limit', 24);
        
        $userIds=array();
        $topics    = $this->model->getByCategoryIds(array($id), $filters);
        foreach ($topics as $key => $value) {
            $userIds[]=$value->getUserCreate();
        }
        $topicStatus=$this->model->getByDisable(array($id));
        foreach ($topicStatus as $key => $value) {
            $userIds[]=$value->getUserCreate();
        }

        $users=$this->modelUser->getByIds($userIds);
        $this->view->make(array(
            'topics'        => $topics,
            'category' => $category,
            'topicStatus'  => $topicStatus,
            'group' => $group,
            'users' => $users
        ));
    }

    public function detail(){

        $topicId = VSRequest::vs(2);

        $user=$this->__checkLogin('forum/detail/' . $topicId);
       
        $itemTopic = $this->model->getItem($topicId);
        $commentTopic = $this->modelComment->getCommentTopic($topicId);
        $idUsers=array();
        foreach ($commentTopic as $key => $value) {
            $idUsers[]=$value->getUserId();
        }
        $users=$this->modelUser->getByIds($idUsers);
        $group=$this->modelGroup->getByUserId($user->getId());
        $userCreate=$this->modelUser->getItem($itemTopic->getUserCreate());

        $this->view->render('Forum/detailtopic', array(
            'topic'      => $itemTopic,
            'comment'  => $commentTopic,
            'paging' => $this->modelComment->getPagingElements(),
            'userCreate' => $userCreate,
            'group'      => $group,
            'users'      => $users
        ));
    }

    public function replycomment(){

        $data['topics_id'] = $this->request->get('id');
        $data['parent_id'] = 0;
       
        $data['content'] = $this->request->get('comment');

        $user=$this->modelUser->getLoggedIn();
        if ($user === false) {
            echo "NO_LOGIN";
            return;
        }
        $data['user_id'] = $user->getId();
        $idComment = $this->modelComment->add($data);

        if(isset($idComment) && is_numeric($idComment)){
            $TopicsItem = $this->model->getItem($data['topics_id']);
            $dataTopic['comment'] = intval($TopicsItem->getComment()) + 1;
            $dataTopic['slug'] =  $TopicsItem->getSlug();
            $this->model->edit($data['topics_id'], $dataTopic); 
            echo $dataTopic['comment'];
            return;
        }
        echo "INSERT_FAIL";
    }

    public function clickLike(){
        $data['topics_id'] = $this->request->get('id');
        $TopicsItem = $this->model->getItem($data['topics_id']);
        $dataTopic['like'] = intval($TopicsItem->getLike()) + 1;
        $dataTopic['slug'] =  $TopicsItem->getSlug();
        $id = $this->model->edit($data['topics_id'], $dataTopic);
        if($id===true){
            echo $dataTopic['like'];
        }else{
           echo "INSERT_FAIL";
        }
        exit;
    }

    public function deleteComment(){
       
        $commentId = $this->request->get('id');
        $commentItem = $this->modelComment->getItem($commentId);
        $topicId = $commentItem->getTopicsId();
        if($this->modelComment->remove($commentId)){
            $TopicsItem = $this->model->getItem($topicId);
            $dataTopic['comment'] = intval($TopicsItem->getComment()) - 1;
            $dataTopic['slug'] =  $TopicsItem->getSlug();
            $this->model->edit($topicId, $dataTopic);
            echo $dataTopic['comment'];
        }else{
            echo "DEL_FAIL";
        }
        return;
    }

    public function editComment(){
        
        $commentId = $this->request->get('id');
        $data['content'] = $this->request->get('comment');
        $id = $this->modelComment->edit($commentId, $data);
        if(isset($id) && !empty($id)){
            echo "EDIT_SUCCESSFULL";
        }else{
            echo "EDIT_FAIL";
        }
        return;
    }

    private function __checkLogin($return=''){
        $user=$this->modelUser->getLoggedIn();
        if ($user === false) {            
            VSSession::set('login_return', $return);
            VSRedirect::to('user/login');
        }
        return $user;
    }
}
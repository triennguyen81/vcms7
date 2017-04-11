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
        $this->modelUser = VSModel::getInstance()->load('User');
        $this->modelCategory              = VSModel::getInstance()->load("VSCategoryModel");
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


    /**
     * Creating lesson form.
     */
    public function create()
    {
        $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
        // Get teachers
        $modelUser = VSModel::getInstance()->load("User");
        $users     = $modelUser->getByGroupId(VSSetting::s('elearning_teacher_group_id', 1));

        $this->view->renderWithFile('Forum/form', array(
            'teachers'   => $users,
            'categories' => $categories,
        ));
    }
    
    public function edit()
    {
        $topic = $this->_checkEditId();

        try {
            $categories = $this->modelCategory->getModuleCategories($this->request->vs(0));
            
            $arrData = array(
                'categories' => $categories,
                'topic'     => $topic,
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
        $topic = $this->_checkEditId();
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
                    $this->model->edit($topic->getId(), $data);
                    $topicId = $topic->getId();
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
        $topic = $this->_checkEditId();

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
        $paramsString = VSUrl::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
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

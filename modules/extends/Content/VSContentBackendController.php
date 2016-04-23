<?php
/**
 * Class VSContentBackendController
 * @category Module
 * @package Content
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSContentBackendController extends VSControllerBackend
{
    private static $__instance = null;
    private $__admin = null;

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
        $this->projectModel = VSModel::getInstance()->load('Project');
        $this->keywordModel = VSModel::getInstance()->load($this->projectModel,'Keyword');
        $this->labelModel = VSModel::getInstance()->load('Label');
        $this->contentRequestModel = VSModel::getInstance()->load($this->model,"Request");

        // Get authenticated admin
        $this->__admin = VSAdmin::getInstance()->getAuthenticatedAdmin();

        $this->view->addNav($this->lang->t('project_nav',"Content"),'content');
    }

    public function postSubmit() {
        $contentTitles = $this->request->post('content_requests_title');
        $content = $this->request->post('content_requests_content');
        ddd('go here');
    }

    public function submit() {
        $requestId = $this->request->get('requestId');

        try {
            $request = $this->contentRequestModel->getItem($requestId);
            if(!$request->isWriting()) {
                throw new VSException(
                    "Chỉ bài viết ở trang thái đang viết mới được submit",
                    'content_request_submit_not_writing'
                );
            }
            $this->view->renderWithFile('Content/submitRequest', array('request' => $request), '', '','all');
        }
        catch(VSException $e) {
            $this->view->render('Content/error',array('errormsg' => $e->message()));
        }
    }

    public function calcelRequest() {
        $requestId = $this->request->get('requestId');

        try {
            $request = $this->contentRequestModel->getItem($requestId);
        }
        catch(VSException $e) {

        }
    }

    public function postWriting() {
        $requestId = $this->request->post('requestId');
        $assignId = $this->request->post('assignId');

        try {
            $request = $this->contentRequestModel->getItem($requestId);
            if($request->getAssignId() != $assignId) {
                throw new VSException(
                    "Bạn không thể nhận viết bài cho bài viết không được phân công cho bạn",
                    'content_request_writing_not_assign'
                );
            }

            $this->contentRequestModel->updateField($requestId,'content_requests_status',VSContentRequestEntity::WRITING);
            echo $this->view->render('Content/writing',array('requestId' => $requestId));
        }
        catch(VSException $e) {
            VSResponse::headerCode(400);
            echo $e->message();
        }
    }

    public function postAssign() {
        $requestId = $this->request->post('requestId');
        $assignId = $this->request->post('assignId');

        try {
            $assignUser = $this->contentRequestModel->assign($requestId, $assignId);
            echo $assignUser->getFirstName();
        }
        catch(VSException $e) {
            VSResponse::headerCode(400);
            echo $e->message();
        }
    }

    private function __chooseView($type) {
        $mins = 24*60*30;
        VSCookie::make('content_request_view',$type,$mins);
    }

    public function view() {
        $type = $this->request->get('type');
        $this->__chooseView($type);

        VSRedirect::to('content/requestlist');
    }

    private function __getChosenView() {
        $type = VSCookie::get('content_request_view');

        if(empty($type)) {
            if($this->__admin->hasPermission('content/request/all')) {
                $type = 'all';
                $this->__chooseView($type);
                return $type;
            }

            $type = 'self';
        }

        if($type == 'all') {
            if(!$this->__admin->hasPermission('content/request/all')) {
                $type = 'self';
            }
        }

        return $type;
    }

    public function requestDetail() {
        $id = $this->request->vs(2);
        $item = $this->contentRequestModel->getItem($id);
        $this->view->make(array('data' => $item));
    }

    public function requestList() {
        $viewType = $this->__getChosenView();

        $userIds = array();
        $assignIds = array();
        switch($viewType) {
            case 'self':
                $userIds[] = $this->__admin->getId();
                break;
            case 'assign':
                $assignIds[] = $this->__admin->getId();
                break;
        }

        $list = $this->contentRequestModel->getAll($userIds,$assignIds);
        $paging = $this->contentRequestModel->getPagingElements();

        $adminModel = VSModel::getInstance()->load('Admin');
        $writers = $adminModel->getSamePermission('content/assignable');

        $this->view->make(array(
            'viewtype' => $viewType,
            'list' => $list,
            'paging' => $paging,
            'writers' => $writers,
        ));
    }

    public function getKeywords() {
        $this->keywordModel = VSModel::getInstance()->load($this->projectModel,"Keyword");

        $projectId = $this->request->get('project_id');
        $keywords = $this->keywordModel->getByProject($projectId);

        $this->view->render('Content/keywords',array('keywords' => $keywords));
    }

    public function postSubmitRequest() {
        // Process post data
        $posts = array();
        foreach($this->request->post() as $name => $value) {
            $fieldName = VSString::getFirst($name,"-");
            $articleId = VSString::getLast($name,"-");
            switch($fieldName) {
                case 'article':
                    $posts[$articleId]['type'] = $value;
                    break;
                case 'main_keyword':
                    $posts[$articleId]['main'] = $value;
                    $keywordFieldName = VSString::removeFirst($name,"_");

                    if(empty($this->request->post($keywordFieldName))) {
                        $posts[$articleId]['keywords'][] = $value;
                        continue;
                    }

                    if(!in_array($value, $this->request->post($keywordFieldName))) {
                        $posts[$articleId]['keywords'][] = $value;
                    }

                    break;
                case 'keyword':
                    if(empty($posts[$articleId]['keywords'])) {
                        $posts[$articleId]['keywords'] = $value;
                        continue;
                    }

                    $posts[$articleId]['keywords'] = array_merge($value,$posts[$articleId]['keywords']);
                    break;
                case 'title':
                    $posts[$articleId]['title'] = $value;
                    break;
                case 'comment':
                    $posts[$articleId]['comment'] = $value;
                    break;
            }
        }

        $projectId = $this->request->post('project_id');

        try {
            $this->contentRequestModel->addMulti($projectId, $posts);
            $msgTitle = $this->lang->t('content_request_success_title',"Yêu cầu bài viết được gửi thành công");
            $msg = $this->lang->t('content_request_success',"Bạn có thể tiếp tục gửi yêu cầu bằng form bên dưới hoặc %s để xem danh sách đã gửi");

            $url = BASE_URL . BASE_ADMIN . '?vs=content' . SLASH.'requestlist';
            $anchor = '<a href="'.$url.'">'.$this->lang->t('global_clickhere',"BẤM VÀO ĐÂY").'</a>';
            $msg = sprintf($msg,$anchor);

            $this->setMessage($msg,$msgTitle);
            VSRedirect::to('content/request');
        }
        catch(VSException $e) {
            VSResponse::headerCode(400);
            echo $e->message();
        }
    }

    public function postRequest() {
        try {
            $data = $this->request->post('data');
            $posts = array();
            foreach($data as $field) {
                if(strpos($field['name'],"content_requests_type")!==false) {
                    $fname = VSString::removeLast($field['name'],"_");
                    $fkey = VSString::getLast($field['name'],"_");
                    $posts[$fname][$fkey] = $field['value'];
                    continue;
                }

                $posts[$field['name']] = $field['value'];
            }
            // Get types
            $typeIds = array();
            $inputTypes = array();
            foreach($posts['content_requests_type'] as $k => $v) {
                if(!empty($v)) {
                    $typeIds[] = $k;
                    $inputTypes[$k] = $v;
                }
            }
            if(empty($inputTypes)) {
                throw new VSException(
                    "Bạn cần nhập vào ít nhất số lượng 1 bài cho một trong các loại bài viết",
                    'content_request_quantity_empty'
                );
            }
            $contentTypes = $this->labelModel->getByIds($typeIds);

            // Get project
            $projectId = $posts['content_requests_project'];
            $project = $this->projectModel->getItem($projectId);
            // Get keywords
            $keywordIds = $this->request->post('keywords');
            $keywords = $this->keywordModel->getByIds($keywordIds);

            $this->view->render("Content/requestDetailForm",array(
                'contentTypes' => $contentTypes,
                'project' => $project,
                'keywords' => $keywords,
                'contentInputTypes' => $inputTypes

            ));
        }
        catch(VSException $e) {
            $this->view->render('Content/error',array('errormsg' =>  $e->message()));
        }
    }

    public function request() {
        $this->view->addNav($this->lang->t('content_nav_request',"Gửi yêu cầu bài viết"));
        // Get list of projects
        $projects = $this->projectModel->getAll();
        $firstProject = current($projects);
        // Get default list of keywords by first project
        $projectId = 0;
        if(is_object($firstProject)) $projectId = $firstProject->getId();
        $keywords = $this->keywordModel->getByProject($projectId);
        // Get content type
        $labelModel = VSModel::getInstance()->load("Label");
        $contentTypes = $labelModel->getModuleLabels('ctype');
        array_shift($contentTypes);

        $this->view->make(array(
            'projects' => $projects,
            'keywords' => $keywords,
            'contentTypes' => $contentTypes
        ));
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('content_nav_index',"Danh sách bài viết"));
        // $this->__getData();
        $this->view->make();
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'projects_name' => 'required',
            'projects_code' => 'required',
        ));

        $this->__getData();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->model->getEntity($this->request->post());
            $item->addLabelIds($this->request->post('projects_fields'));
            $item->addLabelIds(array($this->request->post('projects_status'),$this->request->post('projects_circumstance')));
            $this->view->make(array(
                'data' => $item,
                'hideGlobalMessage' => true,
                'error' => true
            ));
            return;
        }

        try {
            VSDatetime::parseInputDate($data['projects_start_date']);
            VSDatetime::parseInputDate($data['projects_end_date']);

            $data['projects_fields'] = $this->request->post('projects_fields');

            $this->model->add($data);
            $msg = $this->lang->t('project_add_success', "Thêm dự án mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('project');
        } catch (VSException $e) {
            $item = $this->model->getEntity($data);
            $item->addLabelIds($data['projects_fields']);
            $item->addLabelIds(array($this->request->post('projects_status'),$this->request->post('projects_circumstance')));
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $item,
                'error' => true
            ));
        }
    }
}

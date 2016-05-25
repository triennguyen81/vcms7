<?php
/**
 * Class VSProjectBackendControler
 * @author BabyWolf (Tony Nguyen)
 */

class VSProjectBackendController extends VSControllerBackend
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
        $this->websiteModel = VSModel::getInstance()->load($this->model,'Website');
        $this->labelModel = VSModel::getInstance()->load('Label');

        $this->view->addNav($this->lang->t('project_nav',"Dự án"),'project');
    }

    public function postEditWebsite() {
        $data = $this->validate->run($this->request->post(), array(
            'websites_name' => 'required',
            'websites_homepage' => 'required',
        ));

        $this->__getWebsiteData();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->websiteModel->getEntity($this->request->post());
            $item->addLabelIds($this->request->post('websites_fields'));
            $item->addProjectIds($this->request->post('websites_projects'));
            $this->view->render('project/website', array(
                'data' => $item,
                'error' => true
            ));
            return;
        }

        try {
            // Fix the posts because data after validate didn't return multiple select
            $data['websites_projects'] = $this->request->post('websites_projects');
            $data['websites_fields'] = $this->request->post('websites_fields');
            $this->websiteModel->add($data);
            $msg = sprintf($this->lang->t('project_add_website_success', "Thêm website %s thành công"),
            $data['websites_name']);
            $this->setMessage($msg);
            VSRedirect::to('project/website');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $item = $this->websiteModel->getEntity($data);
            $item->addLabelIds($data['websites_fields']);
            $item->addProjectIds($data['websites_projects']);
            $this->view->make(array(
                'data' => $item,
                'error' => true,
            ));
        }
    }

    public function editWebsite() {
        $itemId = $this->request->vs(2);

        try {
            $this->__getWebsiteData($itemId);

            $this->view->render('Project/website', array('edit' => true));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('project/website');
        }
    }

    public function deleteWebsite() {
        $itemId      = $this->request->vs(2);

        try {
            $item  = $this->websiteModel->getItem($itemId);

            $this->websiteModel->remove($itemId);
            $msg = sprintf($this->lang->t('project_website_delete_success', "%s (#%d) đã được xoá thành công"),
                $item->getName(), $item->getId());
            $this->setMessage($msg);
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to('project/website');
    }

    public function postWebsite() {
        $data = $this->validate->run($this->request->post(), array(
            'websites_name' => 'required',
            'websites_homepage' => 'required',
        ));

        $this->__getWebsiteData();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $item = $this->websiteModel->getEntity($this->request->post());
            $item->addLabelIds($this->request->post('websites_fields'));
            $item->addProjectIds($this->request->post('websites_projects'));
            $this->view->make(array(
                'data' => $item,
                'error' => true
            ));
            return;
        }

        try {
            // Fix the posts because data after validate didn't return multiple select
            $data['websites_projects'] = $this->request->post('websites_projects');
            $data['websites_fields'] = $this->request->post('websites_fields');
            $this->websiteModel->add($data);
            $msg = sprintf($this->lang->t('project_add_website_success', "Thêm website %s thành công"),
            $data['websites_name']);
            $this->setMessage($msg);
            VSRedirect::to('project/website');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $item = $this->websiteModel->getEntity($data);
            $item->addLabelIds($data['websites_fields']);
            $item->addProjectIds($data['websites_projects']);
            $this->view->make(array(
                'data' => $item,
                'error' => true,
            ));
        }
    }

    private function __getWebsiteData($itemId=0) {
        // Getting category
        $fields = $this->labelModel->getModuleLabels('pfields');
        $this->view->addGlobal('fields',$fields);
        // Getting projects
        $projects = $this->model->getAll();
        $this->view->addGlobal('projects',$projects);

        if(!empty($itemId)) {
            $item  = $this->websiteModel->getItem($itemId);
            $labelObjectModel = VSModel::getInstance()->load($this->labelModel,'Object');
            $labelObjectModel->addLabelIdsToItem($item);
            $this->view->addGlobal('data',$item);
        }
    }

    public function addWebsite() {
        $this->__getWebsiteData();
        $this->view->render('Project/websiteForm');
    }

    public function website() {
        // Getting list of websites
        $list = $this->websiteModel->getAll();
        $paging = $this->websiteModel->getPagingElements();

        $this->view->make(array(
            'list' => $list,
            'paging' => $paging
        ));
    }

    public function postEdit()
    {
        $id = $this->request->post('projects_id');
        $this->__getData();

        $data = $this->validate->run($this->request->post(), array(
            'projects_name' => 'required',
            'projects_code'  => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('project/index', array(
                'data' => $this->model->getEntity($this->request->post()),
                'edit'       => true,
            ));
            return;
        }

        try {
            $data['projects_start_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_start_date']);
            $data['projects_end_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_end_date']);

            $data['projects_fields'] = $this->request->post('projects_fields');

            $item = $this->model->getItem($id);
            $this->model->edit($id, $data);
            $msg = sprintf($this->lang->t('project_edit_success', "Dự án %s (#%d) được cập nhật thành công"),
                $item->getName(), $id);
            $this->setMessage($msg);
            VSRedirect::to('project');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $item = $this->model->getEntity($data);
            $item->addLabelIds($data['projects_fields']);
            $item->addLabelIds(array($this->request->post('projects_status'),$this->request->post('projects_circumstance')));
            $this->view->render('project/index', array(
                'data' => $item,
                'edit'       => true,
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('project_nav_edit',"Chỉnh sửa"));
        $id = $this->request->vs(2);

        try {
            $this->__getData($id);
            $this->view->render('project/index', array(
                'edit'       => true,
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('project');
        }
    }

    private function __getData($id=0) {
        $fields = $this->labelModel->getModuleLabels('pfields');
        $this->view->addGlobal('fields',$fields);

        $status = $this->labelModel->getModuleLabels('pstatus');
        $this->view->addGlobal('status',$status);

        $circumstance = $this->labelModel->getModuleLabels('pcircumstance');
        $this->view->addGlobal('circumstance',$circumstance);

        $list = $this->model->getAll($status, $circumstance);
        $this->view->addGlobal('list',$list);

        $paging  = $this->model->getPagingElements();
        $this->view->addGlobal('paging',$paging);

        if(!empty($id)) {
            $item  = $this->model->getItem($id);
            $labelObjectModel = VSModel::getInstance()->load($this->labelModel,'Object');
            $labelObjectModel->addLabelIdsToItem($item);
            $this->view->addGlobal('data',$item);
        }
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('project_nav_index',"Danh sách dự án"));
        $this->__getData();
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
            $data['projects_start_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_start_date']);
            $data['projects_end_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_end_date']);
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

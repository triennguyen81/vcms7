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
        $this->modelWebsite = VSModel::getInstance()->load($this->model,'Website');
        $this->modelLabel = VSModel::getInstance()->load('Label');

        $this->view->addNav($this->lang->t('project_nav',"Dự án"),'project');
    }

    public function editWebsite() {
        $itemId = $this->request->vs(2);

        try {
            $item = $this->modelWebsite->getItem($itemId);

            $list = $this->modelWebsite->getAll();
            $paging  = $this->modelWebsite->getPagingElements();
            $labels = $this->modelLabel->getModuleLabels('fields');
            $projects = $this->model->getAll();

            $this->view->render('Project/website',array(
                'data' => $item,
                'list' => $list,
                'paging' => $paging,
                'labels' => $labels,
                'projects' => $projects
            ));
        }
        catch(VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('project/website');
        }
    }

    public function deleteWebsite() {
        $itemId      = $this->request->vs(2);

        try {
            $item  = $this->modelWebsite->getItem($itemId);

            $this->modelWebsite->remove($itemId);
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

        $list = $this->modelWebsite->getAll();
        $paging  = $this->modelWebsite->getPagingElements();
        $labels = $this->modelLabel->getModuleLabels('fields');
        $projects = $this->model->getAll();

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'paging'     => $paging,
                'labels' => $labels,
                'projects' => $projects
            ));
            return;
        }

        try {
            // Fix the posts because data after validate didn't return multiple select
            $data['websites_projects'] = $this->request->post('websites_projects');
            $data['websites_labels'] = $this->request->post('websites_labels');
            $this->modelWebsite->add($data);
            $msg = $this->lang->t('project_add_website_success', "Thêm website mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('project/website');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $this->modelWebsite->getEntity($data),
                'list'    => $list,
                'paging'     => $paging,
                'labels' => $labels,
                'error' => true,
                'projects' => $projects
            ));
        }
    }

    public function website() {
        // Getting category
        $labels = $this->modelLabel->getModuleLabels('fields');
        // Getting projects
        $projects = $this->model->getAll();
        $list = $this->modelWebsite->getAll();
        $paging = $this->modelWebsite->getPagingElements();

        $this->view->make(array(
            'labels' => $labels,
            'projects' => $projects,
            'paging' => $paging,
            'list' => $list
        ));
    }

    public function postEdit()
    {
        $list = $this->model->getAll();
        $labels = $this->modelLabel->getModuleLabels('fields');

        $data = $this->validate->run($this->request->post(), array(
            'projects_name' => 'required',
            'projects_code'  => 'required',
        ), false);

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->render('project/index', array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'edit'       => true,
                'paging'     => $paging,
                'labels' => $labels,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance(),
            ));
            return;
        }

        $dataId = $this->request->post('list_id');

        try {
            $data['projects_start_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_start_date']);
            $data['projects_end_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_end_date']);

            $data = $this->model->getItem($dataId);
            $this->model->edit($dataId, $data);
            $msg = sprintf($this->lang->t('project_edit_success', "Nội dung hướng dẫn %s (#%d) được cập nhật thành công"),
                $data->getTitle(), $dataId);
            $this->setMessage($msg);
            VSRedirect::to('project');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->render('project/index', array(
                'data' => $data,
                'list'    => $list,
                'edit'       => true,
                'paging'     => $paging,
                'labels' => $labels,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance(),
            ));
        }
    }

    public function edit()
    {
        $this->view->addNav($this->lang->t('project_nav_edit',"Chỉnh sửa"));
        $dataId = $this->request->vs(2);

        try {
            $data  = $this->model->getItem($dataId);
            $list = $this->model->getAll();
            $paging  = $this->model->getPagingElements();
            $labels = $this->modelLabel->getModuleLabels('fields');

            $this->view->render('project/index', array(
                'list'    => $list,
                'data' => $data,
                'edit'       => true,
                'paging'     => $paging,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance(),
                'labels' => $labels
            ));
        } catch (VSException $e) {
            $this->setErrors($e->message());
            VSRedirect::to('project');
        }
    }

    private function __getData() {
        $list = $this->model->getAll();
        $this->view->addGlobal('list',$list);

        $paging  = $this->model->getPagingElements();
        $this->view->addGlobal('paging',$paging);

        $fields = $this->modelLabel->getModuleLabels('pfields');
        $this->view->addGlobal('fields',$fields);

        $status = $this->modelLabel->getModuleLabels('pstatus');
        $this->view->addGlobal('status',$status);

        $circumstance = $this->modelLabel->getModuleLabels('pcircumstance');
        $this->view->addGlobal('circumstance',$circumstance);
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
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'error' => true
            ));
            return;
        }

        try {
            $data['projects_start_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_start_date']);
            $data['projects_end_date'] = VSDatetime::getDateString(
                VSSetting::s('datetime_date_format','d/m/Y'),$data['projects_end_date']);
            $data['projects_fields'] = $this->request->post('projects_labels');

            $this->model->add($data);
            $msg = $this->lang->t('project_add_success', "Thêm dự án mới thành công");
            $this->setMessage($msg);
            VSRedirect::to('project');
        } catch (VSException $e) {
            $this->setErrors($e->message());
            $this->view->make(array(
                'data' => $data,
                'list'    => $list,
                'paging'     => $paging,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance(),
                'labels' => $labels,
                'error' => true
            ));
        }
    }
}

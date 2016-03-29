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
        $this->modelWebsite = VSModel::getInstance()->load($this,'VSWebsiteModel');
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

    private function __getCircumstance() {
        return $status = array(
            'good' => $this->lang->t('project_circumstance_good',"Tốt"),
            'waccount' => $this->lang->t('project_circumstance_waccount',"Chờ Account"),
            'wrenew' => $this->lang->t('project_circumstance_wrenew',"Chờ yêu cầu duy trì"),
            'wmarketing' => $this->lang->t('project_circumstance_wmarketing',"Chờ Digital"),
            'deadline' => $this->lang->t('project_circumstance_deadline',"Cảnh báo deadline"),
            'late' => $this->lang->t('project_circumstance_late',"Trễ deadline"),
            'cancel' => $this->lang->t('project_circumstance_cancel',"Báo động rớt")
        );
    }

    private function __getStatus() {
        return $status = array(
            'plan' => $this->lang->t('project_status_plan',"Lên kế hoạch/Đề xuất"),
            'active' => $this->lang->t('project_status_active',"Đang triển khai"),
            'complete' => $this->lang->t('project_status_complete',"Đã hoàn thành"),
            'onhold' => $this->lang->t('project_status_onhold',"Đang tạm ngưng"),
            'cancel' => $this->lang->t('project_status_cancel',"Huỷ hợp đồng")
        );
    }

    public function index()
    {
        $this->view->addNav($this->lang->t('project_nav_index',"Danh sách dự án"));

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();
        $labels = $this->modelLabel->getModuleLabels('fields');

        $this->view->make(array(
            'list' => $list,
            'paging' => $paging,
            'status' => $this->__getStatus(),
            'circumstance' => $this->__getCircumstance(),
            'labels' => $labels
        ));
    }

    public function postIndex()
    {
        $data = $this->validate->run($this->request->post(), array(
            'projects_name' => 'required',
            'projects_code' => 'required',
        ));

        $list = $this->model->getAll();
        $paging  = $this->model->getPagingElements();
        $labels = $this->modelLabel->getModuleLabels('fields');

        if ($data === false) {
            $this->setErrors($this->validate->getErrors($this));
            $this->view->make(array(
                'data' => $this->model->getEntity($this->request->post()),
                'list'    => $list,
                'paging'     => $paging,
                'status' => $this->__getStatus(),
                'circumstance' => $this->__getCircumstance(),
                'labels' => $labels,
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

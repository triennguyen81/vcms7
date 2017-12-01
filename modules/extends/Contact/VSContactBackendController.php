<?php
/**
 * Class VSContactBackendController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 */

class VSContactBackendController extends VSControllerBackend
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

        $this->model         = VSModel::load($this);
        $this->modelCategory = VSModel::load('VSCategoryModel');
        $this->publicLang    = VSLanguagePublic::getInstance();

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Quản lý thông tin liên hệ'), $link);
    }

    public function download() {
        // Get contact list
        $contacts = $this->model->getForDownload();

        $excel = VSFileTypeExcel::create(array(
            'author' => $this->admin->getName(),
            'title'  => "Viet Solution Contact List",
        ));

        $excel->setActiveSheetIndex(0)
            ->setCellValue("A1", $this->lang->t('contact_download_excel_column1', 'STT'))
            ->setCellValue("B1", $this->lang->t('contact_download_excel_column2', 'Tên'))
            ->setCellValue("C1", $this->lang->t('contact_download_excel_column3', 'Điện thoại'))
            ->setCellValue("D1", $this->lang->t('contact_download_excel_column4', 'Email'))
            ->setCellValue("E1", $this->lang->t('contact_download_excel_column5', 'Địa chỉ'))
            ->setCellValue("F1", $this->lang->t('contact_download_excel_column6', 'Ngày nhận'))
            ->setCellValue("G1", $this->lang->t('contact_download_excel_column7', 'Tình trạng'))
            ->setCellValue("H1", $this->lang->t('contact_download_excel_column8', 'Tiêu đề'))
            ;


        $rowCount = 2;
        foreach ($contacts as $contact) {
            $excel->setActiveSheetIndex(0)
                ->setCellValue("A" . $rowCount, $rowCount - 1)
                ->setCellValue("B" . $rowCount, $contact->getName())
                ->setCellValue("C" . $rowCount, $contact->getPhone())
                ->setCellValue("D" . $rowCount, $contact->getEmail())
                ->setCellValue("E" . $rowCount, $contact->getAddress())
                ->setCellValue("F" . $rowCount, $contact->getCreatedAt())
                ->setCellValue("G" . $rowCount, $contact->getView())
                ->setCellValue("H" . $rowCount, $contact->getTitle());
            $rowCount++;
        }

        $excel->getActiveSheet()->setTitle($this->lang->t('contact_download_excel_title', "Danh sách liên hệ"));

        $currentTime = VSDateTime::create();
        $fileName = $currentTime->format('Ymd').' - '.$_SERVER['HTTP_HOST'] . " - " . $this->lang->t('contact_download_excel_filename', "Danh sách liên hệ");
        VSFileTypeExcel::download($fileName, $excel);
    }

    public function index()
    {
        $this->view->make(array(
            'items'          => $this->model->getAll(),
            'paging'         => $this->model->getPagingElements(),
            'category'       => $this->request->get('category'),
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Nội dung trang liên hệ')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ));
    }

    public function department()
    {
        $filters = array(
            'author'   => $this->request->get('author'),
            'sort'     => array($this->request->get('sort') => $this->request->get('order')),
            'category' => $this->request->get('category'),
            'paging'   => true,
        );

        $list = $this->model->getAll($filters);

        $authorIds = array();
        foreach ($list as $article) {
            $authorIds[] = intval($article->getAuthorId());
        }
        $authorIds  = array_unique($authorIds);
        $adminModel = VSModel::load('Admin');
        $authors    = $adminModel->getAdmins($authorIds);
        $users      = $adminModel->getAll(array(
            'active' => true,
            'paging' => false,
        ));

        VSFileHandler::requestFeatured('article', array_keys($list));

        $this->view->make(array(
            'list'    => $list,
            'authors' => $authors,
            'users'   => $users,
        ));
    }
    public function create()
    {
        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        $this->view->render('Contact/create', array(
            'categories' => $categories,
        ));
    }
    public function postNew()
    {
        $data = $this->validate->run($this->request->post(), array(
            'name'    => 'required',
            'postion' => 'required',
            'phone'   => 'required',
            'email'   => 'required',
            'skype'   => 'required',

        ), false);

        $categories = $this->modelCategory->getByModule($this->request->vs(0));
        // ddd($data, categories);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Contact/department', array(
                'data'       => $this->model->parseEntity($this->request->post(), 'contact_'),
                'categories' => $categories,
            ));
            return;
        }

        $categoryIds = $this->request->post('categories');
        if (!empty($categoryIds)) {
            $data['categories'] = $categoryIds;
        }

        try {
            $this->model->start();
            $articleId = $this->model->add($data);
            $this->model->end();

            $msg = $this->lang->t('contact_add_success', 'Thêm Nhân Sự thành công!');
            VSAlert::setSuccess($msg);
            VSRedirect::to('Contact/department');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Contact/department', array(
                'data'       => $this->model->parseEntity($data, 'contact_'),
                'list'       => $list,
                'categories' => $categories,
            ));
        }
    }
    public function edit()
    {
        $id = intval($this->request->vs(2));

        try {
            $data       = $this->model->getItem($id);
            $categories = $this->modelCategory->getByModule($this->request->vs(0));
            $arrData    = array(
                'categories' => $categories,
                'data'       => $data,
                'edit'       => true,
            );
            $this->view->render('Contact/edit', $arrData, $id);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }
    public function postEdit()
    {
        $list       = $this->model->getAll();
        $categories = $this->modelCategory->getByModule($this->request->vs(0));

        $data = $this->validate->run($this->request->post(), array(
            'name'    => 'required',
            'postion' => 'required',
            'phone'   => 'required',
            'email'   => 'required',
            'skype'   => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('contact/department', array(
                'data'       => $this->model->parseEntity($this->request->post(), 'contact_'),
                'list'       => $list,
                'categories' => $categories,
                'edit'       => true,
            ));
            return;
        }

        $categoryIds = $this->request->post('categories');
        if (!empty($categoryIds)) {
            $data['categories'] = $categoryIds;
        }

        $id    = $this->request->post('id');
        $title = $this->request->post('name');

        try {
            $this->model->edit($id, $data);

            $publicURL = $this->request->vs(0) . '/detail/' . $id;
            $msg       = sprintf(
                $this->lang->t('contact_edit_success', 'Nhân Sự %s (#%d) được cập nhật thành công!'),
                $title, $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('contact/department');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Article/form', array(
                'data'       => $this->model->parseEntity($data, 'articles_'),
                'list'       => $list,
                'categories' => $categories,
                'edit'       => true,
            ), $id);
        }
    }

    public function view()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
                VSModel::load('Attribute')->loadForObjects(array($data->getId() => $data));
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->render('Contact/index', array(
            'data'           => $data,
            'items'          => $this->model->getAll(),
            'view'           => true,
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Noi dung lien he')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ));

        if ($data->getView() != 3) {
            $this->model->updateField($id, 'view', VSContactModel::VIEWED);
        }
    }

    public function postSave()
    {
        $info = VSRequest::post();

        $this->validate->filterRules(array(
            'contact_info' => 'htmlencode',
        ));

        $data = $this->validate->run($this->request->post(), array(), false);

        $this->publicLang->set('contact_content', VSString::htmlEncode($info['contact_info']));
        $this->publicLang->set('contact_gmap_address', $info['add_map']);
        $this->publicLang->set('global_company_name', $info['add_name']);
        VSRedirect::to(VSRequest::vs(0));
    }

    public function postView()
    {
        $info       = VSRequest::post();
        $this->mail = VSMail::getInstance();
        $this->mail->setTo($info['contact-email'], $info['name']);
        $this->mail->setSubject($this->lang->t(VSRequest::vs(0) . '_reply_subject', '[Viet Solution] Trả lời liên hệ'));
        $this->mail->setMessage($info['contact_reply']);

        try {
            $this->mail->send();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('contact');
        }

        $this->model->updateField($info['id'], 'reply', $info['contact_reply']);
        $this->model->updateField($info['id'], 'view', VSContactModel::REPLIED);

        VSRedirect::to(VSRequest::vs(0));
    }
}

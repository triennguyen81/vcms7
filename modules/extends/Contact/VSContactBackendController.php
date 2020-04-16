<?php
/**
 * Class VSContactBackendController
 * @category Module
 * @package Contact
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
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

    public function postBuilkSpam() {
        $contactIds = $this->request->post('chkId');

        try {
            $contacts = $this->model->getByIds($contactIds);
            foreach($contacts as $contact) {
                VSAskimet::submitSpam($contact->getEmail(), $contact->getName());
                
                VSAlert::setSuccess(VSString::format(
                    $this->lang->t('contact_report_spam_success', 'Email <b>%s &lt;%s&gt;</b> đã gửi spam lên Askimet thành công'), 
                    $contact->getName(), $contact->getEmail()
                ));
            }

            $this->model->start();
            $this->model->builkSpamUpdate($contactIds);
            $this->model->end();
        }
        catch(VSException $e) {
            $this->model->back();
            VSAlert::setError($e->message());
        }
        
        VSRedirect::to(VSRequest::referrer());
    }

    public function download()
    {
        // Get contact list
        $contacts = $this->model->getForDownload();

        $excel = VSFileTypeSpreadsheet::create(array(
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
        $fileName    = $currentTime->format('Ymd') . ' - ' . $_SERVER['HTTP_HOST'] . " - " . $this->lang->t('contact_download_excel_filename', "Danh sách liên hệ");
        VSFileTypeSpreadsheet::download($fileName, $excel);
    }

    public function index()
    {
        try {
            $this->model->start();
            $result = $this->model->cleanSpam();
            $this->model->end();

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('contact_clean_spam_success', '<b>%d thông tin liên hệ</b> spam đã được xóa'),
                $result
            ));

            $contacts = $this->model->getAll([
                'limit' => VSSetting::s('contact_admin_limit', 30),
                'is_spam' => 0
            ]);
        }
        catch(VSException $e) {
            VSAlert::setError($e->message());
        }

        $this->view->render('Contact/index', [
            'items'          => $contacts,
            'category'       => $this->request->get('category'),
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Noi dung lien he')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ]);
        //$items=$this->model->getAll(array('is_spam' => 0 ));
    }
    public function spamBox()
    {
        $this->view->render('Contact/index', [
            'items'          => $this->model->getAll(array('is_spam' => 1)),
            'category'       => $this->request->get('category'),
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Noi dung lien he')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ]);
    }

    public function editDepartment()
    {
        $modelInformation = VSModel::load($this->model, 'Information');
        $information      = $this->_checkRequestId($modelInformation);

        $this->view->render('Contact/department.form', [
            'information' => $information,
        ]);
    }

    public function department()
    {
        $filters = array(
            // 'author'   => $this->request->get('author'),
            'sort'   => [$this->request->get('sort') => $this->request->get('order')],
            'paging' => true,
        );

        $modelInformation = VSModel::load($this->model, 'Information');
        $informations     = $modelInformation->getAll($filters);

        VSFileHandler::requestFeatured('contact_information', VSArray::keys($informations));

        $this->view->make([
            'informations' => $informations,
        ]);
    }

    public function create()
    {
        $this->view->render('Contact/department.form');
    }

    public function postUpdateStringField()
    {
        VSJson::process(function () {
            $fieldId = $this->request->post('id');
            $value   = $this->request->post('value');

            $modelInformationField = VSModel::load($this->model, 'InformationField');
            $modelInformationField->updateStringField($fieldId, $value);
        });
    }

    public function postUpdateLocationField()
    {
        VSJson::process(function () {
            $fieldId = $this->request->post('id');
            $type    = $this->request->post('type');
            $value   = $this->request->post('value');

            $modelInformationField = VSModel::load($this->model, 'InformationField');
            $modelInformationField->updateLocationField($fieldId, $type, $value);

            $result['type'] = $type;

            return $result;
        });
    }

    public function postSaveInformation()
    {
        $modelInformation = VSModel::load($this->model, 'Information');
        $information      = $this->_checkRequestId($modelInformation);

        $postData = $this->request->post();

        $errors = [];
        $data   = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        if (false === $data) {
            $errors = $this->validate->getErrors($this);
        }

        $isRequireAddress = empty(VSSetting::s('contact_information_require_address', 0)) ? false : true;
        $isRequireLatLng  = empty(VSSetting::s('contact_information_require_latlng', 0)) ? false : true;
        if ($isRequireAddress || $isRequireLatLng) {
            foreach ($postData['field']['location'] as $location) {
                if ($isRequireAddress) {
                    $errors[] = $this->lang->t('contact_information_require_address', 'Bạn chưa nhập vào địa chỉ');
                }

                if ($isRequireLatLng) {
                    $errors[] = $this->lang->t('contact_information_require_latlng', 'Bạn chưa nhập vào tọa độ');
                }
            }
        }

        if (empty($errors)) {
            try {
                $modelInformation->start();

                if (null === $information) {
                    $information = $modelInformation->add($data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('contact_department_add_success', 'Bộ phận <b>%s</b> (#%d) đã được tạo thành công!'),
                        $information->getTitle(), $information->getId()
                    ));
                } else {
                    $modelInformation->edit($information->getId(), $data);
                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('contact_department_edit_success', 'Bộ phận <b>%s</b> (#%d) đã được cập nhật thành công!'),
                        $information->getTitle(), $information->getId()
                    ));
                }

                $modelInformation->end();

                VSRedirect::to(VSRequest::vs(0) . '/department' . (VSRequest::get('page') ? '&page=' . VSRequest::get('page') : ''));
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        VSAlert::setError($errors);
        $this->view->render('Contact/department.form', [
            'information' => $modelInformation->parseInput($this->request->post()),
        ]);
    }

    public function postNew()
    {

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
                VSModel::load('Attribute')->loadByObjects([$data->getId() => $data]);
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
        $this->view->render('Contact/index', array(
            'data'           => $data,
            'items'          => $this->model->getAll(array('is_spam' => 0)),
            'view'           => true,
            'companyName'    => $this->publicLang->t('global_company_name'),
            'contactContent' => VSString::htmlDecode($this->publicLang->t('contact_content', 'Noi dung lien he')),
            'gmapAddress'    => $this->publicLang->t('contact_gmap_address'),
        ));

        if ($data->getView() != 3) {
            $this->model->updateField($id, 'view', VSContactModel::VIEWED);
        }
    }
    public function viewSpam()
    {
        $id = $this->request->vs(2);

        try {
            $data = $this->model->getItem($id);

            if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
                VSModel::load('Attribute')->loadByObjects([$data->getId() => $data]);
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->render('Contact/index', array(
            'data'           => $data,
            'back_url'       => 'spambox',
            'items'          => $this->model->getAll(array('is_spam' => 1)),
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

        $data = $this->validate->run($this->request->post(), [], false);

        $this->publicLang->set('contact_content', VSString::htmlEncode($info['contact_info']));
        $this->publicLang->set('contact_gmap_address', $info['add_map']);
        $this->publicLang->set('global_company_name', $info['add_name']);
        VSRedirect::to(VSRequest::vs(0));
    }

    public function postView()
    {
        $info       = VSRequest::post();
        $this->mail = VSMail::getInstance();
        $this->mail->addTo($info['contact-email'], $info['name']);
        $back_url=$info['back_url'];
        $this->mail->setSubject($this->lang->t(
            VSRequest::vs(0) . '_reply_subject',
            '[' . VSSetting::s('global_website_name') . '] Trả lời liên hệ'
        ));

        $this->mail->setMessage($info['contact_reply']);

        try {
            $this->mail->send();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to($back_url);
        }

        $this->model->updateField($info['id'], 'reply', $info['contact_reply']);
        $this->model->updateField($info['id'], 'view', VSContactModel::REPLIED);

        VSRedirect::to($back_url);
    }
    public function reportSpam()
    {
        $contactId = $this->request->vs(2);

        try {
            $contact  = $this->model->getItem($contactId);
            $email = $contact->getEmail();
            $name  = $contact->getName();
            $result = $this->model->updateSpamByEmail($email);
            
            VSAskimet::submitSpam($email, $name);

            VSAlert::setSuccess(VSString::format(
                $this->lang->t('contact_report_spam_success', '<b>%d nội dung liên hệ</b> với email <b>%s &lt;%s&gt;</b> được đưa vào Spam box'),
                $result, $name, $email
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
        
        VSRedirect::to(VSRequest::referrer());
    }
    public function unSpam()
    {
        $id = $this->request->vs(2);
        try {
            $data  = $this->model->getItem($id);
            $email = $data->getEmail();
            $name  = $data->getName();
            $this->model->updateField($id, 'is_spam', 0);
            VSAskimet::submitHam($email, $name);
            VSAlert::setSuccess(VSString::format($this->lang->t('contact_edit_success', 'Đã cập nhật thành công'), $name, $id));

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
        VSRedirect::to(VSRequest::referrer());
    }
}

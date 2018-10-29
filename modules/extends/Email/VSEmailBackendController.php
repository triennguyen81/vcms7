<?php
/**
 * Class VSEmailBackendController
 */

class VSEmailBackendController extends VSControllerBackend
{
    private static $__instance = null;
    const IDS                  = 'email_ids';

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
        $this->model = VSModel::load($this);

        if (VSModule::checkInstall('Newsletter')) {
            $this->modelNewsletter = VSModel::load('Newsletter');
            $this->modelCategory   = VSModel::load('Category');

            $this->view->addGlobal('newsletterInstalled', 1);
        }

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . "_nav", ucfirst(VSRequest::vs(0))), $link);
    }

    private function __getContentNewsletter()
    {
        $contentNewsletter = '';

        if (VSModule::checkInstall('Newsletter')) {
            $adminLang = VSLanguageBackend::getInstance()->getContentLanguage()->getCode();

            if (VSSetting::s('global_language_default_public') == $adminLang) {
                $adminLang = '';
            } else {
                $adminLang .= '/';
            }

            // $contentNewsletter = VSFile::getContent(BASE_URL . $adminLang . 'newsletter/content');
            // ddd(VSRequest::doGet(BASE_URL . $adminLang . 'newsletter/content'));
            $contentNewsletter = VSRequest::doGet(BASE_URL . $adminLang . 'newsletter/content')->body;
            // VSCurl::getInstance()->start()
            //     ->setHeader('Content-Type', 'text/html; charset=utf-8')
            //     ->get(BASE_URL . $adminLang . 'newsletter/content')->getResponse();
            //     ddd(BASE_URL . $adminLang . 'newsletter/content',$contentNewsletter, VSCurl::getInstance()->getError());
            // VSCurl::getInstance()->end();
        }

        return $contentNewsletter;
    }

    public function postSend()
    {
        VSJson::process(function () {
            $result         = ['status' => true, 'message' => [], 'html' => ''];
            $emailsSelected = $this->model->getByIds(VSSession::get(self::IDS));

            if (empty($emailsSelected)) {
                $result['status']    = false;
                $result['message'][] = $this->lang->t('email_send_quick_selected_empty', 'Bạn chưa chọn email nhận nào.');
            } else {
                $postData = $this->request->post();
                $valid    = [
                    'title'   => 'required',
                    'content' => 'required',
                ];
                $content = $postData['content'];

                if ($postData['content_selected'] == 'newsletter') {
                    $content             = $this->__getContentNewsletter();
                    $postData['content'] = $content;
                }

                $data = VSValidate::getInstance()->run($postData, $valid, false);

                if ($data === false) {
                    $result['status']  = false;
                    $result['message'] = $this->validate->getErrors($this);
                } else {
                    $mail = VSMail::getInstance();

                    if (!empty($data['from_name'])) {
                        $mail->setFromName($data['from_name']);
                    }

                    $mail->setSubject($data['title']);
                    $mail->setMessage($content);

                    $count = 1;
                    foreach ($emailsSelected as $email) {
                        if ($count > VSSetting::s('email_quick_send_session', 10)) {
                            break;
                        }

                        $mail->addTo($email->getEmail(), $email->getName());
                        $mail->send();

                        $mail->resetTo();
                        unset($emailsSelected[$email->getId()]);
                        VSSession::set(self::IDS, VSArray::keys($emailsSelected));
                        $count++;
                    }

                    if (count($emailsSelected) > 0) {
                        $result['sending'] = true;
                        $result['message'] = $this->lang->t('email_send_multi_mail_session_success', 'Hệ thống đang chờ gửi tiếp.');
                    } else {
                        $result['message'] = $this->lang->t('email_send_multi_mail_session_success_all', 'Đã gửi thành công hết tất cả email đã chọn.');
                    }
                }
            }

            $result['html'] = $this->view->pureRender('Email/send.message', $result, false);

            return $result;
        });
    }

    public function send()
    {
        $emailsSelected = $this->model->getByIds(VSSession::get(self::IDS));

        if (empty($emailsSelected)) {
            VSAlert::setError($this->lang->t('email_send_quick_selected_empty', 'Bạn chưa chọn email nhận nào.'));
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->make(array(
            'contentNewsletter' => $this->__getContentNewsletter(),
            'list'              => $emailsSelected,
        ));
    }

    public function postSearch()
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/search&' . $paramsString);
    }

    public function search()
    {
        $keyword  = VSRequest::get('keyword');
        $searchIn = array('name', 'email', 'phone');

        try {
            $list = $this->model->search($keyword, $searchIn);

            $this->view->render('Email/index', array(
                'items' => $list,
                'list'  => $this->model->getByIds(VSSession::get(self::IDS)),
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function index()
    {
        VSSetting::s('email_import_name', 1);
        VSSetting::s('email_import_email', 2);
        VSSetting::s('email_import_phone', 3);
        VSSetting::s('email_import_column_limit', 3);

        $groupModel = VSModel::load($this->model, 'Group');
        $listGroups = $groupModel->getAll(false, VSSetting::s('email_groups_limit', 20), false);
        $emails     = $this->model->getAll();

        $groupModel = VSModel::load($this->model, 'Group');
        $groupModel->loadForEmails($emails);

        $this->view->make([
            'items'  => $emails,
            'list'   => $this->model->getByIds(VSSession::get(self::IDS)),
            'groups' => $listGroups,
        ]);
    }

    public function create()
    {
        $this->view->render('email/add_edit');
    }

    public function edit()
    {
        $id    = intval(VSRequest::vs(2));
        $email = $id ? $this->model->getItem($id) : array();
        $this->view->render('email/add_edit', array(
            'email' => $email,

        ));
    }
    public function postSave()
    {
        $id     = intval(VSRequest::vs(2));
        $emails = $id ? $this->model->getItem($id) : array();
        // $listCategory  = $this->modelCategory->getByModule($this);
        $this->validate->filterRules(array(
            'order'  => 'intval',
            'status' => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'title' => 'required',
                'email' => 'valid_email',
            )
        );

        if ($postData === false) {
            VSAlert::setError($this->validate->getErrors($this));

            $this->view->render('email/add_edit', array(
                // 'listCategory'  => $listCategory,
                'email' => $this->model->parseEntity($this->request->post()),
            ));

            return;
        }

        // Add new
        if (empty($emails)) {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('email/add_edit', array(
                    // 'listCategory'  => $listCategory,
                    'email' => $this->model->parseEntity($this->request->post()),
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(0) . '_add_success', 'Thêm email thành công.');
        } else {
            // Edit
            try {
                $this->model->edit($emails->getId(), $postData);
            } catch (VSException $e) {
                VSAlert::setError($e->message());
                $this->view->render('email/add_edit', array(
                    // 'listCategory'  => $listCategory,
                    'email' => $emails,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_edit_success', 'Sửa Email thành công.');
        }

        VSAlert::setSuccess($msg);

        VSRedirect::to(VSRequest::vs(0));
    }

    public function postSelect()
    {
        VSJson::process(function () {
            $id  = $this->request->post('id');
            $ids = VSSession::get(self::IDS);

            if (!empty($id)) {
                if (empty($ids)) {
                    $ids = array($id);
                } else {
                    $ids[] = $id;
                }
            }

            $idsSelected = $this->model->getByIds($ids);

            VSSession::set(self::IDS, VSArray::keys($idsSelected));

            $dataHTML = $this->view->pureRender('Email/list.selected', array(
                'list' => $idsSelected,
            ), false);

            return array('data' => $dataHTML);
        });
    }

    public function postUnSelect()
    {
        VSJson::process(function () {
            $id  = $this->request->post('id');
            $ids = VSSession::get(self::IDS);

            if (empty($ids)) {
                return ['data' => ''];
            }

            VSArray::removeKeys($ids, VSArray::keys($ids, $id));

            $idsSelected = $this->model->getByIds($ids);

            VSSession::set(self::IDS, $ids);

            $dataHTML = $this->view->pureRender('Email/list.selected', [
                'list' => $idsSelected,
            ], false);

            return ['data' => $dataHTML];
        });
    }

    public function export()
    {
        $emails = $this->model->getAll(true);
        VSFile::getInstance()->downloadExcel($emails);
    }

    public function postImport()
    {
        try {
            $file = $this->request->files('import_file');

            $excel = VSFileTypeExcel::read($file['tmp_name']);
            // Remove temporary file
            VSFile::unlink($file['tmp_name']);

            $excel->setActiveSheetIndex(0);

            $currentRow = 0;
            $colsName   = VSString::explode(VSSetting::s('email_import_name', 1), ',');
            $colsEmail  = VSString::explode(VSSetting::s('email_import_email', 2), ',');
            $colsPhone  = VSString::explode(VSSetting::s('email_import_phone', 3), ',');

            foreach ($excel->getWorksheetIterator() as $worksheet) {
                foreach ($worksheet->getRowIterator() as $row) {
                    $currentRow++;
                    // Ignore first row
                    if ($currentRow === 1) {
                        continue;
                    }

                    $cellIterator = $row->getCellIterator();
                    $cellIterator->setIterateOnlyExistingCells(false); // Loop all cells, even if it is not set
                    $currentCell = 1;

                    $rowData = array();
                    foreach ($cellIterator as $cell) {
                        if (VSArray::has($currentCell, $colsName)) {
                            $name = VSString::trim($cell->getCalculatedValue());

                            if (empty($rowData['name'])) {
                                $rowData['name'] = $name;
                            } else {
                                $rowData['name'] .= " $name";
                            }
                        }

                        if (VSArray::has($currentCell, $colsEmail)) {
                            $email = VSString::trim($cell->getCalculatedValue());
                            if (empty($email) || $this->model->checkExistEmail($email)) {
                                break;
                            }

                            if (empty($rowData['email'])) {
                                $rowData['email'] = $email;
                            } else {
                                $rowData['email'] .= $email;
                            }
                        }

                        if (VSArray::has($currentCell, $colsPhone)) {
                            $phone = VSString::clearSpace(VSString::trim($cell->getCalculatedValue()));

                            if (empty($rowData['phone'])) {
                                $rowData['phone'] = $phone;
                            } else {
                                $rowData['phone'] .= $phone;
                            }
                        }

                        $currentCell++;
                        if ($currentCell > VSSetting::s('email_import_column_limit', 3)) {
                            break;
                        }
                    }

                    if (empty($rowData)) {
                        break;
                    }

                    if (empty($rowData['email'])) {
                        continue;
                    }

                    $this->model->add($rowData);
                }

                break;
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    public function unsubscribes()
    {
        $unsubscribeModel = VSModel::load($this->model, 'Unsubscribed');
        $listUnsubscribes = $unsubscribeModel->getAll(VSSetting::s('email_list_unsubscribes_limit', 50));

        $this->view->make(array(
            'list'  => $listUnsubscribes,
            'total' => $unsubscribeModel->getCountAll(),
        ));
    }

    public function postSearchUnsubscribes($value = '')
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/searchUnsubscribes&' . $paramsString);
    }

    public function searchUnsubscribes()
    {
        $keyword          = VSRequest::get('keyword');
        $searchIn         = array('name', 'email');
        $unsubscribeModel = VSModel::load($this->model, 'Unsubscribed');

        try {
            $list = $unsubscribeModel->search($keyword, $searchIn);

            $this->view->render('Email/unsubscribes', array(
                'list' => $list,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/unsubscribes');
        }
    }

    public function deleteUnsubscribe()
    {
        $unsubscribeModel = VSModel::load($this->model, 'Unsubscribed');
        parent::delete($unsubscribeModel);
    }

    public function tasks()
    {
        $taskModel       = VSModel::load($this->model, 'Task');
        $listTasks       = $taskModel->getAll(true, VSSetting::s('email_tasks_limit', 30));
        $progressingTask = $taskModel->getDo();

        $groupModel = VSModel::load($this->model, 'Group');
        $groupModel->loadForTasks($listTasks);

        $this->view->make(array(
            'list' => $listTasks,
            'task' => $progressingTask,
        ));
    }

    public function createTask()
    {
        $groupModel = VSModel::load($this->model, 'Group');
        $listGroups = $groupModel->getAll(false);

        $this->view->addNav($this->lang->t('email_task_nav', 'Tác vụ gửi mail'), VSRequest::vs(0) . '/tasks');
        $this->view->addNav($this->lang->t('email_task_create_form_title', 'Tạo tác vụ gửi email mới'));
        $this->view->render('Email/task.form', array(
            'contentNewsletter' => $this->__getContentNewsletter(),
            'list'              => $this->model->getByIds(VSSession::get(self::IDS)),
            'groups'            => $listGroups,
        ));
    }

    public function editTask()
    {
        $taskModel  = VSModel::load($this->model, 'Task');
        $groupModel = VSModel::load($this->model, 'Group');
        $listGroups = $groupModel->getAll(false);

        try {
            $task = $taskModel->getItem(intval(VSRequest::vs(2)));

            $this->view->addNav($this->lang->t('email_task_nav', 'Tác vụ gửi mail'), VSRequest::vs(0) . '/tasks');
            $this->view->addNav($this->lang->t('email_task_edit_form_title', 'Sửa tác vụ gửi email'));
            $this->view->render('Email/task.form', array(
                'contentNewsletter' => $this->__getContentNewsletter(),
                'list'              => $this->model->getByIds(VSSession::get(self::IDS)),
                'task'              => $task,
                'groups'            => $listGroups,
            ));
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/tasks');
        }
    }

    public function viewTaskContent()
    {
        $taskModel = VSModel::load($this->model, 'Task');

        try {
            $task = $taskModel->getItem(intval(VSRequest::vs(2)));

            echo $task->getContent();
            exit;
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/tasks');
        }
    }

    public function postSaveTask()
    {
        $taskModel = VSModel::load($this->model, 'Task');
        $task      = $this->_checkRequestId($taskModel);
        $postData  = $this->request->post();
        $content   = $postData['content'];
        $valid     = array(
            'title'   => 'required',
            'content' => 'required',
        );

        if ($postData['content_selected'] == 'newsletter') {
            $postData['content'] = $this->__getContentNewsletter();
        }

        $data   = $this->validate->run($postData, $valid, false);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $emailsSelected = $this->model->getByIds(VSSession::get(self::IDS));

                if (empty($emailsSelected)) {
                    $emailsSelected = $this->model->getAll(false);
                }

                $taskModel->start();

                if ($task !== false) {
                    $taskModel->edit($task->getId(), $data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('email_task_edit_success', 'Tác vụ <b>%s (#%d)</b> được cập nhật thành công!'),
                        $task->getTitle(), $task->getId()
                    ));
                } else {
                    $taskId = $taskModel->add($data);

                    VSAlert::setSuccess($this->lang->t('email_task_add_success', 'Thêm tác vụ gửi email mới thành công!'));
                }

                $taskModel->end();

                VSRedirect::to(VSRequest::vs(0) . '/tasks');
            } catch (VSException $e) {
                $taskModel->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $groupModel = VSModel::load($this->model, 'Group');
            $listGroups = $groupModel->getAll(false);

            $this->view->render('Email/task.form', array(
                'contentNewsletter' => $this->__getContentNewsletter(),
                'list'              => $this->model->getByIds(VSSession::get(self::IDS)),
                'task'              => $task,
                'groups'            => $listGroups,
            ));
        }
    }

    private function __sendTaskErrors($task, $errors = '')
    {
        $mail = VSMail::getInstance();
        $mail->setSubject($task->getTitle() . '- Email task send errors');
        $mail->setMessage($errors);

        $mail->addTo(VSSetting::s('contact_admin_email', 'tuananh@vietsol.net'), VSSetting::s('contact_admin_name', 'Admin Website'));

        $mail->send();
    }

    private function __processTaskResending($task, $taskModel)
    {
        $limit         = VSSetting::s('email_task_send_session_limit', 50);
        $errors        = '';
        $successEmails = $task->getSuccessEmails();
        $failEmails    = $task->getFailEmails();

        if (empty($failEmails)) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::DONE);
            return;
        }

        $mail = VSMail::getInstance();

        if (!empty($task->getNameFrom())) {
            $mail->setFromName($task->getNameFrom());
        }

        $mail->setSubject($task->getTitle());
        $mail->setMessage($task->getContent());

        foreach ($failEmails as $k => $e) {
            if (VSArray::has($e, $successEmails)) {
                unset($failEmails[$k]);
                continue;
            }

            $mail->addTo($e, '');

            try {
                $mail->send();

                $successEmails[] = $e;

                unset($failEmails[$k]);
            } catch (VSException $ex) {
                $errors .= '<p><strong>' . $e . '</strong>: ' . $ex->message() . '</p>';
            }

            $mail->resetTo();
        }

        if ($taskModel->encodeEmails($successEmails) != $task->getSendSuccess()) {
            $taskModel->updateSendSuccess($task->getId(), $taskModel->encodeEmails($successEmails));
        }
        if ($taskModel->encodeEmails($failEmails) != $task->getSendFail()) {
            $taskModel->updateSendFail($task->getId(), $taskModel->encodeEmails($failEmails));
        }

        $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::RESENDING);

        // send error messages to admin email
        if (!empty($errors)) {
            $this->__sendTaskErrors($task, $errors);
        }
    }

    private function __processTaskProgressing($task, $taskModel)
    {
        $limit         = VSSetting::s('email_task_send_session_limit', 50);
        $errors        = '';
        $successEmails = $task->getSuccessEmails();
        $failEmails    = $task->getFailEmails();
        $sendedEmails  = $task->getSendedEmails();
        $taskEmails    = $this->model->getByGroups($task->getGroups());

        if (empty($taskEmails)) {
            $taskEmails = $this->model->getAll(false, $limit);
        }

        $remainEmails = $this->model->getRemains($taskEmails, $sendedEmails, $limit);

        if (empty($remainEmails)) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::DONE);
            return;
        }

        $mail = VSMail::getInstance();

        if (!empty($task->getNameFrom())) {
            $mail->setFromName($task->getNameFrom());
        }

        $mail->setSubject($task->getTitle());
        $mail->setMessage($task->getContent());

        foreach ($remainEmails as $e) {
            $mail->addTo($e->getEmail(), $e->getName());

            try {
                $mail->send();

                $successEmails[] = $e->getEmail();
            } catch (VSException $ex) {
                $errors .= '<p><strong>' . $e->getEmail() . '</strong>: ' . $ex->message() . '</p>';

                $failEmails[] = $e->getEmail();
            }

            $mail->resetTo();
        }

        if ($taskModel->encodeEmails($successEmails) != $task->getSendSuccess()) {
            $taskModel->updateSendSuccess($task->getId(), $taskModel->encodeEmails($successEmails));
        }
        if ($taskModel->encodeEmails($failEmails) != $task->getSendFail()) {
            $taskModel->updateSendFail($task->getId(), $taskModel->encodeEmails($failEmails));
        }

        $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::PROGRESSING);

        // send error messages to admin email
        if (!empty($errors)) {
            $this->__sendTaskErrors($task, $errors);
        }
    }

    public function doTask()
    {
        $taskModel  = VSModel::load($this->model, 'Task');
        $task       = $taskModel->getDo();
        $listNoWork = [
            VSEmailTaskStatus::WAITING,
            VSEmailTaskStatus::SENDING,
            VSEmailTaskStatus::PAUSING,
            VSEmailTaskStatus::DONE,
        ];

        // return if task to do not exist
        if ($task === false) {
            return;
        }

        // return if status of this task is waiting, sending, pausing, done
        if (VSArray::has($task->getStatus(), $listNoWork)) {
            return;
        }

        if ($task->getStatus() == VSEmailTaskStatus::PROGRESSING) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::SENDING);

            $groupModel = VSModel::load($this->model, 'Group');
            $groupModel->loadForTasks([$task->getId() => $task]);

            $this->__processTaskProgressing($task, $taskModel);
        }

        if ($task->getStatus() == VSEmailTaskStatus::RESENDING) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::SENDING);

            $this->__processTaskResending($task, $taskModel);
        }
    }

    public function resendTask()
    {
        $taskModel = VSModel::load($this->model, 'Task');
        $task      = $this->_checkRequestId($taskModel);

        if ($task->getTotalFail() == 0) {
            VSAlert::setError($this->lang->t('email_task_fail_empty', 'Không thể gửi lại tác vụ này vì không có email nào gửi thất bại.'));
        } else {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::RESENDING);
        }

        VSRedirect::to(VSRequest::vs(0) . '/tasks');
    }

    public function startTask()
    {
        $taskModel = VSModel::load($this->model, 'Task');
        $task      = $this->_checkRequestId($taskModel);

        if ($task->getStatus() == VSEmailTaskStatus::WAITING || $task->getStatus() == VSEmailTaskStatus::PAUSING) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::PROGRESSING);
        } else {
            VSAlert::setError($this->lang->t('email_task_start_invalid', 'Không thể kích hoạt tác vụ này vì trạng thái của tác vụ không hợp lệ.'));
        }

        VSRedirect::to(VSRequest::vs(0) . '/tasks');
    }

    public function pauseTask()
    {
        $taskModel = VSModel::load($this->model, 'Task');
        $task      = $this->_checkRequestId($taskModel);

        if ($task->getStatus() == VSEmailTaskStatus::PROGRESSING || $task->getStatus() == VSEmailTaskStatus::RESENDING) {
            $taskModel->updateStatus($task->getId(), VSEmailTaskStatus::PAUSING);
        } else {
            VSAlert::setError($this->lang->t('email_task_pause_invalid', 'Không thể tạm ngừng tác vụ này vì trạng thái của tác vụ không hợp lệ.'));
        }

        VSRedirect::to(VSRequest::vs(0) . '/tasks');
    }

    public function deleteTask()
    {
        $taskModel = VSModel::load($this->model, 'Task');
        parent::delete($taskModel);
    }

    public function showTaskProgressing()
    {
        VSJson::process(function () {
            $taskModel = VSModel::load($this->model, 'Task');
            $task      = $taskModel->getDo();

            // return if task to do not exist
            if ($task === false) {
                return ['data' => ''];
            }

            $html = $this->view->render('Email/task.progress', array(
                'task' => $task,
            ), false);

            return ['data' => $html];
        });
    }

    public function postSearchTasks($value = '')
    {
        $paramsString = VSURL::serialize(VSArray::removeKeys($this->request->post(), array('vs', 'page')));
        VSRedirect::to(VSRequest::vs(0) . '/searchTasks&' . $paramsString);
    }

    public function searchTasks()
    {
        $keyword   = VSRequest::get('keyword');
        $taskModel = VSModel::load($this->model, 'Task');
        $filters   = ['pagesize' => VSSetting::s('email_tasks_limit', 30)];

        if (empty($keyword)) {
            $filters = [];
        }

        try {
            $listTasks       = $taskModel->search($keyword, [], $filters);
            $progressingTask = $taskModel->getDo();

            $this->view->render('Email/tasks', [
                'list' => $listTasks,
                'task' => $progressingTask,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/tasks');
        }
    }

    public function groups()
    {
        $groupModel = VSModel::load($this->model, 'Group');
        $listGroups = $groupModel->getAll(true, VSSetting::s('email_groups_limit', 20));

        $this->view->addNav($this->lang->t('email_group_nav', 'Quản lý nhóm email'));
        $this->view->make([
            'list' => $listGroups,
        ]);
    }

    public function editGroup()
    {
        $groupModel = VSModel::load($this->model, 'Group');
        $listGroups = $groupModel->getAll(true, VSSetting::s('email_groups_limit', 20));

        try {
            $group = $groupModel->getItem(intval(VSRequest::vs(2)));

            $this->view->addNav($this->lang->t('email_group_nav', 'Quản lý nhóm email'), VSRequest::vs(0) . '/groups');
            $this->view->addNav($this->lang->t('email_group_edit_form_title', 'Sửa nhóm email'));
            $this->view->render('Email/groups', [
                'group' => $group,
                'list'  => $listGroups,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/groups');
        }
    }

    public function postSaveGroup()
    {
        $groupModel = VSModel::load($this->model, 'Group');
        $group      = $this->_checkRequestId($groupModel);
        $postData   = $this->request->post();
        $valid      = [
            'title' => 'required',
        ];

        $data   = $this->validate->run($postData, $valid, false);
        $errors = $this->validate->getErrors($this);

        if (empty($errors)) {
            try {
                $groupModel->start();

                if ($group !== false) {
                    $groupModel->edit($group->getId(), $data);

                    VSAlert::setSuccess(VSString::format(
                        $this->lang->t('email_group_edit_success', 'Nhóm email <b>%s (#%d)</b> được cập nhật thành công!'),
                        $group->getTitle(), $group->getId()
                    ));
                } else {
                    $taskId = $groupModel->add($data);

                    VSAlert::setSuccess($this->lang->t('email_group_add_success', 'Thêm nhóm email mới thành công!'));
                }

                $groupModel->end();

                VSRedirect::to(VSRequest::vs(0) . '/groups');
            } catch (VSException $e) {
                $groupModel->back();
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $listGroups = $groupModel->getAll(true, VSSetting::s('email_groups_limit', 20));

            $this->view->addNav($this->lang->t('email_group_nav', 'Quản lý nhóm email'), VSRequest::vs(0) . '/groups');
            $this->view->render('Email/groups', [
                'group' => $group,
                'list'  => $listGroups,
            ]);
        }
    }

    public function setGroup()
    {
        $groupModel = VSModel::load($this->model, 'Group');
        $group      = $this->_checkRequestId($groupModel);

        if (!$group) {
            VSAlert::setError($this->lang->t('email_set_group_not_exist', 'Nhóm cần thiết lập không tồn tại'));
            VSRedirect::to($this->request->vs(0));
        }

        try {
            $groupModel->start();
            $groupModel->addEmailsGroups($group->getId(), VSSession::get(self::IDS));
            $groupModel->end();

            VSSession::forget(self::IDS);
            VSAlert::setSuccess($this->lang->t('email_set_group_success', 'Thiết lập nhóm thành công!'));
        } catch (VSException $e) {
            $groupModel->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0));
    }

    public function postRemoveEmailGroup()
    {
        VSJson::process(function () {
            $groupModel = VSModel::load($this->model, 'Group');
            $groupId    = VSRequest::post('id');
            $emailId    = VSRequest::post('email_id');

            $groupModel->start();

            if (empty($groupModel->removeEmailGroup($groupId, $emailId))) {
                throw new VSException('Xóa nhóm khỏi email không thành công', 'email_remove_group_fail');
            }

            $groupModel->end();
        });
    }

    public function postRemoveTaskGroup()
    {
        VSJson::process(function () {
            $groupModel = VSModel::load($this->model, 'Group');
            $groupId    = VSRequest::post('id');
            $taskId     = VSRequest::post('task_id');

            $groupModel->start();

            if (empty($groupModel->removeTaskGroup($groupId, $taskId))) {
                throw new VSException('Xóa nhóm khỏi email không thành công', 'email_remove_group_fail');
            }

            $groupModel->end();
        });
    }
}

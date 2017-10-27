<?php
/**
 * Class VSBookingBackendController
 * @category Module
 * @package Booking
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2016 VCMS Group
 * @version 1.0
 * @since VCMS 7.5, Booking 1.0
 */

class VSBookingBackendController extends VSControllerBackend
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

        $link = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t(VSRequest::vs(0) . '_header', 'Đặt lịch hẹn'), $link);
    }

    public function index()
    {
        $this->view->make(array(
            'items'          => $this->model->getAll(),
            'paging'         => $this->model->getPagingElements(),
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
            $this->view->render('Booking/department', array(
                'data'       => $this->model->parseEntity($this->request->post(), 'booking_'),
            ));
            return;
        }

        try {
            $this->model->start();
            $articleId = $this->model->add($data);
            $this->model->end();

            $msg = $this->lang->t('booking_add_success', 'Thêm Nhân Sự thành công!');
            VSAlert::setSuccess($msg);
            VSRedirect::to('Booking/department');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Booking/department', array(
                'data'       => $this->model->parseEntity($data, 'booking_'),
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
            $this->view->render('Booking/edit', $arrData, $id);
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
            $this->view->render('booking/department', array(
                'data'       => $this->model->parseEntity($this->request->post(), 'booking_'),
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
                $this->lang->t('booking_edit_success', 'Nhân Sự %s (#%d) được cập nhật thành công!'),
                $title, $id);
            VSAlert::setSuccess($msg);
            VSRedirect::to('booking/department');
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
            $booking = $this->model->getItem($id);

            if (VSModule::checkInstall('Attribute') && VSSetting::s(VSRequest::vs(0) . '_allow_select_attribute', 0)) {
                VSModel::load('Attribute')->loadForObjects(array($data->getId() => $data));
            }
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }

        $this->view->render('Booking/index', array(
            'booking'           => $booking,
            'items'          => $this->model->getAll(),
            'view'           => true,
        ));

        if ($booking->getView() != 3) {
            $this->model->updateField($id, 'view', VSBookingModel::VIEWED);
        }
    }

    public function postReply()
    {
        $bookingId = $this->request->vs(2);

        $info       = VSRequest::post();
        $this->mail = VSMail::getInstance();
        $this->mail->setTo($info['email'], $info['name']);
        $this->mail->setSubject($this->lang->t(VSRequest::vs(0) . '_reply_subject', '[Viet Solution] Trả lời liên hệ'));
        $this->mail->setMessage($info['reply']);

        try {
            $this->mail->send();
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to('booking');
        }

        $this->model->updateField($bookingId, 'reply', $info['reply']);
        $this->model->updateField($bookingId, 'view', VSBookingModel::REPLIED);

        VSRedirect::to(VSRequest::vs(0));
    }
}

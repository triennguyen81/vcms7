<?php
/**
 * Class VSBbcodeBackendController
 * @category Module
 * @package Bbcode
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 */

class VSBbcodeBackendController extends VSControllerBackend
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
        $this->model = VSModel::load($this);

        $title = $this->lang->t('bbcode_nave', 'Quản lý mã BBcode');
        $this->view->addNav($title, 'bbcode');
    }

    public function edit() {
        $bbcode = $this->_checkRequestId();
        $bbcodes = $this->model->getAll();

        $this->view->render('Bbcode/index', array(
            'bbcode' => $bbcode,
            'bbcodes' => $bbcodes
        ));
    }

    /**
     * Saving process.
     */
    public function postSave()
    {
        $bbcode = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
            'content' => 'required'
        ), false);

        $errors = $this->validate->getErrors($this);

        $name = VSString::slugify($this->request->post('name'));
        if(empty($name)) {
            $errors[] = $this->lang->t('bbcode_name_invalid', 'Mã BBcode bạn nhập và không hợp lệ. Vui lòng nhập tối thiểu 1 ký tự không bao gồm khoảng trắng và các ký tự đặc biệt. Mã BBcode chỉ chấp nhận các ký tự - và 0-9,a-z.');
        }

        if(empty($errors)) {
            try {
                // BBcode is lower case
                $data['name'] = VSString::toLower($name);

                $bbcodeId = null;
                if(false !== $bbcode) $bbcodeId = $bbcode->getId();
                if($this->model->has($data['name'], $bbcodeId)) {
                    throw new VSException(
                        'Mã BBcode <b>[%s]</b>mà bạn nhập đã tồn tại. Vui lòng nhập vào mã khác.',
                        $data['name']
                    );
                }

                $this->model->start();
                if ($bbcode === false) {
                    $bbcodeId = $this->model->add($data);
                    $bbcode = $this->model->getItem($bbcodeId);
                    $message = VSString::format(
                        $this->lang->t('bbcode_add_success', 'Thêm mã BBcode <b>[%s]</b> thành công'),
                        $bbcode->getName()
                    );
                } else {
                    $this->model->edit($bbcode->getId(), $data);
                    $message = VSString::format(
                        $this->lang->t('bbcode_edit_success', 'Chỉnh sửa mã BBcode <b>[%s]</b> thành công'),
                        $bbcode->getName()
                    );
                }

                $this->model->end();

                VSAlert::setSuccess($message);
                VSRedirect::to('bbcode');
            } catch (VSException $e) {
                $errors[] = $e->message();
            }
        }

        if (!empty($errors)) {
            VSAlert::setError($errors);

            $bbcodes = $this->model->getAll();
            $bbcode  = $this->model->parseInput($this->request->post());

            $this->view->render('Bbcode/index', array(
                'bbcode' => $bbcode,
                'bbcodes'     => $bbcodes
            ));
        }
    }

    public function index()
    {
        $bbcodes = $this->model->getAll();

        $this->view->make(array('bbcodes' => $bbcodes));
    }
}

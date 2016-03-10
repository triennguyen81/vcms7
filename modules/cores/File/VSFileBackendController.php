<?php
/**
 * Class VSFileController
 */

class VSFileBackendController extends VSControllerBackend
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

        $this->model = VSModel::getInstance()->load($this, 'VSFileTypeModel');
    }

    public function types()
    {
        $id        = intval(VSRequest::vs(2));
        $listTypes = $this->model->getAll();
        $fileType  = $id ? $this->model->getItem($id) : array();

        $this->view->make(array(
            'listTypes' => $listTypes,
            'fileType'  => $fileType,
        ));
    }

    public function postTypes()
    {
        $id       = intval(VSRequest::vs(2));
        $fileType = $id ? $this->model->getItem($id) : array();
        $this->validate->filterRules(array(
            'file_types_mime_type' => 'sanitize_string',
            'file_types_order'     => 'intval',
            'file_types_status'    => 'intval',
        ));
        $postData = $this->validate->run($this->request->post(),
            array(
                'file_types_name'      => 'required',
                'file_types_extension' => 'required|alpha_numeric',
                'file_types_mime_type' => 'required',
                'file_types_icon'      => 'required',
            )
        );

        if ($postData === false) {
            $this->setErrors($this->validate->getErrors($this));

            $this->view->make(array(
                'listTypes' => $this->model->getAll(),
                'fileType'  => $this->model->getEntity($this->request->post()),
            ));

            return;
        }

        // Add new
        if (empty($fileType)) {
            try {
                $this->model->add($postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->make(array(
                    'listTypes' => $this->model->getAll(),
                    'fileType'  => $this->model->getEntity($this->request->post()),
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_types_add_success', 'Thêm loại file thành công.');
        } else {
            // Edit
            try {
                $this->model->edit($fileType->getId(), $postData);
            } catch (VSException $e) {
                $this->setErrors($e->message());
                $this->view->make(array(
                    'listTypes' => $this->model->getAll(),
                    'fileType'  => $fileType,
                ));

                return;
            }

            $msg = $this->lang->t(VSRequest::vs(1) . '_types_edit_success', 'Sửa loại file thành công.');
        }

        $this->setMessage($msg);

        VSRedirect::to(VSRequest::vs(0) . SLASH . VSRequest::vs(1));
    }

    public function postUpdateMultiTypes()
    {
        $this->postMultiUpdate('/types');
    }

    public function postUpload()
    {
        ddd($_FILES);
    }

    public function delete()
    {
        $id = $this->request->vs(3);

        try {
            $item = $this->model->getItem($itemId);

            $this->model->remove($itemId);

            $this->setMessage($this->lang->t(VSRequest::vs(0) . '_types_delete_success', 'Xóa loại file thành công.'));
        } catch (VSException $e) {
            $this->setErrors($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . SLASH . VSRequest::vs(1));
    }
}

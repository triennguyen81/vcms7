<?php
/**
 * Class VSTrademarkBackendController
 */

class VSTrademarkBackendController extends VSControllerBackend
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
        $this->model         = VSModel::getInstance()->load($this);
        $this->modelCategory = VSModel::getInstance()->load("VSCategoryModel");
        $this->modelLabel    = VSModel::getInstance()->load('Label');
        $this->modelFile     = VSFile::getInstance();
        $link                = (!VSRequest::vs(1) || VSRequest::vs(1) == 'index') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('trademark_header', 'Quản lý Thương Hiệu'), $link);
    }

    public function index()
    {
        $list = $this->model->getAll();

        $outputData = array(

            'list'                    => $list,

            'listFilesRepresentative' => VSFile::getInstance()->getRepresentative('trademark', array_keys($list)),

        );

        $this->view->renderWithFile('Trademark/index', $outputData);
    }
    public function add()
    {

        $this->view->addNav($this->lang->t('trademarks_create_title', 'Tạo Thương Hiệu mới'));
        $this->view->renderWithFile('Trademark/form', array(
        ));
    }

    public function postIndex()
    {

        $data = $this->validate->run($this->request->post(), array(
            'trademarks_title' => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->renderWithFile('Trademark/index', array(
                'data' => $this->model->parseEntity($this->request->post()),
            ));
            return;
        }

        try {

            $trademarkId = $this->model->add($data);

            if ($trademarkId) {
                $listFileIds = $this->request->post('hd_file_trademark_ids');
                VSFile::getInstance()->addData($listFileIds, 'trademark', $trademarkId);

            }

            $msg = $this->lang->t('trademark_add_success', "Thêm thương hiệu mới thành công!");
            VSAlert::setSuccess($msg);
            VSRedirect::to('trademark');
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            $this->view->render('Trademark/index', array(
                'data'       => $this->model->parseEntity($data),
                'list'       => $list,
                'paging'     => $paging,
                'categories' => $categories,
            ));
        }
    }
    public function edit()
    {

        $id = $this->request->vs(2);

        try {

            $data = $this->model->getItem($id);

            $list = $this->model->getAll();
            $this->view->renderWithFile('Trademark/index', array(

                'list'           => $list,

                'data'           => $data,

                'fileObjectType' => VSVirtual::getInstance()->revertPath($this->request->vs(0)),

                'fileItemId'     => $id,

                'listFiles'      => VSFile::getInstance()->getDataByListIds($this->request->vs(0), $id),

                'settingGroup'   => $this->request->vs(0),

                'edit'           => true,

            ), $id);

        } catch (VSException $e) {

            VSAlert::setError($e->message());

            VSRedirect::to('Trademark');

        }

    }

    public function postEdit()
    {

        $list = $this->model->getAll();

        $data = $this->validate->run($this->request->post(), array(

            'trademarks_title' => 'required',

        ));

        if ($data === false) {

            VSAlert::setError($this->validate->getErrors($this));

            $this->view->renderWithFile('Trademark/index', array(

                'data' => $this->model->parseEntity($this->request->post()),

                'list' => $list,

                'edit' => true,

            ));

            return;

        }

        $id = $this->request->post('trademarks_id');

        $title = $this->request->post('trademarks_title');

        try {

            $listFileIds = $this->request->post('hd_file_' . $this->request->vs(0) . '_ids');

            $this->model->edit($id, $data);

            if ($id) {

                VSFile::getInstance()->addData($listFileIds, $this->request->vs(0), $id);

            }

            $msg = sprintf($this->lang->t('trademarks_edit_success', "Thương hiệu %s (#%d) được cập nhật thành công!"), $title, $id);

            VSAlert::setSuccess($msg);

            VSRedirect::to('Trademark');

        } catch (VSException $e) {

            VSAlert::setError($e->message());

            $this->view->renderWithFile('trademark/index', array(

                'data'   => $data,

                'list'   => $list,

                'paging' => $paging,

                'edit'   => true,

            ), $id);

        }

    }
}

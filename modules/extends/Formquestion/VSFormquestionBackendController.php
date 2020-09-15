<?php

use GPBMetadata\Google\Monitoring\V3\Alert;

/**
 * Class VSFormbuilderBackendController
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */


class VSFormquestionBackendController extends VSControllerBackend {
    private static $__instance = null;

    public function add() {
        $this->view->render('Formquestion/form');
    }
    public function edit() {
        $id = $this->request->vs(2);
        $item = $this->model->getItem($id);
        $this->view->render('Formquestion/form',['item' => $item]);
    }
    public function postSave()
    {
        $question = $this->_checkRequestId($this->model);
        $data = $this->validate->run($this->request->post(), [
            'title' => 'required',
        ]);
        $errors = $this->validate->getErrors($this);
        if (empty($errors)) {
            try {
                if($question === null){
                    $this->model->add($data);
                    VSAlert::setSuccess('Câu hỏi đã thêm thành công');
                    VSRedirect::to('formquestion/index');
                }
                else{
                    $this->model->edit($question->getId(),$data);
                    VSAlert::setSuccess('Câu hỏi đã cập nhật thành công');
                    VSRedirect::to('formquestion/index');
                }
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }
        VSAlert::setError($errors);
        VSRedirect::to('formquestion/add');
    }
    public function answer()
    {
        $answers = $this->modelAnswer->getAll();
        foreach ($answers as $value) {
            $question = $this->model->getItem($value->getQuestionId());
            $value->setTitle($question->getTitle());
        }
        $this->view->render('Formquestion/answer', ['items' => $answers]);
    }
    public function answerDetail()
    {
        $id = $this->request->vs(2);
        $item = $this->modelAnswer->getItem($id);
        $question = $this->model->getItem($item->getQuestionId());
        $answers = $this->modelAnswer->getAll();
        foreach ($answers as $value) {
            $question = $this->model->getItem($value->getQuestionId());
            $value->setTitle($question->getTitle());
        }
        
        $item->setTitle($question->getTitle());
        $this->view->render('Formquestion/answer', ['items' => $answers, 'detail' => $item, 'view' => true]);
    }
    public function deleteAnswer()
    {
        $this->delete($this->modelAnswer);
    }
    /**
     * GetInstance
     * @return $__instance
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
        $this->modelAnswer = VSModel::load($this->model, 'Answer');
        //$this->modelGroup = VSModel::load($this->model,"Group");
    }
}

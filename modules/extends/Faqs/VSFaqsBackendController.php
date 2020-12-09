<?php

/**
 * Class VSFormbuilderBackendController
 * @category Module
 * @package Formbuilder
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.4.1, Formbuilder 1.0
 */


class VSFaqsBackendController extends VSControllerBackend {
    private static $__instance = null;
    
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
        $this->modelQuestion = VSModel::load($this->model,'Question');
    }
    
    public function add() {
        $this->view->render('Faqs/form');
    }
    public function edit() {
        $id = $this->request->vs(2);
        $item = $this->model->getItem($id);
        $this->view->render('Faqs/form',['item' => $item]);
    }
    public function postSave()
    {
        $faqs = $this->_checkRequestId($this->model);
        
        $postData = $this->request->post();
        $faqsPost = $this->request->post('faqs');
        $faqsData= [];
        foreach ($faqsPost['question'] as $key => $value) {
            if($value !=''){
                $item['question'] = $value;
                $item['answer'] = $faqsPost['answer'][$key];
                $faqsData[] = $item;
            }
            
        }
        if (empty($errors)) {
            try {
                if($faqs === null){
                    $id = $this->model->add($postData);
                    foreach ($faqsData as $value) {
                        $value['faqs_id'] = $id;
                        $this->modelQuestion->add($value);
                    }
                    VSAlert::setSuccess('Câu hỏi đã thêm thành công');
                    VSRedirect::to('faqs/index');
                }
                else{
                    $this->model->edit($faqs->getId(),$postData);
                    foreach ($faqsData as $value) {
                        $value['faqs_id'] = $faqs->getId();
                        $this->modelQuestion->add($value);
                    }
                    VSAlert::setSuccess('Câu hỏi đã cập nhật thành công');
                    VSRedirect::to('faqs/index');
                }
            } catch (VSException $e) {
                $errors = $e->message();
            }
        }
        VSAlert::setError($errors);
        VSRedirect::to('faqs/add');
    }
    /**
     * Delete a shared record.
     */
    public function postDeleteQuestion()
    {
        VSJson::process(function () {
            $question_id = $this->request->post('questionId');

            $this->modelQuestion->start();
            $this->modelQuestion->remove($question_id);
            $this->modelQuestion->end();
        });
    }
    public function deleteQuestion()
    {
        $this->delete($this->modelQuestion);
    }
    public function suggest()
    {
        $keyword = $this->request->get('keyword');

        if (strlen($keyword) < 3) {
            return [];
        }

        $items  = $this->model->suggest($keyword, '', VSSetting::s('faqs_suggest_limit', 10));

        foreach ($items as $item) {
            $result[] = [
                'id'   => $item->getId(),
                'text' => $item->getName(),
            ];
        }

        VSJson::response($result);
    }
    public function editQuestion()
    {
        $id = $this->request->vs(2);
        $qustion = $this->modelQuestion->getItem($id);
        $this->view->render('Faqs/form.question',['question' => $qustion, 'urlReturn' => VSRequest::referrer()]);
    }
    public function postSaveQuestion()
    {
        $id = $this->request->vs(2);
        $data = $this->request->post();
        $this->modelQuestion->edit($id,$data);
        VSRedirect::to($data['url_return']);
    }
}
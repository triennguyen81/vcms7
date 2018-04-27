<?php
/**
 * Class VSQuizBackendController
 * @category Module
 * @package  Course_Quiz
 * @author [Thịnh Ngô] <thinh.nlh@vietsol.net>
 * @copyright 2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Course 1.0
 */

trait VSQuizBackendControllerTrait
{

    public function addQuizQuestion()
    {
        $lectureId = $this->request->vs(2);
        $lecture   = $this->modelLecture->getItem($lectureId);
        // ddd($lecture);

        $this->view->addNav($this->lang->t('quiz_index_header', 'Quản lý câu trắc nghiệm'), VSRequest::vs(0) . '/indexQuiz/' . $lectureId);
        $this->view->render('Course/Quiz/form.question', [
            'lecture' => $lecture,
        ]);
    }

    public function editQuizQuestion()
    {
        $questionId = $this->request->vs(2);
        try {
            $question = $this->modelQuizQuestion->getItem($questionId);
            $lecture  = $this->modelLecture->getItem($question->getLectureId());

            $this->view->addNav($this->lang->t('quiz_index_header', 'Quản lý câu trắc nghiệm'), VSRequest::vs(0) . '/indexQuiz/' . $question->getLectureId());
            $this->view->render('Course/Quiz/form.question', [
                'question' => $question,
                'lecture'  => $lecture,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function addQuizAnswer()
    {
        $questionId = $this->request->vs(2);
        $question   = $this->modelQuizQuestion->getItem($questionId);

        $this->view->addNav($this->lang->t('quiz_index_header', 'Quản lý câu trắc nghiệm'), VSRequest::vs(0) . '/indexQuiz/' . $question->getLectureId());
        $this->view->render('Course/Quiz/form.answer', [
            'question' => $question,
        ]);
    }

    public function editQuizAnswer()
    {
        $answerId = $this->request->vs(2);
        try {
            $answer   = $this->modelQuizAnswer->getItem($answerId);
            $question = $this->modelQuizQuestion->getItem($answer->getQuestionId());

            $this->view->addNav($this->lang->t('quiz_index_header', 'Quản lý câu trắc nghiệm'), VSRequest::vs(0) . '/indexQuiz/' . $question->getLectureId());
            $this->view->render('Course/Quiz/form.answer', [
                'answer'   => $answer,
                'question' => $question,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function indexQuiz()
    {

        $lecture   = $this->_checkRequestId($this->modelLecture);
        $questions = $this->modelQuizQuestion->getAll($lecture->getId());

        $outputData = array(
            'questions' => $questions,
            'lecture'   => $lecture,

        );

        $this->view->addNav($this->lang->t('quiz_index_header', 'Quản lý câu hỏi trắc nghiệm'));
        $this->view->render('Course/Quiz/indexQuiz', $outputData);
    }

    public function postSaveQuizQuestion()
    {
        $question  = $this->_checkRequestId($this->modelQuizQuestion);
        $lectureId = $this->request->vs(3);

        $data = $this->validate->run($this->request->post(), [
            'content' => 'required',
        ], false);

        // $listFileIds = $this->request->post('hd_file_course_ids');
        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Quiz/form.question', array(
                'question' => $this->modelQuizQuestion->parseEntity($this->request->post()),
            ));
            return;
        }
        try {
            $this->modelQuizQuestion->start();

            if (false === $question) {

                $data['lecture_id'] = $lectureId;
                $questionId         = $this->modelQuizQuestion->add($data);

                $msg = $this->lang->t('quiz_add_success', "Thêm câu hỏi mới thành công!");
            } else {

                $this->modelQuizQuestion->edit($question->getId(), $data);
                $questionId = $question->getId();
                $msg        = VSString::format(
                    $this->lang->t('quiz_edit_success', "Câu hỏi %s (#%d) được cập nhật thành công!"),
                    $content, $id
                );
            }
            $this->modelQuizQuestion->end();

            VSAlert::setSuccess($msg);

            VSRedirect::to(VSRequest::vs(0) . '/indexQuiz/' . $lectureId);

        } catch (VSException $e) {
            $this->modelQuizQuestion->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Quiz/form.question', array(
                'question' => $this->modelQuizQuestion->parseEntity($data),
                'lecture'  => $this->modelLecture->getItem($lectureId),
            ));
        }
    }

    public function postSaveQuizAnswer()
    {
        $answer     = $this->_checkRequestId($this->modelQuizAnswer);
        $questionId = $this->request->vs(3);
        $lectureId  = $this->request->vs(4);

        $data = $this->validate->run($this->request->post(), [
            'content' => 'required',
        ], false);

        // $listFileIds = $this->request->post('hd_file_course_ids');
        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Quiz/form.answer', array(
                'answer' => $this->modelQuizAnswer->parseEntity($this->request->post()),
            ));
            return;
        }
        try {
            $this->modelQuizAnswer->start();

            if (false === $answer) {

                $data['question_id'] = $questionId;
                $answerId            = $this->modelQuizAnswer->add($data);

                $msg = $this->lang->t('quiz_add_success_answer', "Thêm câu trã lời mới thành công!");
            } else {

                $this->modelQuizAnswer->edit($answer->getId(), $data);
                $answerId = $answer->getId();
                $msg      = VSString::format(
                    $this->lang->t('quiz_edit_success_aswer', "Câu trã lời %s (#%d) được cập nhật thành công!"),
                    $content, $id
                );
            }
            $this->modelQuizAnswer->end();

            VSAlert::setSuccess($msg);

            VSRedirect::to(VSRequest::vs(0) . '/indexQuiz/' . $lectureId);

        } catch (VSException $e) {
            $this->modelQuizAnswer->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Quiz/form.answer', array(
                'answer'   => $this->modelQuizAnswer->parseEntity($data),
                'question' => $this->modelQuizQuestion->getItem($questionId),
            ));
        }
    }

    public function postUpdateFieldQuizAnswer()
    {
        parent::postUpdateField($this->modelQuizAnswer);
    }

}

<?php
/**
 * Class VSCourseSectionBackendControllerTrait
 * @category Module
 * @package Course_Qa
 * @author
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

trait VSQaBackendControllerTrait
{
    public function questions()
    {
        $courseId = $this->request->vs(2);
        $course   = $this->model->getItem($courseId);
        $list     = $this->modelQuestion->getAll($courseId);

        $this->view->render('Course/Question/index', [
            'list'   => $list,
            'course' => $course,
        ]);
    }

    public function createQuestion()
    {
        $listAdmin  = $this->modelAdmin->getAll();
        $listCourse = $this->model->getAll();
        $data       = array('listAdmin' => $listAdmin, 'listCourse' => $listCourse);

        $this->view->render('Course/Question/form', $data);

    }

    public function postSaveQuestion()
    {
        $question = $this->_checkRequestId($this->modelQuestion);

        $data = $this->validate->run($this->request->post(), array(
            'title' => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Question/form', array(
                'question' => $this->modelQuestion->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            $this->modelQuestion->start();

            if (false === $question) {
                $questionId = $this->modelQuestion->add($data);
                $msg        = $this->lang->t('course_question_add_success', "Thêm câu hỏi mới thành công!");
            } else {
                $this->modelQuestion->edit($question->getId(), $data);
                $questionId = $question->getId();
                $msg        = VSString::format(
                    $this->lang->t('course_question_edit_success', "Câu hỏi được cập nhật thành công!"),
                    $question->getTitle(), $question->getId()
                );
            }

            $this->modelQuestion->end();

            VSAlert::setSuccess($msg);
            $courseId = $this->modelQuestion->getItem($questionId)->getCourseId();
            VSRedirect::to(VSRequest::vs(0) . '/question/' . $courseId);
        } catch (VSException $e) {
            $this->modelQuestion->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Question/form', array(
                'question' => $this->modelQuestion->parseEntity($data),
            ));
        }
    }

    public function editQuestion()
    {
        $listAdmin  = $this->modelAdmin->getAll();
        $listCourse = $this->model->getAll();
        $questionId = $this->request->vs(2);
        $question   = $this->modelQuestion->getItem($questionId);

        $this->view->render('Course/Question/form', [
            'question'   => $question,
            'listCourse' => $listCourse,
            'listAdmin'  => $listAdmin,

        ]);
    }

    public function postMultiUpdateQuestion()
    {
        $questionId = $this->request->vs(2);
        parent::postMultiUpdate('/question/' . $questionId, $this->modelQuestion);
    }

    public function answer()
    {
        $questionId = $this->request->vs(2);
        $question   = $this->modelQuestion->getItem($questionId);
        $list       = $this->modelAnswer->getAll($questionId);
        // ddd($list);
        $link = VSRequest::vs(0) . '/question/1';
        $this->view->addNav($this->lang->t('question_header', 'Quản lý câu hỏi'), $link);

        $this->view->render('Course/Question/index.answer', [
            'list'     => $list,
            'question' => $question,
        ]);
    }
    public function addAnswer()
    {
        $listAdmin  = $this->modelAdmin->getAll();
        $questionId = $this->request->vs(2);
        $question   = $this->modelQuestion->getItem($questionId);
        $data       = array('listAdmin' => $listAdmin, 'question' => $question);

        $this->view->render('Course/Question/form.answer', $data);

    }

    public function editAnswer()
    {
        $listAdmin = $this->modelAdmin->getAll();
        $answerId  = $this->request->vs(2);
        $answer    = $this->modelAnswer->getItem($answerId);
        $question  = $this->modelQuestion->getItem($answer->getQuestionId());

        $this->view->render('Course/Question/form.answer', [
            'listAdmin' => $listAdmin,
            'answer'    => $answer,
            'question'  => $question,

        ]);
    }

    public function postSaveAnswer()
    {
        $answer = $this->_checkRequestId($this->modelAnswer);
        // ddd($answer);
        $data = $this->validate->run($this->request->post(), array(
            'content' => 'required',
        ), false);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/Question/form.answer', array(
                'question' => $this->modelQuestion->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            $this->modelAnswer->start();

            if (false === $answer) {
                $answerId = $this->modelAnswer->add($data);
                $msg      = $this->lang->t('course_answer_add_success', "Thêm trả lời mới thành công!");
            } else {
                $this->modelAnswer->edit($answer->getId(), $data);
                $answerId = $answer->getId();
                $msg      = VSString::format(
                    $this->lang->t('course_answer_edit_success', "Câu trả lời được cập nhật thành công!"),
                    $answer->getContent(), $answer->getId()
                );
            }

            $this->modelAnswer->end();

            VSAlert::setSuccess($msg);
            $questionId = $this->modelAnswer->getItem($answerId)->getQuestionId();
            VSRedirect::to(VSRequest::vs(0) . '/answer/' . $questionId);
        } catch (VSException $e) {
            $this->modelAnswer->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/Question/form.answer', array(
                'answer' => $this->modelAnswer->parseEntity($data),
            ));
        }
    }

    public function deleteAnswer()
    {
        $answerId   = $this->request->vs(2);
        $questionId = $this->modelAnswer->getItem($answerId)->getQuestionId();
        ddd($answerId);
        try {
            $item = $this->modelAnswer->getItem($answerId);

            $this->modelAnswer->start();
            $this->modelAnswer->remove($answerId);
            $this->modelAnswer->end();

            $msg = sprintf($this->lang->t('delete_success', "Câu hỏi %s (#%d) đã được xoá thành công!"), $item->getId(), $id);

            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->modelAnswer->back();
            VSAlert::setError($e->message());
        }

        VSRedirect::to(VSRequest::vs(0) . '/answer/' . $questionId);
    }

    public function postMultiUpdateAnswer()
    {
        $answerId = $this->request->vs(2);
        parent::postMultiUpdate('/answer/' . $answerId, $this->modelAnswer);
    }
}

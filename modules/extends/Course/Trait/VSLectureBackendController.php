<?php
/**
 * Class VSCourseSectionBackendControllerTrait
 * @category Module
 * @package Course
 * @author Tài Nguyễn <tai.nn@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.5
 */

trait VSLectureBackendControllerTrait
{
    public function lecturecontent()
    {
        $idlecture = $this->request->vs(2);

        $link = (VSRequest::vs(2) || VSRequest::vs(1) == 'lecturecontent') ? '' : VSRequest::vs(0);
        $this->view->addNav($this->lang->t('lecture_header', 'Quản Lý bài học'), $link);

        $lecture = $this->modelLecture->getAll($idlecture);

        $outputData = array(
            'listlecture' => $lecture,
        );
        $this->view->render('Course/section/index', $outputData);
    }
    public function addarticle()
    {
        $this->view->render('Course/lecture/formarticle');
    }
    public function addlecture()
    {
        $this->view->render('Course/lecture/formlecture');
    }
    public function addvideo()
    {
        $this->view->render('course/lecture/formvideo');
    }
    public function postSaveVideo()
    {
        $idlecture = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(

            'title'       => 'required',
            'introduce'   => 'required',
            'description' => 'required',
            'section_id'  => 'required',
        ), false);

        $listFileIds = $this->request->post('hd_file_lecture_ids');

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('course/lecture/formvideo', array(
                'lecture' => $this->modelLecture->parseEntity($this->request->post()),
            ));

            return;
        }

        try {
            $this->modelLecture->start();
            if (false === $lecture) {
                $lectureId = $this->modelLecture->add($data);
                $msg       = $this->lang->t('lecture_add_success', "Thêm Bài Học mới thành công!");
            } else {
                $this->modelLecture->edit($lecture->getId(), $data);
                $lectureId = $lecture->getId();
                $msg       = VSString::format(
                    $this->lang->t('lecture_edit_success', "Bài Học  được cập nhật thành công!"),
                    $title, $id
                );
            }
            $this->modelLecture->end();

            VSFileHandler::request('Lecture', $lectureId);

            VSAlert::setSuccess($msg);
            VSRedirect::to('VSRequest::vs(0)');
        } catch (VSException $e) {
            $this->model->back();

            VSAlert::setError($e->message());

            $this->view->render('course/lecture/formvideo', array(
                'lecture' => $this->modelLecture->parseEntity($data),
            ));
        }
    }
    public function postSaveLecture()
    {
        $idsection = $this->request->vs(2);

        $lecture = $this->_checkRequestId($this->modelLecture);

        $data = $this->validate->run($this->request->post(), array(
            'title'       => 'required',
            'introduce'   => 'required',
            'description' => 'required',
            'section_id'  => 'required',
        ), false);
        // ddd($this->request->post());
        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/lecture/formlecture', array(
                'lecture' => $this->modelLecture->parseEntity($this->request->post()),
            ));
            return;

        }
        try {
            $this->modelLecture->start();

            if (false === $lecture) {
                $lectureId = $this->modelLecture->add($data);
                $msg       = $this->lang->t('lecture_add_success', "Thêm Bài học mới thành công!");
            } else {
                $this->modelLecture->edit($lecture->getId(), $data);
                $lectureId = $lecture->getId();
                $msg       = VSString::format(
                    $this->lang->t('lecture_edit_success', "Bài học %s (#%d) được cập nhật thành công!"),
                    $idlecture
                );
            }
            $this->modelLecture->end();
            VSAlert::setSuccess($msg);
            VSRedirect::to(VSRequest::vs(0));
        } catch (VSException $e) {
            $this->modelLecture->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/lecture/formlecture', array(
                'lecture' => $this->modelLecture->parseEntity($data),
            ));
        }
    }
    public function postSaveArticle()
    {

        $lecture = $this->_checkRequestId($this->modelLecture);

        $data = $this->validate->run($this->request->post(), array(
            'title'       => 'required',
            'introduce'   => 'required',
            'description' => 'required',
            'section_id'  => 'required',
        ), false);
        // ddd($this->request->post());
        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/lecture/formlecture', array(
                'lecture' => $this->modelLecture->parseEntity($this->request->post()),
            ));
            return;

        }
        try {
            $this->modelLecture->start();

            if (false === $lecture) {
                $lectureId = $this->modelLecture->addarticle($data);
                $msg       = $this->lang->t('lecture_add_success', "Thêm Bài học mới thành công!");
            } else {
                $this->modelLecture->edit($lecture->getId(), $data);
                $lectureId = $lecture->getId();
                $msg       = VSString::format(
                    $this->lang->t('lecture_edit_success', "Bài học %s (#%d) được cập nhật thành công!"),
                    $idlecture
                );
            }
            $this->modelLecture->end();
            VSAlert::setSuccess($msg);
            VSRedirect::to(VSRequest::vs(0));
        } catch (VSException $e) {
            $this->modelLecture->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/lecture/formlecture', array(
                'lecture' => $this->modelLecture->parseEntity($data),
            ));
        }
    }
    public function deletelecture()
    {
        $idlecture = $this->request->vs(2);
        try {

            $this->modelLecture->getItem($idlecture);
            $this->modelLecture->start();
            $this->modelLecture->remove($idlecture);
            $this->modelLecture->end();
            $msg = sprintf($this->lang->t('lecture_delete_success', "Bài học %s (#%d) đã được xoá thành công!"), $idlecture);
            VSAlert::setSuccess($msg);
        } catch (VSException $e) {
            $this->modelLecture->back();
            VSAlert::setError($e->message());
        }
        VSRedirect::to(VSRequest::vs(0));
    }
    public function editlecture()
    {
        $idlecture = $this->request->vs(2);
        try {
            $data = $this->modelLecture->getItem($idlecture);
            $this->view->render('course/lecture/formarticle', array(
                'lecture' => $data,
            ));

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(1));
        }
    }

}

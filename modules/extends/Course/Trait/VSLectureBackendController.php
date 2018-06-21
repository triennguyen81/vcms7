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
    public function addLecture($course)
    {
        $sectionId = intval(VSRequest::vs(4));
        $type      = intval(VSRequest::vs(5));

        try {
            $section = $this->modelSection->getItem($sectionId);

            $this->view->addNav($this->lang->t('course_content_index_header', 'Quản lý nội dung khóa học'), VSRequest::vs(0) . '/manage/' . $course->getId() . '/content');
            if ($type == constant('VSCourseLectureType::VIDEO')) {
                $this->view->render('Course/Lecture/formvideo', [
                    'section' => $section,
                ]);
            } else {
                $this->view->render('Course/Lecture/form', [
                    'section' => $section,
                ]);
            }

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0) . '/manage/' . $course->getId() . '/content');
        }
    }

    public function postSaveVideo()
    {
        $idlecture = $this->_checkRequestId();

        $data = $this->validate->run($this->request->post(), array(

            'title'       => 'required',
            'introduce'   => 'required',
            'description' => 'required',
        ), false);
        if (intval(VSRequest::vs(3)) != "") {
            $data['section_id'] = intval(VSRequest::vs(3));
        }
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

        $lecture = $this->_checkRequestId($this->modelLecture, 2);

        $data = $this->validate->run($this->request->post(), array(
            'title'       => 'required',
            'introduce'   => 'required',
            'description' => 'required',
            // 'section_id'  => 'required',
        ), false);
        if (intval(VSRequest::vs(3)) != "") {
            $data['section_id'] = intval(VSRequest::vs(3));
        }

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));
            $this->view->render('Course/lecture/form', array(
                'lecture' => $this->modelLecture->parseEntity($this->request->post()),
            ));
            return;

        }
        try {
            $this->modelLecture->start();

            if (false === $lecture) {
                $lectureId = $this->modelLecture->addlecture($data);
                $msg       = $this->lang->t('lecture_add_success', "Thêm Bài học mới thành công!");
            } else {

                $this->modelLecture->editlecture($lecture->getId(), $data);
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

            $this->view->render('Course/lecture/form', array(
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
        // $sectionId = $this->request->vs(6);
        $idlecture = $this->request->vs(4);

        try {
            $data = $this->modelLecture->getItem($idlecture);

            $this->view->render('course/lecture/form', array(
                'lecture' => $data,
            ));

        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(1));
        }
    }

}

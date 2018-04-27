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

trait VSSectionBackendControllerTrait
{
    public function addSection($course)
    {
        $this->view->addNav($this->lang->t('course_content_index_header', 'Quản lý nội dung khóa học'), VSRequest::vs(0) . '/manage/' . $course->getId() . '/content');
        $this->view->render('Course/Section/form', [
            'course' => $course,
        ]);
    }

    public function editSection($course)
    {
        $sectionId = intval($this->request->vs(4));

        try {
            $section = $this->modelSection->getItem($id);

            $this->view->addNav($this->lang->t('course_content_index_header', 'Quản lý nội dung khóa học'), VSRequest::vs(0) . '/manage/' . $course->getId() . '/content');
            $this->view->render('Course/Section/form', [
                'section' => $section,
                'course'  => $course,
            ]);
        } catch (VSException $e) {
            VSAlert::setError($e->message());
            VSRedirect::to(VSRequest::vs(0));
        }
    }

    public function saveSection($course)
    {
        $section = $this->_checkRequestId($this->modelSection, 4);

        $data = $this->validate->run($this->request->post(), [
            'title' => 'required',
        ]);

        if ($data === false) {
            VSAlert::setError($this->validate->getErrors($this));

            $this->view->addNav($this->lang->t('course_content_index_header', 'Quản lý nội dung khóa học'), VSRequest::vs(0) . '/manage/' . $course->getId() . '/content');
            $this->view->render('Course/Section/form', [
                'section' => $this->modelSection->parseEntity($this->request->post(), $this->modelSection->getFieldPrefix()),
                'course'  => $course,
            ]);
            return;
        }

        try {
            $data['course_id'] = $course->getId();

            $this->modelSection->start();

            if (false === $section) {
                $sectionId = $this->modelSection->add($data);
                $msg       = $this->lang->t('section_add_success', "Thêm chương mới thành công!");
            } else {
                $this->modelSection->edit($section->getId(), $data);
                $sectionId = $section->getId();
                $msg       = VSString::format(
                    $this->lang->t('section_edit_success', "Chương %s (#%d) được cập nhật thành công!"),
                    $id
                );
            }

            $this->modelSection->end();

            VSFileHandler::request('section', $sectionId);

            VSAlert::setSuccess($msg);
            VSRedirect::to(VSRequest::vs(0));
        } catch (VSException $e) {
            $this->modelSection->back();

            VSAlert::setError($e->message());

            $this->view->render('Course/section/formcontent', [
                'section' => $this->modelSection->parseEntity($data),
            ]);
        }
    }
}

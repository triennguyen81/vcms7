<?php
/**
 * Class VSElearningClassEntity
 */

class VSElearningClassEntity extends VSEntity
{
    private $__registerTime = null;
    private $__startTime = null;
    private $__endTime = null;
    private $__product = null;

    protected $__teachers  = [];
    protected $__lessons   = [];
    protected $__students  = [];
    protected $__exercises = [];

    public function product() {
        return $this->__product;
    }

    public function setProduct(VSProductEntity $product) {
        $this->__product = $product;

        return $this;
    }

    public function canRegister() {
        if(empty($this->getProductId())
        || $this->isRegisterExpired()) return false;

        return true;
    }

    public function isRegisterExpired() {
        return $this->__registerTime->isEarlier(VSDateTime::create());
    }

    public function init($data = [], $fieldPrefix = '') {
        parent::init($data, $fieldPrefix);

        $this->__registerTime = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getRegisterTime());
        $this->__startTime = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getRegisterTime());
        $this->__endTime = VSDateTime::createFromFormat(VSDateTime::DB_DATETIME, $this->getRegisterTime());

        return $this;
    }

    public function hasTeacher(VSElearningTeacherEntity $teacher)
    {
        return isset($this->__teachers[$teacher->getId()]);
    }

    public function addTeachers($teachers = [])
    {
        if (!empty($teachers)) {
            $this->__teachers += $teachers;
        }

        return $this;
    }

    public function teachers()
    {
        return $this->__teachers;
    }

    public function addLessons($lessons = [])
    {
        if (!empty($lessons)) {
            $this->__lessons += $lessons;
        }

        return $this;
    }

    public function lessons()
    {
        return $this->__lessons;
    }

    public function isExpiredStudent(VSUserEntity $student) {
        if(!$this->hasStudent($student)) {
            throw new VSException('Bạn không phải là học viên của lớp học này', 'elearning_viewclass_not_student');
        }

        $student = $this->__students[$student->getId()];

        return $student->isExpired();
    }

    public function hasStudent(VSUserEntity $student) {
        return isset($this->__students[$student->getId()]);
    }

    public function addStudents($students = [])
    {
        if (empty($students)) {
            return;
        }

        $this->__students = $students;

        return $this;
    }

    public function students()
    {
        return $this->__students;
    }

    public function addExercises($exercises = [])
    {
        if (!empty($exercises)) {
            $this->__exercises = $exercises;
        }

        return $this;
    }

    public function exercises()
    {
        return $this->__exercises;
    }

}

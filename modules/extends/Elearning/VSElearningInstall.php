<?php
/**
 * Class VSElearningInstall
 * @category Module
 * @package Elearning
 * @author BabyWolf (Tony Nguyen) <tuananh@vietsol.net>
 * @copyright 2004-2018 VCMS Group
 * @version 1.0.1
 */

class VSElearningInstall extends VSInstaller implements VSInstallerInterface
{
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
        // These must be declared, the latest info of module
        $this->_setTitle('Đào tạo trực tuyến');
        $this->_setDescription('Chức năng quản lý khoá học, bài giảng trực tuyến.');
        $this->_setClass($this);
        $this->_setVersion('1.0'); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion('7.0'); // Compatible version of CMS
        $this->_setDependencies('User');
        // ->_setParentClass('SampleClass');
        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Đào tạo trực tuyến', 'elearning')->setIcon('graduation-cap')
            ->addMenu('Môn học', 'category/index/elearning')->setIcon('folder-o')
            ->addMenu('Bài giảng', 'elearning/index')->setIcon('file-text')
            ->addMenu('Bài tập', 'elearning/exercises')->setIcon('file-text')
            ->addMenu('Khóa học/Lớp học', 'elearning/classes')->setIcon('institution');

        // Adding settings

        // Table schema
        $this->_installerData
        ->addVersion('1.0')
        /**
         * Table store lessons data. Lessons can be belong to many course (using categories)
         */
            ->addTable('lessons')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('teacher_id')->setInt()->unsigned()->addComment('Id người giảng viên')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề bài giảng')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro bài giảng')
                ->addColumn('content')->setText()->addComment('Nội dung bài giảng')
                ->addColumn('order')->setSmallInt(6)->unsigned()->addComment('Thứ tự bài giảng')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addForeignKey('teacher_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
         * Table store classes data. A class included lessions and time for lessons visible.
         * @see refererence table classes_lessons table below.
         */
            ->addTable('classes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('title')->setVarchar(128)->addComment('Tên lớp')
                ->addColumn('sku')->setVarchar(128)->addComment('Mã lớp')
                ->addColumn('intro')->setVarchar(512)->addComment('Mô tả ngắn')
                ->addColumn('register_time')->setDateTime()->addComment('Hạn chót đăng ký')
                ->addColumn('start_time')->setDateTime()->addComment('Thời gian bắt đầu')
                ->addColumn('end_time')->setDateTime()->addComment('Thời gian kết thúc')
                ->addColumn('duration')->setTinyInt(4)->unsigned()->addComment('Đơn vị thời lượng')
                ->addColumn('duration_type1')->setTinyInt(2)->unsigned()->addComment('Kiểu thời lượng 1: Giờ, Tiết, Buổi...')
                ->addColumn('duration_type2')->setTinyInt(2)->unsigned()->addComment('Kiểu thời lượng 2: Ngày, Tuần, Tháng...')
                ->addColumn('total_duration')->setTinyInt(4)->unsigned()->addComment('Tổng thời lượng')
                ->addColumn('total_duration_type')->setTinyInt(1)->addComment('Kiểu thời lượng: Tuần, tháng,...')
                ->addColumn('product_id')->setInt()->unsigned()->addComment('Sản phẩm liên kết')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
        /**
         * Table store classes & lessons relationship.
         * A lessons in relationship with class can be set visible start & end time.
         */
            ->addTable('classes_lessons')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('class_id')->setInt()->unsigned()->addComment('Id lớp học')
                ->addColumn('lesson_id')->setInt()->unsigned()->addComment('Id bài giảng')
                ->addColumn('start_time')->setDateTime()->addComment('Thời gian bắt đầu xuất hiện')
                ->addColumn('end_time')->setDateTime()->addComment('Thời gian kết thúc hiển thị')
                ->addColumn('order')->setSmallInt(6)->defaultValue(0)->addComment('Thứ tự bài giảng')
                ->addForeignKey('class_id','id','classes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('lesson_id','id','lessons')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store student (use user's data) in classes.
         */
            ->addTable('users_classes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id học viên')
                ->addColumn('class_id')->setInt()->unsigned()->addComment('Id lớp học')
                ->addColumn('enroll_code')->setVarchar(16)->addComment('Mã vào lớp')
                ->addColumn('is_enrolled')->setTinyInt(1)->unsigned()->addComment('Đã đăng nhập hay chưa')
                ->addColumn('limit_time')->setDateTime()->addComment('Ngày hết hạn')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('class_id','id','classes')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
         * Table store list of teacher in a class.
        */
            ->addTable('teachers_classes')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('teacher_id')->setInt()->unsigned()->addComment('Id giảng viên của lớp')
                ->addColumn('class_id')->setInt()->unsigned()->addComment('Id lớp học')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('teacher_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('class_id','id','classes')->fkDelete('CASCADE')->fkUpdate('CASCADE')

        /**
        * Table store exercise data. related to class and lesson
        */
            ->addTable('exercises')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('teacher_id')->setInt()->unsigned()->addComment('Id người giảng viên')
                ->addColumn('title')->setVarchar(128)->addComment('Tiêu đề Bài viết')
                ->addColumn('intro')->setVarchar(512)->addComment('Intro Bài viết')
                ->addColumn('content')->setText()->addComment('Nội dung Bài viết')
                ->addColumn('comment')->setInt()->addComment('Số lượng comment')
                ->addColumn('like')->setInt()->addComment('Số lượng like')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addIndex('title')->fullText()
                ->addForeignKey('teacher_id','id','users')->fkDelete('SET NULL')->fkUpdate('CASCADE')
        /**
        * Table store exercises relate objects.
        */
            ->addTable('exercises_objects')
                ->addColumn('exercise_id')->setInt()->unsigned()->addComment('Id bài tập')
                ->addColumn('object_id')->setInt()->unsigned()->addComment('Id đối tượng liên kết với bài tập')
                ->addColumn('object_type')->setVarchar(128)->addComment('Tên đối tượng')
                ->addColumn('deadline')->setDateTime()->addComment('Thời gian kết thúc')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('exercise_id','id','exercises')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        /**
        * Table store answers of exercises.
        */
            ->addTable('answers')->setPrimaryKey('id')->setInt()->unsigned()
                ->addColumn('content')->setText()->addComment('Nội dung')
                ->addColumn('object_id')->setInt()->unsigned()->addComment('Id đối tượng')
                ->addColumn('object_type')->setVarchar(128)->addComment('Tên đối tượng')
                ->addColumn('user_id')->setInt()->unsigned()->addComment('Id user')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('user_id','id','users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
        ;

        parent::_init();
    }

    public function initData()
    {

    }
}

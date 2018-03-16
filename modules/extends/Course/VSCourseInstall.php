<?php
/**
 * Class VSCourseInstall
 * @category Module
 * @package Course
 * @author Thịnh Ngô
 * @copyright 2004-2018 VCMS Group
 * @version 1.0
 * @since VCMS 7.0, Course 1.0
 */
class VSCourseInstall extends VSInstaller implements VSInstallerInterface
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
        $this->_setTitle("Quản lý khoá học");
        $this->_setDescription("Module quản lý Khoá học");
        $this->_setClass($this);
        $this->_setVersion("1.0.0"); // Declare current version of module, this should be version of module source code package
        $this->_setCMSVersion("7.5"); // Compatible version of CMS
         // $this->_setDependencies('a');
        // ->_setParentClass('SampleClass');
         $this->_setDependencies(['admin','user']);

        parent::__construct();
    }

    public function init()
    {
        // Adding menu
        $this->addMenu('Course', 'course')->setIcon('book');
        // Adding settings
        // Table schema
        $this->_installerData->addVersion("1.0")
            //course table
            ->addTable('courses')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên khoá học')
                ->addColumn('subtitle')->setVarchar(255)->addComment('Tên phụ của khóa học ')
                ->addDescription('Mô tả')->setText()
                ->addColumn('teacher_id')->setInt(11)->unsigned()->addComment('id giảng viên')
                ->addForeignKey('teacher_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addColumn('price')->setDecimal(20,2)->unsigned()->addComment('Học phí')
                ->addColumn('type')->setTinyInt(2)->defaultValue(1)->addComment('Loại khoá học ( Công khai | Riêng tư | Bảo mật)')
                ->addColumn('status')->setTinyInt(2)->notNull()->defaultValue(1)->addComment('Tình trạng (Hiện | Ẩn | Đóng)')
                ->addCreatedAt()->addUpdatedAt()
                ->addIndex(['title','subtitle','description'])->fullText()
            ->addTable('course_goals')->setPrimaryKey('id')->setTinyInt(3)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tiêu đề mục tiêu')
                ->addColumn('course_id')->setInt(11)->unsigned()
                ->addColumn('type')->setTinyInt(2)->addComment('Loại mục tiêu ( Ai có thể tham gia khoá học này? | Cần có những kiến thức hoặc kỷ năng gi để tham gia khoá học ? | Bạn đạt được gi sau khoá học ?')
                ->addForeignKey('course_id', 'id', 'courses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                 // section table
            ->addTable('course_sections')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('introduce')->setVarchar(150)->notNull()->addComment('Giới thiệu chương / danh mục')
                ->addColumn('result')->setVarchar(255)->notNull()->addComment('Kết quả đạt được')
                ->addColumn('order')->setInt(11)->unsigned()->addComment("Thứ tự chương / danh mục")
                ->addColumn('status')->setTinyInt(1)->notNull()->defaultValue(1)->addComment('Tình trạng (Bật | Tắt )')
                ->addCreatedAt()->addUpdatedAt()
                ->addColumn('course_id')->setInt(11)->unsigned()
                ->addForeignKey('course_id', 'id', 'courses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                /*lecture table*/
             ->addTable('course_lectures')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tên bài học')
                ->addColumn('introduce')->setVarchar(150)->notNull()->addComment('Giới thiệu bài học')
                ->addColumn('description')->setText()->addComment('Mô tả ngắn')
                ->addColumn('order')->setInt(11)->unsigned()->addComment("Thứ tự bài hoc ")
                ->addColumn('type')->setTinyInt(1)->defaultValue(1)->addComment('Loại bài học [1: article, 2: video, 3: quiz]')
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addColumn('section_id')->setInt(11)->unsigned()
                ->addForeignKey('section_id', 'id', 'course_sections')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                // Resourses table
             ->addTable('course_resourses')
                ->addColumn('lecture_id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tiêu đề tài liệu tham khảo')//set-up link to document
                ->addColumn('url')->setVarchar(255)->addComment('Link tài liệu')
                ->addForeignKey('lecture_id', 'id', 'course_lectures')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                //Content_article_lecture table
            ->addTable('course_articles')
                ->addColumn('lecture_id')->setInt(11)->unsigned()->notNull()
                ->addColumn('content')->setText()->notNull()->addComment('Nội dung bài học')
                ->addForeignKey('lecture_id', 'id', 'course_lectures')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                //quiz question
            ->addTable('course_quiz_questions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('lecture_id')->setInt(11)->unsigned()->notNull()
                ->addColumn('content')->setText()->addComment('nội dung câu hỏi')
                ->addColumn('order')->setInt(11)->unsigned()->addComment("thứ tự câu hỏi")
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('lecture_id', 'id', 'course_lectures')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                 //quiz answer
            ->addTable('course_quiz_answers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('question_id')->setInt(11)->unsigned()
                ->addColumn('content')->setVarchar(600)->addComment('câu trả lời')
                ->addColumn('explain')->setText()->addComment('giải thích riêng câu trả lời')
                ->addColumn('result')->setTinyInt(1)->defaultValue(0)->addComment('Kết quả của câu trả lời [1: đúng | 0: sai]')
                ->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('question_id', 'id', 'course_quiz_questions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                //Question course
            ->addTable('course_questions')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tiêu đề câu hỏi cho khóa học')
                ->addColumn('content')->setText()->addComment('nội dung câu hỏi')
                ->addColumn('author_id')->setInt(11)->unsigned()->notNull()->addComment('ID người hỏi')
                ->addIndex('title')->fullText()->addComment('tìm kiếm câu hỏi')
                ->addColumn('course_id')->setInt(11)->unsigned()->notNull()
                ->addColumn('lecture_id')->setInt(11)->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('author_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('course_id', 'id', 'courses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('lecture_id', 'id', 'course_lectures')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('title')->fullText()
                //answer course
            ->addTable('course_answers')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('content')->setText()->addComment('nội dung câu trả lời')
                ->addColumn('author_id')->setInt(11)->unsigned()->notNull()->addComment('Id người trả lời')
                ->addColumn('question_id')->setInt(11)->unsigned()->notNull()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('author_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('question_id', 'id', 'course_questions')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                //announcement course
            ->addTable('course_announcements')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('title')->setVarchar(255)->notNull()->addComment('Tiêu đề của thông báo')
                ->addColumn('content')->setText()->addComment('nội dung thông báo')
                ->addColumn('author_id')->setInt(11)->notNull()->unsigned()->addComment('Id của người thông báo')
                ->addColumn('course_id')->setInt(11)->notNull()->unsigned()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('author_id', 'id', 'admin')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('course_id', 'id', 'courses')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addIndex('title')->fullText()
                //comment course
            ->addTable('course_announcement_comments')->setPrimaryKey('id')->setInt(11)->unsigned()
                ->addColumn('content')->setText()
                ->addColumn('author_id')->setInt(1)->notNull()->unsigned()
                ->addColumn('announcement_id')->setInt(11)->unsigned()->notNull()
                ->addStatus()->addCreatedAt()->addUpdatedAt()
                ->addForeignKey('author_id', 'id', 'users')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ->addForeignKey('announcement_id', 'id', 'course_announcements')->fkDelete('CASCADE')->fkUpdate('CASCADE')
                ;
        parent::_init();
    }

    public function initData()
    {

    }

}

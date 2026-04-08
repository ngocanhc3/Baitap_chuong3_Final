<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Student;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Tạo user admin
        User::factory()->create([
            'name' => 'Admin User',
            'email' => 'admin@edumanager.com',
        ]);

        // Tạo các khóa học tiếng Anh
        $courses = [
            [
                'name' => 'Tiếng Anh Cơ bản A1',
                'description' => 'Khóa học tiếng Anh dành cho người mới bắt đầu. Học bảng chữ cái, từ vựng cơ bản, ngữ pháp đơn giản và giao tiếp hàng ngày.',
                'price' => 2000000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Cơ bản A2',
                'description' => 'Nâng cao khả năng giao tiếp cơ bản. Học thì hiện tại đơn/tiếp diễn, thì quá khứ đơn, từ vựng về gia đình, công việc và sở thích.',
                'price' => 2500000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Trung cấp B1',
                'description' => 'Khóa học tiếng Anh trung cấp. Học các thì phức tạp, cấu trúc câu phức, từ vựng chuyên sâu và kỹ năng nghe nói nâng cao.',
                'price' => 3000000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Trung cấp B2',
                'description' => 'Chuẩn bị cho trình độ IELTS/TOEIC. Học ngữ pháp nâng cao, từ vựng học thuật và kỹ năng viết luận.',
                'price' => 3500000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Giao tiếp',
                'description' => 'Khóa học tập trung vào kỹ năng nói và nghe. Học cách giao tiếp trong tình huống thực tế như phỏng vấn, thuyết trình và đàm phán.',
                'price' => 2800000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Học thuật',
                'description' => 'Chuẩn bị cho du học và nghiên cứu. Học từ vựng học thuật, kỹ năng viết luận, đọc hiểu tài liệu chuyên ngành.',
                'price' => 4000000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Thương mại',
                'description' => 'Tiếng Anh dành cho kinh doanh. Học từ vựng kinh doanh, email chuyên nghiệp, đàm phán và thuyết trình.',
                'price' => 3200000,
                'status' => 'published',
            ],
            [
                'name' => 'Tiếng Anh Thi IELTS',
                'description' => 'Ôn luyện thi IELTS toàn diện. Luyện tập 4 kỹ năng: Listening, Reading, Writing, Speaking với giáo viên có kinh nghiệm.',
                'price' => 4500000,
                'status' => 'draft',
            ],
        ];

        foreach ($courses as $courseData) {
            $courseData['slug'] = \Illuminate\Support\Str::slug($courseData['name']);
            $course = Course::create($courseData);

            // Tạo bài học cho từng khóa học
            $lessons = match ($course->name) {
                'Tiếng Anh Cơ bản A1' => [
                    ['title' => 'Bảng chữ cái và phát âm', 'content' => 'Học bảng chữ cái tiếng Anh, quy tắc phát âm cơ bản, trọng âm và ngữ điệu.', 'video_url' => 'https://example.com/english-a1-alphabet', 'order' => 1],
                    ['title' => 'Chào hỏi và giới thiệu', 'content' => 'Cách chào hỏi lịch sự, giới thiệu bản thân và người khác. Học các cụm từ cơ bản.', 'video_url' => 'https://example.com/english-a1-greetings', 'order' => 2],
                    ['title' => 'Số đếm và ngày tháng', 'content' => 'Học cách đọc số, ngày tháng, giờ giấc và các từ vựng liên quan đến thời gian.', 'video_url' => 'https://example.com/english-a1-numbers', 'order' => 3],
                    ['title' => 'Gia đình và bạn bè', 'content' => 'Từ vựng về thành viên gia đình, mối quan hệ và cách mô tả ngoại hình.', 'video_url' => 'https://example.com/english-a1-family', 'order' => 4],
                    ['title' => 'Thì hiện tại đơn giản', 'content' => 'Học cấu trúc thì hiện tại đơn, cách dùng và bài tập thực hành.', 'video_url' => 'https://example.com/english-a1-present-simple', 'order' => 5],
                ],
                'Tiếng Anh Cơ bản A2' => [
                    ['title' => 'Thì hiện tại tiếp diễn', 'content' => 'Học cách dùng thì hiện tại tiếp diễn để diễn tả hành động đang xảy ra.', 'video_url' => 'https://example.com/english-a2-present-continuous', 'order' => 1],
                    ['title' => 'Thì quá khứ đơn', 'content' => 'Cấu trúc và cách dùng thì quá khứ đơn với động từ có quy tắc và bất quy tắc.', 'video_url' => 'https://example.com/english-a2-past-simple', 'order' => 2],
                    ['title' => 'Công việc và sở thích', 'content' => 'Từ vựng về nghề nghiệp, sở thích cá nhân và cách diễn tả sở thích.', 'video_url' => 'https://example.com/english-a2-jobs-hobbies', 'order' => 3],
                    ['title' => 'Mua sắm và ăn uống', 'content' => 'Học từ vựng về thực phẩm, mua sắm và cách đặt hàng tại nhà hàng.', 'video_url' => 'https://example.com/english-a2-shopping-food', 'order' => 4],
                    ['title' => 'Du lịch và phương tiện', 'content' => 'Từ vựng về phương tiện giao thông, du lịch và đặt phòng khách sạn.', 'video_url' => 'https://example.com/english-a2-travel', 'order' => 5],
                ],
                'Tiếng Anh Trung cấp B1' => [
                    ['title' => 'Thì tương lai', 'content' => 'Học các thì tương lai: will, going to, present continuous và present simple.', 'video_url' => 'https://example.com/english-b1-future-tenses', 'order' => 1],
                    ['title' => 'Câu điều kiện', 'content' => 'Cấu trúc câu điều kiện loại 1, 2, 3 và cách dùng trong giao tiếp.', 'video_url' => 'https://example.com/english-b1-conditionals', 'order' => 2],
                    ['title' => 'Từ vựng nâng cao', 'content' => 'Học từ đồng nghĩa, trái nghĩa và collocations (cụm từ cố định).', 'video_url' => 'https://example.com/english-b1-vocabulary', 'order' => 3],
                    ['title' => 'Kỹ năng nghe hiểu', 'content' => 'Luyện tập nghe các đoạn hội thoại, tin tức và bài giảng ngắn.', 'video_url' => 'https://example.com/english-b1-listening', 'order' => 4],
                    ['title' => 'Kỹ năng nói lưu loát', 'content' => 'Thực hành nói về các chủ đề quen thuộc và đưa ra ý kiến cá nhân.', 'video_url' => 'https://example.com/english-b1-speaking', 'order' => 5],
                ],
                'Tiếng Anh Trung cấp B2' => [
                    ['title' => 'Ngữ pháp nâng cao', 'content' => 'Học các cấu trúc ngữ pháp phức tạp như passive voice, reported speech.', 'video_url' => 'https://example.com/english-b2-advanced-grammar', 'order' => 1],
                    ['title' => 'Từ vựng học thuật', 'content' => 'Học từ vựng chuyên ngành, thuật ngữ học thuật và cách sử dụng.', 'video_url' => 'https://example.com/english-b2-academic-vocab', 'order' => 2],
                    ['title' => 'Kỹ năng viết luận', 'content' => 'Cách viết bài luận, báo cáo và email chuyên nghiệp.', 'video_url' => 'https://example.com/english-b2-writing', 'order' => 3],
                    ['title' => 'Phát âm chuẩn', 'content' => 'Luyện tập phát âm chuẩn, trọng âm và ngữ điệu tự nhiên.', 'video_url' => 'https://example.com/english-b2-pronunciation', 'order' => 4],
                    ['title' => 'Thảo luận nâng cao', 'content' => 'Thực hành thảo luận về các chủ đề phức tạp và đưa ra lập luận.', 'video_url' => 'https://example.com/english-b2-discussion', 'order' => 5],
                ],
                'Tiếng Anh Giao tiếp' => [
                    ['title' => 'Giao tiếp hàng ngày', 'content' => 'Thực hành các tình huống giao tiếp thường gặp trong cuộc sống.', 'video_url' => 'https://example.com/english-conversational-daily', 'order' => 1],
                    ['title' => 'Giao tiếp tại nơi làm việc', 'content' => 'Học cách giao tiếp chuyên nghiệp trong môi trường công sở.', 'video_url' => 'https://example.com/english-conversational-work', 'order' => 2],
                    ['title' => 'Thuyết trình trước đám đông', 'content' => 'Kỹ năng thuyết trình, sử dụng ngôn ngữ cơ thể và xử lý câu hỏi.', 'video_url' => 'https://example.com/english-conversational-presentation', 'order' => 3],
                    ['title' => 'Đàm phán và thương lượng', 'content' => 'Ngôn ngữ dùng trong đàm phán, thương lượng giá cả và thỏa thuận.', 'video_url' => 'https://example.com/english-conversational-negotiation', 'order' => 4],
                    ['title' => 'Giao tiếp qua điện thoại', 'content' => 'Kỹ năng gọi điện, nhận cuộc gọi và xử lý tình huống qua điện thoại.', 'video_url' => 'https://example.com/english-conversational-phone', 'order' => 5],
                ],
                'Tiếng Anh Học thuật' => [
                    ['title' => 'Đọc hiểu tài liệu', 'content' => 'Kỹ năng đọc và phân tích tài liệu học thuật, sách chuyên ngành.', 'video_url' => 'https://example.com/english-academic-reading', 'order' => 1],
                    ['title' => 'Viết bài nghiên cứu', 'content' => 'Cách viết bài nghiên cứu, trích dẫn nguồn và định dạng chuẩn.', 'video_url' => 'https://example.com/english-academic-writing', 'order' => 2],
                    ['title' => 'Thuyết trình học thuật', 'content' => 'Kỹ năng thuyết trình nghiên cứu, sử dụng thuật ngữ chuyên ngành.', 'video_url' => 'https://example.com/english-academic-presentation', 'order' => 3],
                    ['title' => 'Nghe bài giảng', 'content' => 'Luyện tập nghe và ghi chép bài giảng đại học.', 'video_url' => 'https://example.com/english-academic-listening', 'order' => 4],
                    ['title' => 'Thảo luận nhóm', 'content' => 'Tham gia thảo luận nhóm, đưa ra ý kiến và phản biện.', 'video_url' => 'https://example.com/english-academic-discussion', 'order' => 5],
                ],
                'Tiếng Anh Thương mại' => [
                    ['title' => 'Email kinh doanh', 'content' => 'Cách viết email chuyên nghiệp, lịch sự và hiệu quả.', 'video_url' => 'https://example.com/english-business-email', 'order' => 1],
                    ['title' => 'Hội họp và cuộc gọi', 'content' => 'Ngôn ngữ sử dụng trong hội họp, gọi điện và đàm phán kinh doanh.', 'video_url' => 'https://example.com/english-business-meetings', 'order' => 2],
                    ['title' => 'Báo cáo tài chính', 'content' => 'Từ vựng và cấu trúc dùng trong báo cáo tài chính.', 'video_url' => 'https://example.com/english-business-reports', 'order' => 3],
                    ['title' => 'Marketing và bán hàng', 'content' => 'Ngôn ngữ marketing, thuyết phục khách hàng và đàm phán bán hàng.', 'video_url' => 'https://example.com/english-business-marketing', 'order' => 4],
                    ['title' => 'Đàm phán hợp đồng', 'content' => 'Kỹ năng đàm phán, thương lượng điều khoản hợp đồng.', 'video_url' => 'https://example.com/english-business-contracts', 'order' => 5],
                ],
                'Tiếng Anh Thi IELTS' => [
                    ['title' => 'IELTS Listening', 'content' => 'Luyện tập phần thi nghe với các dạng bài và chiến lược làm bài.', 'video_url' => 'https://example.com/english-ielts-listening', 'order' => 1],
                    ['title' => 'IELTS Reading', 'content' => 'Chiến lược đọc hiểu và làm bài phần thi đọc IELTS.', 'video_url' => 'https://example.com/english-ielts-reading', 'order' => 2],
                    ['title' => 'IELTS Writing', 'content' => 'Cách viết Task 1 và Task 2 đạt điểm cao.', 'video_url' => 'https://example.com/english-ielts-writing', 'order' => 3],
                    ['title' => 'IELTS Speaking', 'content' => 'Luyện tập nói với giám khảo, xử lý các chủ đề khác nhau.', 'video_url' => 'https://example.com/english-ielts-speaking', 'order' => 4],
                    ['title' => 'Mock Tests', 'content' => 'Thi thử toàn bộ bài thi IELTS với thời gian thực.', 'video_url' => 'https://example.com/english-ielts-mock-test', 'order' => 5],
                ],
                default => [],
            };

            foreach ($lessons as $lessonData) {
                $lessonData['course_id'] = $course->id;
                Lesson::create($lessonData);
            }
        }

        // Tạo các học viên
        $students = [
            ['name' => 'Nguyễn Thị Mai', 'email' => 'nguyenthimai@email.com'],
            ['name' => 'Trần Văn Hoàng', 'email' => 'tranvanhoang@email.com'],
            ['name' => 'Lê Thị Linh', 'email' => 'lethilinh@email.com'],
            ['name' => 'Phạm Văn Đức', 'email' => 'phamvanduc@email.com'],
            ['name' => 'Đặng Thị Nga', 'email' => 'dangthinga@email.com'],
            ['name' => 'Hoàng Văn Minh', 'email' => 'hoangvanminh@email.com'],
            ['name' => 'Vũ Thị Lan', 'email' => 'vuthilan@email.com'],
            ['name' => 'Mai Văn Tùng', 'email' => 'maivantung@email.com'],
            ['name' => 'Đinh Thị Hương', 'email' => 'dinhthihuong@email.com'],
            ['name' => 'Võ Văn Nam', 'email' => 'vovannam@email.com'],
            ['name' => 'Bùi Thị Trang', 'email' => 'buithitrang@email.com'],
            ['name' => 'Đỗ Văn Hùng', 'email' => 'dovanhung@email.com'],
            ['name' => 'Ngô Thị Thu', 'email' => 'ngothithu@email.com'],
            ['name' => 'Đào Văn Long', 'email' => 'daovanlong@email.com'],
            ['name' => 'Lý Thị Hà', 'email' => 'lythiha@email.com'],
        ];

        $createdStudents = [];
        foreach ($students as $studentData) {
            $createdStudents[] = Student::create($studentData);
        }

        // Tạo đăng ký học
        $coursesList = Course::all();
        foreach ($createdStudents as $student) {
            // Mỗi học viên đăng ký 2-4 khóa học ngẫu nhiên
            $enrollmentCourses = $coursesList->random(rand(2, 4));
            foreach ($enrollmentCourses as $course) {
                Enrollment::create([
                    'student_id' => $student->id,
                    'course_id' => $course->id,
                ]);
            }
        }
    }
}

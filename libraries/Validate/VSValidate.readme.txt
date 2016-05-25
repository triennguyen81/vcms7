$this->validate->run() tui mới them 1 tham số nữa cho hàm run
public static function run($data, $validation_rules, $filter_rules, $sanitize = true)
tham số thứ 2 là dung cho validation rules, tham số thứ ba mới them vào dung cho filter rules, cho những trường hợp mình bắt buộc filter dữ lieu theo ý mình luôn mà ko cần phải hiển thị thông báo lỗi :)
mọi người có thể dung cho những field như order, status
đảm bảo dữ lieu đưa vào là số nguyên integer
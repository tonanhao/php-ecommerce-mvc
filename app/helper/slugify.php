<?php
function slugify($string) {
    // Chuyển về chữ thường
    $string = mb_strtolower($string, 'UTF-8');

    // Loại bỏ dấu tiếng Việt
    $from = [
        'à','á','ạ','ả','ã','â','ầ','ấ','ậ','ẩ','ẫ','ă','ằ','ắ','ặ','ẳ','ẵ',
        'è','é','ẹ','ẻ','ẽ','ê','ề','ế','ệ','ể','ễ',
        'ì','í','ị','ỉ','ĩ',
        'ò','ó','ọ','ỏ','õ','ô','ồ','ố','ộ','ổ','ỗ','ơ','ờ','ớ','ợ','ở','ỡ',
        'ù','ú','ụ','ủ','ũ','ư','ừ','ứ','ự','ử','ữ',
        'ỳ','ý','ỵ','ỷ','ỹ',
        'đ'
    ];
    $to = [
        'a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a','a',
        'e','e','e','e','e','e','e','e','e','e','e',
        'i','i','i','i','i',
        'o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o','o',
        'u','u','u','u','u','u','u','u','u','u','u',
        'y','y','y','y','y',
        'd'
    ];
    $string = str_replace($from, $to, $string);

    // Thay khoảng trắng bằng dấu gạch ngang
    $string = preg_replace('/\s+/', '-', $string);

    // Loại bỏ các ký tự không mong muốn khác
    $string = preg_replace('/[^a-z0-9\-]/', '', $string);

    // Loại bỏ dấu gạch ngang thừa
    $string = trim($string, '-');

    return $string;
}
?>

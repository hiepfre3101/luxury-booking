<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Lưu ảnh upload an toàn vào thư mục public.
 *
 * - Đuôi file lấy theo NỘI DUNG thật của file (MIME do server nhận diện), không dùng đuôi
 *   do người dùng gửi lên → file "shell.php" dù giả dạng ảnh cũng không thể lưu thành .php.
 * - Chỉ chấp nhận các định dạng ảnh trong ALLOWED_EXTENSIONS (lớp bảo vệ thứ hai, phòng khi
 *   một form nào đó quên khai báo rule validate).
 * - Tên file có chuỗi ngẫu nhiên → không ghi đè nhau khi upload nhiều ảnh trong cùng 1 giây.
 */
class ImageUpload
{
    /** Thư mục ảnh dùng chung (khách sạn, phòng, tỉnh, quốc gia, danh mục, loại phòng). */
    const IMAGES_DIR = 'images';

    /** Thư mục ảnh đại diện khách hàng. */
    const AVATARS_DIR = 'uploads';

    /** Rule validate dùng chung cho mọi trường upload ảnh. */
    const RULE = 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:5120';

    const ALLOWED_EXTENSIONS = ['jpg', 'jpeg', 'png', 'webp', 'gif'];

    /**
     * Lưu file vào public/{$dir} và trả về tên file (để ghi vào DB).
     *
     * @throws ValidationException nếu nội dung file không phải ảnh hợp lệ
     */
    public static function store(UploadedFile $file, string $dir = self::IMAGES_DIR, string $prefix = '', string $field = 'image'): string
    {
        $extension = strtolower((string)$file->extension()); // đoán từ nội dung file, không phải từ tên file
        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            throw ValidationException::withMessages([
                $field => ['Tệp tải lên phải là hình ảnh định dạng JPG, PNG, WEBP hoặc GIF.'],
            ]);
        }

        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'image';
        $filename = time() . '_' . $prefix . Str::lower(Str::random(6)) . '_' . Str::limit($baseName, 60, '') . '.' . $extension;

        $file->move(public_path($dir), $filename);

        return $filename;
    }
}

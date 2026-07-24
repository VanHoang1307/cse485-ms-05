# Kiến trúc hệ thống MVC Mini (Phiếu 05)

## 1. Sơ đồ luồng Request (Ví dụ: Thêm Category)

```text
1. User truy cập (Browser): /public/index.php?controller=category&action=create
2. Front Controller (`index.php`):
   - Chạy `session_start()`.
   - Kiểm tra Whitelist hợp lệ -> Nạp `CategoryController.php`.
3. `CategoryController::create()`:
   - (Nếu GET): Nạp thẳng `views/category/create.php` để hiển thị Form.
   - (Nếu POST form): 
       + Gọi `CategoryModel::create($name, $description)`.
       + `CategoryModel` thực thi PDO `INSERT INTO`.
       + Controller gán `$_SESSION['flash'] = '...'`.
       + Controller Redirect (PRG) về `action=index`.
4. Trình duyệt tải lại trang Index, View in ra HTML kèm thông báo Flash và unset session.
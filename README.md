# CSE485 - MiniShop - Phiếu bài tập 05
## Chuyển đổi ứng dụng MiniShop sang mô hình MVC (MVC Mini)

## 📖 Giới thiệu

Đây là bài thực hành **Phiếu bài tập 05** của học phần **Lập trình Web (CSE485)**.

Mục tiêu của bài tập là chuyển đổi ứng dụng MiniShop đã xây dựng ở **Phiếu 04** từ mô hình lập trình thuần (Procedural PHP) sang kiến trúc **MVC (Model - View - Controller)**.

Thông qua bài tập, sinh viên làm quen với cách tổ chức mã nguồn theo mô hình MVC, tách biệt giữa xử lý dữ liệu, điều khiển luồng chương trình và giao diện người dùng. Đây cũng là bước chuẩn bị trước khi học và phát triển ứng dụng bằng framework **Laravel**.

---

## 🎯 Mục tiêu

- Hiểu nguyên lý hoạt động của mô hình MVC.
- Tách mã nguồn theo từng thành phần:
  - **Model:** làm việc với cơ sở dữ liệu.
  - **View:** hiển thị giao diện.
  - **Controller:** xử lý request và điều hướng.
- Xây dựng Front Controller để tiếp nhận toàn bộ request.
- Thực hiện đầy đủ các chức năng CRUD cho bảng **categories**.

---

## 🏗️ Kiến trúc dự án

```
minishop-05/
│
├── config/
│   └── database.php              # Kết nối CSDL bằng PDO (Singleton)
│
├── controllers/
│   └── CategoryController.php    # Điều phối request
│
├── models/
│   └── CategoryModel.php         # Thao tác với bảng categories
│
├── views/
│   └── category/
│       ├── index.php             # Danh sách danh mục
│       ├── create.php            # Form thêm danh mục
│       └── edit.php              # Form cập nhật danh mục
│
├── public/
│   └── index.php                 # Front Controller
│
├── ARCHITECTURE.md               # Mô tả luồng hoạt động MVC
└── README.md
```

---

## ⚙️ Công nghệ sử dụng

- PHP 8.x
- MySQL / MariaDB
- PDO
- HTML5
- CSS3
- Bootstrap 5
- XAMPP

---

## 🗄️ Cơ sở dữ liệu

Sử dụng cơ sở dữ liệu:

```
minishop_cse485
```

Bảng sử dụng trong bài tập:

```
categories
```

Ví dụ cấu trúc bảng:

| Trường | Kiểu dữ liệu | Mô tả |
|---------|--------------|-------|
| id | INT | Khóa chính |
| name | VARCHAR(100) | Tên danh mục |

---

## 🚀 Chức năng

Ứng dụng thực hiện đầy đủ CRUD đối với bảng **categories**:

- Hiển thị danh sách danh mục
- Thêm danh mục mới
- Chỉnh sửa danh mục
- Xóa danh mục

---

## 🔄 Luồng xử lý MVC

Người dùng truy cập ứng dụng

↓

`public/index.php`

↓

`CategoryController`

↓

`CategoryModel`

↓

MySQL

↓

Controller

↓

View

↓

Hiển thị kết quả

---

## 📌 Nguyên tắc MVC

### Model

- Chỉ xử lý dữ liệu.
- Thực hiện các câu lệnh SQL.
- Không chứa HTML.

### View

- Hiển thị giao diện.
- Không truy vấn cơ sở dữ liệu.
- Không xử lý nghiệp vụ.

### Controller

- Tiếp nhận Request.
- Gọi Model lấy dữ liệu.
- Chọn View để hiển thị.

---

## ▶️ Hướng dẫn chạy chương trình

### Bước 1

Clone project

```bash
git clone <repository-url>
```

---

### Bước 2

Di chuyển project vào thư mục:

```
xampp/htdocs/
```

Ví dụ:

```
D:\xampp\htdocs\minishop-05
```

---

### Bước 3

Khởi động:

- Apache
- MySQL

trong XAMPP Control Panel.

---

### Bước 4

Import cơ sở dữ liệu:

```
schema.sql
```

vào MySQL.

---

### Bước 5

Mở trình duyệt:

```
http://localhost/minishop-05/public/
```

---

## 📚 Kiến thức đạt được

Sau khi hoàn thành bài tập, sinh viên có thể:

- Hiểu mô hình MVC.
- Biết cách tổ chức project PHP theo chuẩn MVC.
- Phân biệt rõ vai trò của Model, View và Controller.
- Áp dụng Front Controller.
- Chuẩn bị nền tảng để học Laravel Framework.

---

## 📖 Tài liệu tham khảo

- Giáo trình học phần CSE485
- Phiếu bài tập 05 - MVC Mini
- PHP PDO Documentation
- Laravel Documentation

---

## 👨‍💻 Tác giả

**Nguyễn Văn Hoàng**

Sinh viên ngành Hệ thống Thông tin

Trường Đại học Thủy Lợi

Học phần: **CSE485 - Lập trình Web**
<?php function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); } ?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Thêm Danh mục</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Thêm Danh mục mới</h1>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div style="color: red; font-weight: bold;"><?= h($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=category&action=create">
        <p>
            <label>Tên danh mục:</label><br>
            <input type="text" name="name" required placeholder="Nhập tên...">
        </p>
        <p>
            <label>Mô tả:</label><br>
            <input type="text" name="description" placeholder="Nhập mô tả...">
        </p>
        <button type="submit">Lưu dữ liệu</button>
    </form>
    <p><a href="index.php?controller=category&action=index">Quay lại danh sách</a></p>
</body>
</html>
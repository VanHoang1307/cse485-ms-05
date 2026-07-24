<?php
/** @var array $categories */
function h(string $s): string {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh mục (MVC)</title>
    <style>
        body { font-family: sans-serif; padding: 20px; }
        table { border-collapse: collapse; width: 100%; margin-top: 15px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        .flash { color: green; font-weight: bold; margin-bottom: 15px; }
        .flash-error { color: red; font-weight: bold; margin-bottom: 15px; }
    </style>
</head>
<body>
    <h1>Quản lý Danh mục (MVC Mini)</h1>

    <!-- Xử lý Flash Session hiển thị 1 lần -->
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="flash"><?= h($_SESSION['flash']) ?></div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>

    <p><a href="index.php?controller=category&action=create" style="padding: 5px 10px; background: #007bff; color: white; text-decoration: none;">+ Thêm mới</a></p>
    
    <table>
        <tr>
            <th>ID</th>
            <th>Tên</th>
            <th>Mô tả</th>
            <th>Hành động</th>
        </tr>
        <?php foreach ($categories as$row): ?>
            <tr>
                <td><?= (int) $row['id'] ?></td>
                <td><?= h($row['name']) ?></td>
                <td><?= h((string) ($row['description'] ?? '')) ?></td>
                <td>
                    <a href="index.php?controller=category&action=edit&id=<?= (int) $row['id'] ?>">Sửa</a> | 
                    
                    <!-- Form Xóa bằng POST (Khuyến nghị bảo mật) -->
                    <form method="POST" action="index.php?controller=category&action=delete" style="display:inline;" onsubmit="return confirm('Bạn có chắc muốn xóa?');">
                        <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                        <button type="submit" style="color: red; background: none; border: none; cursor: pointer; text-decoration: underline;">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
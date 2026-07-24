<?php 
/** @var array $category */
function h(string $s): string { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); } 
?>
<!DOCTYPE html>
<html lang="vi">
<head><meta charset="UTF-8"><title>Sửa Danh mục</title></head>
<body style="font-family: sans-serif; padding: 20px;">
    <h1>Sửa Danh mục #<?= (int) $category['id'] ?></h1>

    <?php if (!empty($_SESSION['flash_error'])): ?>
        <div style="color: red; font-weight: bold;"><?= h($_SESSION['flash_error']) ?></div>
        <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>

    <form method="POST" action="index.php?controller=category&action=edit&id=<?= (int) $category['id'] ?>">
        <p>
            <label>Tên danh mục:</label><br>
            <input type="text" name="name" value="<?= h($category['name']) ?>" required>
        </p>
        <p>
            <label>Mô tả:</label><br>
            <input type="text" name="description" value="<?= h((string) ($category['description'] ?? '')) ?>">
        </p>
        <button type="submit">Cập nhật</button>
    </form>
    <p><a href="index.php?controller=category&action=index">Hủy</a></p>
</body>
</html>
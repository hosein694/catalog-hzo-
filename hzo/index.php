<?php
require 'db_hzo.php';

// افزودن آیتم جدید
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['title'])) {
    $title = trim($_POST['title']);
    if ($title !== '') {
        $title = $mysqli->real_escape_string($title);
        $mysqli->query("INSERT INTO items_hzo (`title`) VALUES ('$title')");
    }
}

// حذف آیتم (اختیاری)
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $mysqli->query("DELETE FROM items_hzo WHERE id = $id");
}

// دریافت ۱۰ مورد آخر
$result = $mysqli->query("SELECT id, title, created_at FROM items_hzo ORDER BY created_at DESC LIMIT 10");
$items = $result->fetch_all(MYSQLI_ASSOC);

// شمارش کل آیتم‌ها
$countResult = $mysqli->query("SELECT COUNT(*) AS c FROM items_hzo");
$totalCount = $countResult->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8">
    <title>My List – hzo</title>
    <style>
        body { font-family: sans-serif; margin: 2em; direction: rtl; }
        form { margin-bottom: 1em; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border: 1px solid #ccc; padding: 0.5em; text-align: center; }
        .count { margin-top: 1em; font-weight: bold; }
    </style>
</head>
<body>

<h1>My List – hzo</h1>

<form method="POST">
    <input type="text" name="title" placeholder="عنوان آیتم" required>
    <button type="submit">افزودن</button>
</form>

<?php if (count($items) > 0): ?>
    <table>
        <tr>
            <th>شناسه</th>
            <th>عنوان</th>
            <th>تاریخ</th>
            <th>عملیات</th>
        </tr>
        <?php foreach ($items as $item): ?>
            <tr>
                <td><?= $item['id'] ?></td>
                <td><?= htmlspecialchars($item['title']) ?></td>
                <td><?= $item['created_at'] ?></td>
                <td><a href="?delete=<?= $item['id'] ?>" onclick="return confirm('حذف شود؟')">حذف</a></td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php else: ?>
    <p>هنوز آیتمی وجود ندارد.</p>
<?php endif; ?>

<p class="count">تعداد کل آیتم‌ها: <?= $totalCount ?></p>

</body>
</html>

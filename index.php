<?php
session_start();

$books = require __DIR__ . '/data/books.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $bookId = isset($_POST['book_id']) ? (int)$_POST['book_id'] : 0;

    if ($action === 'add' && $bookId > 0) {
        $_SESSION['cart'][$bookId] = ($_SESSION['cart'][$bookId] ?? 0) + 1;
        $message = 'Đã thêm sách vào giỏ hàng!';
    } elseif ($action === 'remove' && isset($_SESSION['cart'][$bookId])) {
        unset($_SESSION['cart'][$bookId]);
        $message = 'Đã xóa sách khỏi giỏ hàng.';
    } elseif ($action === 'clear') {
        $_SESSION['cart'] = [];
        $message = 'Đã làm trống giỏ hàng.';
    }
}

$search = trim($_GET['q'] ?? '');
$selectedCategory = trim($_GET['category'] ?? '');

$categories = array_values(array_unique(array_column($books, 'category')));
$bookMap = [];
foreach ($books as $b) {
    $bookMap[$b['id']] = $b;
}

$filteredBooks = array_filter($books, function ($book) use ($search, $selectedCategory) {
    $matchesCategory = $selectedCategory === '' || $book['category'] === $selectedCategory;
    $matchesSearch = $search === ''
        || stripos($book['title'], $search) !== false
        || stripos($book['author'], $search) !== false;
    return $matchesCategory && $matchesSearch;
});

$cartTotal = 0;
$cartCount = 0;
foreach ($_SESSION['cart'] as $id => $qty) {
    if (isset($bookMap[$id])) {
        $cartTotal += $bookMap[$id]['price'] * $qty;
        $cartCount += $qty;
    }
}

function formatVnd(int $amount): string {
    return number_format($amount, 0, ',', '.') . ' ₫';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP Bookstore - CI/CD Demo</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <header class="header">
        <div class="container header-inner">
            <div>
                <h1>PHP Bookstore</h1>
                <p>Đề 02 - Câu 1 (CI/CD GitHub Actions → FTP Hosting) | Bùi Trung Tính - PH52302017</p>
            </div>
            <div class="cart-badge">
                Giỏ hàng: <strong><?= $cartCount ?></strong> sản phẩm (<?= formatVnd($cartTotal) ?>)
            </div>
        </div>
    </header>

    <main class="container">
        <?php if ($message !== ''): ?>
            <div class="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="GET" class="filter-bar">
            <input
                type="text"
                name="q"
                placeholder="Tìm theo tên sách hoặc tác giả..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            >
            <select name="category">
                <option value="">Tất cả thể loại</option>
                <?php foreach ($categories as $cat): ?>
                    <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedCategory === $cat ? 'selected' : '' ?>>
                        <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-primary">Lọc sách</button>
            <?php if ($search !== '' || $selectedCategory !== ''): ?>
                <a href="index.php" class="btn btn-secondary">Xóa lọc</a>
            <?php endif; ?>
        </form>

        <section class="book-grid">
            <?php if (empty($filteredBooks)): ?>
                <p class="empty-state">Không tìm thấy sách phù hợp.</p>
            <?php else: ?>
                <?php foreach ($filteredBooks as $book): ?>
                    <article class="book-card">
                        <span class="category-tag"><?= htmlspecialchars($book['category'], ENT_QUOTES, 'UTF-8') ?></span>
                        <h2><?= htmlspecialchars($book['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="author">Tác giả: <?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="desc"><?= htmlspecialchars($book['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="card-footer">
                            <span class="price"><?= formatVnd($book['price']) ?></span>
                            <form method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
                                <button type="submit" class="btn btn-primary">Thêm vào giỏ</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            <?php endif; ?>
        </section>

        <?php if (!empty($_SESSION['cart'])): ?>
            <section class="cart-section">
                <div class="cart-header">
                    <h3>Giỏ hàng hiện tại</h3>
                    <form method="POST">
                        <input type="hidden" name="action" value="clear">
                        <button type="submit" class="btn btn-danger">Xóa toàn bộ</button>
                    </form>
                </div>
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>Tên sách</th>
                            <th>Số lượng</th>
                            <th>Đơn giá</th>
                            <th>Thành tiền</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($_SESSION['cart'] as $id => $qty): ?>
                            <?php if (!isset($bookMap[$id])) continue; $item = $bookMap[$id]; ?>
                            <tr>
                                <td><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= (int)$qty ?></td>
                                <td><?= formatVnd($item['price']) ?></td>
                                <td><?= formatVnd($item['price'] * $qty) ?></td>
                                <td>
                                    <form method="POST">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="book_id" value="<?= (int)$id ?>">
                                        <button type="submit" class="btn btn-secondary">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <div class="cart-total">Tổng cộng: <strong><?= formatVnd($cartTotal) ?></strong></div>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>

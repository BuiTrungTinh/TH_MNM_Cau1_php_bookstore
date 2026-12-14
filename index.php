<?php
session_start();

$dbConfig = file_exists(__DIR__ . '/config.php') ? require __DIR__ . '/config.php' : [];
$usingDb = false;
$dbError = '';
$books = [];
$categories = [];

if (!empty($dbConfig['host']) && !empty($dbConfig['name']) && !empty($dbConfig['user'])) {
    try {
        $dsn = sprintf(
            'mysql:host=%s;dbname=%s;charset=utf8',
            $dbConfig['host'],
            $dbConfig['name']
        );
        $pdo = new PDO($dsn, $dbConfig['user'], $dbConfig['pass'] ?? '', [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);

        $catStmt = $pdo->query('SELECT cat_id, cat_name FROM category ORDER BY cat_name ASC');
        foreach ($catStmt->fetchAll() as $row) {
            $categories[$row['cat_id']] = $row['cat_name'];
        }

        $sql = '
            SELECT b.book_id, b.book_name, b.description, b.price, b.cat_id,
                   COALESCE(c.cat_name, b.cat_id) AS cat_name,
                   COALESCE(p.pub_name, b.pub_id) AS pub_name
            FROM book b
            LEFT JOIN category c ON b.cat_id = c.cat_id
            LEFT JOIN publisher p ON b.pub_id = p.pub_id
            ORDER BY b.book_id ASC
        ';
        foreach ($pdo->query($sql)->fetchAll() as $row) {
            $books[] = [
                'id' => (string)$row['book_id'],
                'title' => (string)$row['book_name'],
                'author' => 'NXB ' . (string)$row['pub_name'],
                'cat_id' => (string)$row['cat_id'],
                'category' => (string)$row['cat_name'],
                'price' => (int)$row['price'],
                'description' => (string)$row['description'],
            ];
        }
        $usingDb = true;
    } catch (Throwable $e) {
        $dbError = $e->getMessage();
    }
}

if (!$usingDb) {
    $fallbackBooks = require __DIR__ . '/data/books.php';
    foreach ($fallbackBooks as $b) {
        $books[] = [
            'id' => (string)$b['id'],
            'title' => $b['title'],
            'author' => $b['author'],
            'cat_id' => $b['category'],
            'category' => $b['category'],
            'price' => (int)$b['price'],
            'description' => $b['description'],
        ];
        $categories[$b['category']] = $b['category'];
    }
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $bookId = trim((string)($_POST['book_id'] ?? ''));

    if ($action === 'add' && $bookId !== '') {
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

$bookMap = [];
foreach ($books as $b) {
    $bookMap[$b['id']] = $b;
}

$filteredBooks = array_filter($books, function ($book) use ($search, $selectedCategory) {
    $matchesCategory = $selectedCategory === '' || $book['cat_id'] === $selectedCategory;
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

function shortText(string $text, int $limit = 160): string {
    $clean = trim(preg_replace('/\s+/', ' ', $text));
    if (function_exists('mb_strlen') && mb_strlen($clean, 'UTF-8') > $limit) {
        return mb_substr($clean, 0, $limit, 'UTF-8') . '...';
    }
    return strlen($clean) > $limit ? substr($clean, 0, $limit) . '...' : $clean;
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
                <p>Đề 02 - Câu 1 (CI/CD GitHub Actions → InfinityFree) XIN CHÀO | Bùi Trung Tính - DH52302017</p>
            </div>
            <div class="cart-badge">
                Giỏ hàng: <strong><?= $cartCount ?></strong> sản phẩm (<?= formatVnd($cartTotal) ?>)
            </div>
        </div>
    </header>

    <main class="container">
        <?php if ($usingDb): ?>
            <div class="alert">
                Nguồn dữ liệu: <strong>MySQL Database (<?= htmlspecialchars($dbConfig['name'], ENT_QUOTES, 'UTF-8') ?>)</strong> — Tổng cộng <?= count($books) ?> đầu sách.
            </div>
        <?php elseif ($dbError !== ''): ?>
            <div class="alert" style="background:#fef2f2;color:#991b1b;border-color:#fecaca;">
                Không kết nối được MySQL (đang dùng dữ liệu mẫu): <?= htmlspecialchars($dbError, ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <?php if ($message !== ''): ?>
            <div class="alert"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
        <?php endif; ?>

        <form method="GET" class="filter-bar">
            <input
                type="text"
                name="q"
                placeholder="Tìm theo tên sách hoặc nhà xuất bản..."
                value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
            >
            <select name="category">
                <option value="">Tất cả thể loại</option>
                <?php foreach ($categories as $catId => $catName): ?>
                    <option value="<?= htmlspecialchars((string)$catId, ENT_QUOTES, 'UTF-8') ?>" <?= $selectedCategory === (string)$catId ? 'selected' : '' ?>>
                        <?= htmlspecialchars((string)$catName, ENT_QUOTES, 'UTF-8') ?>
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
                        <p class="author"><?= htmlspecialchars($book['author'], ENT_QUOTES, 'UTF-8') ?> • Mã: <?= htmlspecialchars($book['id'], ENT_QUOTES, 'UTF-8') ?></p>
                        <p class="desc"><?= htmlspecialchars(shortText($book['description']), ENT_QUOTES, 'UTF-8') ?></p>
                        <div class="card-footer">
                            <span class="price"><?= formatVnd($book['price']) ?></span>
                            <form method="POST">
                                <input type="hidden" name="action" value="add">
                                <input type="hidden" name="book_id" value="<?= htmlspecialchars($book['id'], ENT_QUOTES, 'UTF-8') ?>">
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
                                        <input type="hidden" name="book_id" value="<?= htmlspecialchars((string)$id, ENT_QUOTES, 'UTF-8') ?>">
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

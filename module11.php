<?php
require_once '..\module 9\db.connectionmysqli.php';

$db = DatabaseMySQLi::getInstance();
$conn = $db->getConnection(); // الاتصال مرة واحدة

// 📌 Pagination setup
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $limit;

$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$params = [];
$search_sql = "";

if ($search !== '') {
    $search_sql = "WHERE product_name LIKE ?";
    $params[] = "%$search%";
}

// 📌 Count total products for pagination
$count_sql = "SELECT COUNT(*) as total FROM products $search_sql";
$stmt_count = $conn->prepare($count_sql);

if (!empty($params)) {
    $types = str_repeat('s', count($params));
    $stmt_count->bind_param($types, ...$params);
}

$stmt_count->execute();
$result_count = $stmt_count->get_result();
$total_rows = $result_count->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// 📌 Fetch products for current page
$sql = "SELECT * FROM products $search_sql LIMIT ?, ?";
$stmt = $conn->prepare($sql);

$types = '';
$bind_params = [];

if (!empty($params)) {
    $types .= str_repeat('s', count($params));
    $bind_params = $params;
}

$types .= 'ii'; // start, limit
$bind_params[] = $start;
$bind_params[] = $limit;

// ربط كل المعلمات
$stmt->bind_param($types, ...$bind_params);
$stmt->execute();
$result = $stmt->get_result();
?>

<!-- HTML -->
<form method="get" action="">
    <input type="text" name="search" placeholder="Search product..." value="<?php echo htmlspecialchars($search); ?>">
    <button type="submit">Search</button>
</form>

<table border="1" cellpadding="10" cellspacing="0">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Price</th>
    </tr>
    <?php while($row = $result->fetch_assoc()): ?>
    <tr>
        <td><?php echo htmlspecialchars($row['product_id']); ?></td>
        <td><?php echo htmlspecialchars($row['product_name']); ?></td>
        <td><?php echo htmlspecialchars($row['product_price']); ?></td>
    </tr>
    <?php endwhile; ?>
</table>

<!-- Pagination links -->
<div>
    <?php for($i = 1; $i <= $total_pages; $i++): ?>
        <a href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
    <?php endfor; ?>
</div>

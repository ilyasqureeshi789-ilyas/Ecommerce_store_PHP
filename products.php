<?php
include 'config.php';
$page_title = "Products - " . SITE_NAME;
include 'header.php';

// Get filters
$category_id = $_GET['category'] ?? '';
$search = $_GET['search'] ?? '';

// Build query
$sql = "SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
$params = [];

if ($category_id) {
    $sql .= " AND p.category_id = ?";
    $params[] = $category_id;
}

if ($search) {
    $sql .= " AND (p.name LIKE ? OR p.description LIKE ? OR p.brand LIKE ?)";
    $search_term = "%$search%";
    $params[] = $search_term;
    $params[] = $search_term;
    $params[] = $search_term;
}

$sql .= " ORDER BY p.created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll();

// Get categories
$categories = $pdo->query("SELECT * FROM categories")->fetchAll();

// Get total products count
$total_products = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
?>

<div class="container mt-4">
    <div class="row mb-4">
        <div class="col-12">
            <h1>Our Bicycles</h1>
            <p>Discover amazing collection of branded cycles</p>
        </div>
    </div>

    <div class="row">
        <!-- Categories Sidebar -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5>Categories</h5>
                </div>
                <div class="card-body">
                    <div class="list-group">
                        <a href="products.php" class="list-group-item list-group-item-action <?= !$category_id ? 'active' : '' ?>">
                            All Categories <span class="badge bg-secondary"><?= $total_products ?></span>
                        </a>
                        <?php foreach ($categories as $cat): 
                            $count_stmt = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
                            $count_stmt->execute([$cat['id']]);
                            $product_count = $count_stmt->fetchColumn();
                        ?>
                        <a href="products.php?category=<?= $cat['id'] ?>" class="list-group-item list-group-item-action <?= $category_id == $cat['id'] ? 'active' : '' ?>">
                            <?= $cat['name'] ?> <span class="badge bg-secondary"><?= $product_count ?></span>
                        </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="col-md-9">
            <!-- Search Box -->
            <div class="card mb-4">
                <div class="card-body">
                    <form method="GET" class="d-flex">
                        <input type="text" name="search" class="form-control me-2" placeholder="Search products..." value="<?= htmlspecialchars($search) ?>">
                        <button type="submit" class="btn btn-primary">Search</button>
                    </form>
                </div>
            </div>

            <!-- Products -->
            <div class="row">
                <?php if (empty($products)): ?>
                    <div class="col-12 text-center py-5">
                        <h4>No products found</h4>
                        <p>Try different search or category</p>
                        <a href="products.php" class="btn btn-primary">View All</a>
                    </div>
                <?php else: ?>
                    <?php foreach ($products as $product): ?>
                    <div class="col-lg-4 col-md-6 mb-4">
                        <div class="card product-card h-100">
                            <img src="https://images.unsplash.com/photo-1485965120184-e220f721d03e?w=400&h=300&fit=crop&q=80" class="card-img-top" alt="<?= $product['name'] ?>">
                            <div class="card-body">
                                <h5 class="card-title"><?= $product['name'] ?></h5>
                                <p class="card-text"><?= $product['brand'] ?></p>
                                <p class="card-text">
                                    <?php if ($product['sale_price']): ?>
                                        <span class="h5 text-primary">$<?= number_format($product['sale_price'], 2) ?></span>
                                        <span class="text-muted text-decoration-line-through">$<?= number_format($product['price'], 2) ?></span>
                                    <?php else: ?>
                                        <span class="h5 text-primary">$<?= number_format($product['price'], 2) ?></span>
                                    <?php endif; ?>
                                </p>
                                <a href="product-details.php?id=<?= $product['id'] ?>" class="btn btn-primary">View Details</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
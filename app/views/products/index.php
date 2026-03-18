<link rel="stylesheet" href="/css/style.css">

<h1>Products</h1>
<?php if(!empty($products)): ?>
    <ul>
        <?php foreach($products as $p): ?>
            <li>
                <?= htmlspecialchars($p['name']) ?> - Php <?= number_format($p['price'], 2) ?>
                <form method="POST" action="<?= BASE_URL ?>/cart/add" style="display:inline;">
                    <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" style="width:50px;">
                    <button type="submit">Add to Cart</button>
                </form>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php if($isLoggedIn): ?>
        <p>Welcome, <?= htmlspecialchars($_SESSION['username']) ?>! <a href="<?= BASE_URL ?>/cart">View Cart</a> | <a href="<?= BASE_URL ?>/logout">Logout</a></p>
    <?php else: ?>
        <p><a href="<?= BASE_URL ?>/login">Login</a> | <a href="<?= BASE_URL ?>/register">Register</a></p>
    <?php endif; ?>
<?php else: ?>
    <p>No products available.</p>
<?php endif; ?>
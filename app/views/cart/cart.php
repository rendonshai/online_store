<link rel="stylesheet" href="/css/style.css">

<h1>Your Cart</h1>
<?php if(!empty($products)): ?>
    <ul>
        <?php foreach($products as $p): ?>
            <li>
                <?= htmlspecialchars($p['name']) ?> - Php <?= number_format($p['price'], 2) ?> x <?= $p['quantity'] ?> = Php <?= number_format($p['price'] * $p['quantity'], 2) ?>
                <a href="<?= BASE_URL ?>/cart/remove?id=<?= $p['id'] ?>">Remove</a>
            </li>
        <?php endforeach; ?>
    </ul>
    <p>Total: Php <?= number_format($total, 2) ?></p>
    <?php if(isset($_SESSION['user_id'])): ?>
        <a href="<?= BASE_URL ?>/checkout">Checkout</a>
    <?php else: ?>
        <p>Please <a href="<?= BASE_URL ?>/login">login</a> to checkout.</p>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>/">Continue Shopping</a>
<?php else: ?>
    <p>Your cart is empty.</p>
    <a href="<?= BASE_URL ?>/">Shop Now</a>
<?php endif; ?>
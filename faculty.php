<?php
require 'config.php';
require 'header.php';
$stmt = $pdo->query('SELECT * FROM faculty ORDER BY name ASC');
$members = $stmt->fetchAll();
?>
<section class="section faculty">
    <h2>Our Faculty</h2>
    <div class="faculty-grid">
        <?php if ($members): foreach ($members as $f): ?>
            <div class="faculty-card">
                <img src="<?= htmlspecialchars($f['image'] ?: 'assets/images/faculty-placeholder.jpg') ?>" alt="<?= htmlspecialchars($f['name']) ?>" />
                <h3><?= htmlspecialchars($f['name']) ?></h3>
                <p><?= htmlspecialchars($f['designation']) ?></p>
                <span><?= htmlspecialchars($f['department']) ?></span>
            </div>
        <?php endforeach; else: ?>
            <p>No faculty data available.</p>
        <?php endif; ?>
    </div>
</section>
<?php require 'footer.php'; ?>
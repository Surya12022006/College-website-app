<?php
require 'config.php';
require 'header.php';

// Fetch latest notices
$stmt = $pdo->query('SELECT * FROM notices ORDER BY created_at DESC LIMIT 5');
$notices = $stmt->fetchAll();
?>
<section class="hero">
    <div class="hero-left">
        <h1>Welcome to Your College</h1>
        <p>Learn. Grow. Lead. A modern campus with amazing faculty and student opportunities.</p>
        <a href="admissions.php" class="btn">Apply Now</a>
    </div>
    <div class="hero-right">
        <img src="assets/images/banner.jpg" alt="College Banner" />
    </div>
</section>
<section class="section notices">
    <h2>Latest Notices</h2>
    <?php if (count($notices) > 0): ?>
        <div class="notice-board">
            <?php foreach ($notices as $notice): ?>
                <div class="notice-item">
                    <h3><?= htmlspecialchars($notice['title']) ?></h3>
                    <p><?= nl2br(htmlspecialchars($notice['content'])) ?></p>
                    <small>Posted on <?= date('d M Y', strtotime($notice['created_at'])) ?></small>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <p>No notices found.</p>
    <?php endif; ?>
</section>
<?php require 'footer.php'; ?>
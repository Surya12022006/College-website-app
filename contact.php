<?php
require 'header.php';
$contactSuccess = '';
$contactErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') $contactErrors[] = 'Name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $contactErrors[] = 'Valid email is required.';
    if ($message === '') $contactErrors[] = 'Message is required.';

    if (empty($contactErrors)) {
        $contactSuccess = 'Thank you for contacting us. We will get back to you shortly.';
    }
}
?>
<section class="section contact">
    <h2>Contact Us</h2>
    <div class="contact-grid">
        <div class="contact-info">
            <h3>Address</h3>
            <p>123 College Road, City Name, State, Zip</p>
            <h3>Phone</h3>
            <p>+1 234 567 890</p>
            <h3>Email</h3>
            <p>info@collegewebsite.edu</p>
        </div>
        <div class="contact-form">
            <?php if ($contactSuccess): ?>
                <div class="alert success"><?= htmlspecialchars($contactSuccess) ?></div>
            <?php endif; ?>
            <?php if ($contactErrors): ?>
                <div class="alert error"><ul><?php foreach ($contactErrors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul></div>
            <?php endif; ?>
            <form id="reachForm" method="post" action="contact.php" novalidate>
                <label>Name<span>*</span><input type="text" name="name" required></label>
                <label>Email<span>*</span><input type="email" name="email" required></label>
                <label>Message<span>*</span><textarea name="message" required></textarea></label>
                <button class="btn" type="submit">Send Message</button>
            </form>
        </div>
    </div>
</section>
<?php require 'footer.php'; ?>
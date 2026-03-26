<?php
require 'config.php';
require 'header.php';

$name = $email = $phone = $course = $message = '';
$errors = [];
$success = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $course = trim($_POST['course'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '') {
        $errors[] = 'Name is required.';
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if ($phone === '' || !preg_match('/^[0-9+\-\s]{7,15}$/', $phone)) {
        $errors[] = 'Valid phone is required.';
    }
    if ($course === '') {
        $errors[] = 'Please select a course.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('INSERT INTO admissions (name, email, phone, course, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())');
        $stmt->execute([$name, $email, $phone, $course, $message]);
        $success = 'Admission enquiry submitted successfully.';
        $name = $email = $phone = $course = $message = '';
    }
}
?>
<section class="section admissions">
    <h2>Admission Enquiry</h2>
    <?php if ($success): ?>
        <div class="alert success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if ($errors): ?>
        <div class="alert error"><ul><?php foreach ($errors as $err): ?><li><?= htmlspecialchars($err) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form id="admissionForm" method="post" action="admissions.php" novalidate>
        <div class="form-grid">
            <label>Name<span>*</span><input type="text" name="name" value="<?= htmlspecialchars($name) ?>" required></label>
            <label>Email<span>*</span><input type="email" name="email" value="<?= htmlspecialchars($email) ?>" required></label>
            <label>Phone<span>*</span><input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" required></label>
            <label>Course<span>*</span>
                <select name="course" required>
                    <option value="">Select course</option>
                    <option value="B.Tech CSE" <?= $course==='B.Tech CSE'?'selected':'' ?>>B.Tech CSE</option>
                    <option value="B.Tech ECE" <?= $course==='B.Tech ECE'?'selected':'' ?>>B.Tech ECE</option>
                    <option value="B.Tech MECH" <?= $course==='B.Tech MECH'?'selected':'' ?>>B.Tech MECH</option>
                    <option value="B.Tech CIVIL" <?= $course==='B.Tech CIVIL'?'selected':'' ?>>B.Tech CIVIL</option>
                </select>
            </label>
            <label>Message<textarea name="message"><?= htmlspecialchars($message) ?></textarea></label>
        </div>
        <button type="submit" class="btn">Submit Enquiry</button>
    </form>
</section>
<?php require 'footer.php'; ?>
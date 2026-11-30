<?php
declare(strict_types=1);

require_once __DIR__ . '/../src/validate.php';

$name = '';
$email = '';
$message = '';
$errors = [];
$submitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = (string)($_POST['name'] ?? '');
    $email = (string)($_POST['email'] ?? '');
    $message = (string)($_POST['message'] ?? '');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name is too short or too long (2-60 characters).';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Email is invalid.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message is too short or too long (10-1000 characters).';
    }

    if (empty($errors)) {
        header('Location: index.php?submitted=1', true, 303);
        exit;
    }
}

function esc(string $v): string
{
    return htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>
  <?php if ($submitted): ?>
    <p>Thank you! Your message has been sent.</p>
  <?php endif; ?>
  <form method="post" action="index.php" novalidate>
    <label>Name <input type="text" name="name" value="<?= esc($name) ?>"></label>
    <?php if (isset($errors['name'])): ?><span class="error"><?= esc($errors['name']) ?></span><?php endif; ?><br>
    <label>Email <input type="email" name="email" value="<?= esc($email) ?>"></label>
    <?php if (isset($errors['email'])): ?><span class="error"><?= esc($errors['email']) ?></span><?php endif; ?><br>
    <label>Message <textarea name="message"><?= esc($message) ?></textarea></label>
    <?php if (isset($errors['message'])): ?><span class="error"><?= esc($errors['message']) ?></span><?php endif; ?><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>

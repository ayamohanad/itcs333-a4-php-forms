<?php
declare(strict_types=1);

if (is_readable(_DIR_ . '/../src/validate.php')) {
    require_once _DIR_ . '/../src/validate.php';
}

if (!function_exists('validate_required')) {
    function validate_required(string $v): bool
    {
        return trim($v) !== '';
    }
}

if (!function_exists('validate_email')) {
    function validate_email(string $v): bool
    {
        return filter_var(trim($v), FILTER_VALIDATE_EMAIL) !== false;
    }
}

if (!function_exists('validate_length')) {
    function validate_length(string $v, int $min, int $max): bool
    {
        $trimmed = trim($v);
        $len = function_exists('mb_strlen') ? mb_strlen($trimmed) : strlen($trimmed);
        return $len >= $min && $len <= $max;
    }
}

$name = '';
$email = '';
$message = '';
$errors = [];
$submitted = isset($_GET['submitted']) && $_GET['submitted'] === '1';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $name = (string)($_POST['name'] ?? '');
    $email = (string)($_POST['email'] ?? '');
    $message = (string)($_POST['message'] ?? '');

    if (!validate_required($name)) {
        $errors['name'] = 'Name is required.';
    } elseif (!validate_length($name, 2, 60)) {
        $errors['name'] = 'Name is too short or too long.';
    }

    if (!validate_required($email)) {
        $errors['email'] = 'Email is required.';
    } elseif (!validate_email($email)) {
        $errors['email'] = 'Email is invalid.';
    }

    if (!validate_required($message)) {
        $errors['message'] = 'Message is required.';
    } elseif (!validate_length($message, 10, 1000)) {
        $errors['message'] = 'Message is too short or too long.';
    }

    if (count($errors) === 0) {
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
    <label>Name <input type="text" name="name" value="<?php echo esc($name); ?>"></label>
    <?php if (isset($errors['name'])): ?><span class="error"><?php echo esc($errors['name']); ?></span><?php endif; ?><br>
    <label>Email <input type="email" name="email" value="<?php echo esc($email); ?>"></label>
    <?php if (isset($errors['email'])): ?><span class="error"><?php echo esc($errors['email']); ?></span><?php endif; ?><br>
    <label>Message <textarea name="message"><?php echo esc($message); ?></textarea></label>
    <?php if (isset($errors['message'])): ?><span class="error"><?php echo esc($errors['message']); ?></span><?php endif; ?><br>
    <button type="submit">Send</button>
  </form>
</body>
</html>

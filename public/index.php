<?php
declare(strict_types=1);

/**
 * ITCS333 A4 starter — contact form.
 * Requirements (see README rubric):
 *   - GET: render the form
 *   - POST: validate name (required, 2-60 chars), email (valid), message (required, 10-1000 chars)
 *   - invalid POST: re-render with inline errors + repopulated fields (200)
 *   - valid POST: redirect (302/303) to a success page (PRG)
 *   - escape all output with htmlspecialchars
 */

error_reporting(E_ALL);

require_once __DIR__ . '/../src/validate.php';

function e(string $s): string
{
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}

$values = ['name' => '', 'email' => '', 'message' => ''];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $field => $_) {
        $raw = $_POST[$field] ?? '';
        $values[$field] = is_string($raw) ? trim($raw) : '';
    }

     if (!validate_required($values['name'])) {
        $errors['name'] = 'Error: name is required.';
    } elseif (!validate_length($values['name'], 2, 60)) {
        $errors['name'] = 'Error: name is invalid, it must be 2-60 characters.';
    }

    if (!validate_required($values['email'])) {
        $errors['email'] = 'Error: email is required.';
    } elseif (!validate_email($values['email'])) {
        $errors['email'] = 'Error: invalid email address.';
    }

    if (!validate_required($values['message'])) {
        $errors['message'] = 'Error: message is required.';
    } elseif (!validate_length($values['message'], 10, 1000)) {
        $errors['message'] = 'Error: message is invalid, it must be 10-1000 characters.';
    }

    if (count($errors) === 0) {
        header('Location: index.php?success=1', true, 303);
        exit;
    }
}

$success = isset($_GET['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Contact Us</title>
</head>
<body>
  <h1>Contact Us</h1>

  <?php if ($success): ?>
    <p style="color: green;">Thank you! Your message has been sent.</p>
  <?php endif; ?>

  <form method="post" action="index.php" novalidate>
    <p>
      <label>Name
        <input type="text" name="name" value="<?= e($values['name']) ?>">
      </label>
      <?php if (isset($errors['name'])): ?>
        <br><span style="color: red;"><?= e($errors['name']) ?></span>
      <?php endif; ?>
    </p>

    <p>
      <label>Email
        <input type="email" name="email" value="<?= e($values['email']) ?>">
      </label>
      <?php if (isset($errors['email'])): ?>
        <br><span style="color: red;"><?= e($errors['email']) ?></span>
      <?php endif; ?>
    </p>

    <p>
      <label>Message
        <textarea name="message"><?= e($values['message']) ?></textarea>
      </label>
      <?php if (isset($errors['message'])): ?>
        <br><span style="color: red;"><?= e($errors['message']) ?></span>
      <?php endif; ?>
    </p>

    <button type="submit">Send</button>
  </form>
</body>
</html>
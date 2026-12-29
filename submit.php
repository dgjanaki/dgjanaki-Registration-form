<?php
require_once __DIR__ . '/db_config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

function getValue($key) {
    return trim((string)($_POST[$key] ?? ''));
}

function escapeOutput($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$fullName = getValue('full_name');
$email = getValue('email');
$mobile = getValue('mobile');
$college = getValue('college');
$department = getValue('department');
$event = getValue('event_name');
$declaration = getValue('declaration');

$errors = [];

if ($fullName === '') $errors[] = 'Full name is required.';
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if (!preg_match('/^[0-9]{10}$/', $mobile)) {
    $errors[] = 'Mobile number must contain exactly 10 digits.';
}
if ($college === '') $errors[] = 'College name is required.';
if ($department === '') $errors[] = 'Select your department.';
if ($event === '') $errors[] = 'Select an event.';
if ($declaration !== 'Yes') {
    $errors[] = 'Please accept the declaration.';
}

if (empty($errors)) {
    try {
        $sql = "INSERT INTO registrations
                (full_name, email, mobile, college, department, event_name)
                VALUES
                (:full_name, :email, :mobile, :college, :department, :event_name)";

        $stmt = $pdo->prepare($sql);

        $stmt->execute([
            ':full_name' => $fullName,
            ':email' => $email,
            ':mobile' => $mobile,
            ':college' => $college,
            ':department' => $department,
            ':event_name' => $event
        ]);

    } catch (PDOException $e) {
        error_log($e->getMessage());
        $errors[] = 'Unable to save registration. Please try again later.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Result</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<main class="page result-page">

<?php if (!empty($errors)): ?>

    <h1>Registration Not Completed</h1>

    <ul class="error-list">
        <?php foreach ($errors as $error): ?>
            <li><?= escapeOutput($error) ?></li>
        <?php endforeach; ?>
    </ul>

<?php else: ?>

    <h1>Registration Submitted Successfully!</h1>

    <p class="success-text">
        Your registration has been saved successfully.
    </p>

    <table class="result-table">
        <tbody>
            <?php
            $details = [
                'Full Name' => $fullName,
                'Email Address' => $email,
                'Mobile Number' => $mobile,
                'College Name' => $college,
                'Department' => $department,
                'Selected Event' => $event
            ];

            foreach ($details as $label => $value):
            ?>
                <tr>
                    <th><?= escapeOutput($label) ?></th>
                    <td><?= escapeOutput($value) ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

<?php endif; ?>

<p class="back-row">
    <a class="back-link" href="index.php">
        Back to Registration Form
    </a>
</p>

</main>
</body>
</html>
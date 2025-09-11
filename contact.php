<?php
// Simple contact form handler for Bubble Bar

// Configuration
$recipientEmail = 'bubble2003@gmail.com'; // change if needed
$storageDir = __DIR__ . '/data';
$storageFile = $storageDir . '/messages.csv';

function redirect($path) {
    header('Location: ' . $path);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('index.html#book');
}

// Collect and sanitize inputs
$name = isset($_POST['name']) ? trim($_POST['name']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
$message = isset($_POST['message']) ? trim($_POST['message']) : '';

$errors = [];
if ($name === '') { $errors[] = 'name'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) { $errors[] = 'email'; }
if ($message === '') { $errors[] = 'message'; }

if (!empty($errors)) {
    redirect('index.html#book?error=1');
}

// Ensure storage directory exists
if (!is_dir($storageDir)) {
    @mkdir($storageDir, 0775, true);
}

// Append to CSV file
$now = new DateTime('now', new DateTimeZone('UTC'));
$row = [
    $now->format(DateTime::ATOM),
    $name,
    $email,
    $phone,
    preg_replace("/\r|\n/", ' ', $message)
];

if ($fp = @fopen($storageFile, 'a')) {
    if (filesize($storageFile) === 0) {
        fputcsv($fp, ['timestamp_utc', 'name', 'email', 'phone', 'message']);
    }
    fputcsv($fp, $row);
    fclose($fp);
}

// Try to send email (if configured on server)
$subject = 'New message from Bubble Bar website';
$body = "You received a new message from Bubble Bar website:\n\n" .
        "Name: $name\n" .
        "Email: $email\n" .
        "Phone: $phone\n\n" .
        "Message:\n$message\n";
$headers = 'From: noreply@' . ($_SERVER['HTTP_HOST'] ?? 'bubblebar.local');
@mail($recipientEmail, $subject, $body, $headers);

redirect('thanks.php');
?>



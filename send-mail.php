<?php
declare(strict_types=1);

const MAIL_RECIPIENT = 'khanbmss@mail.com';
const MAIL_FROM = 'info.bom@dvklogistics.com';

function postedString(string $key): string
{
    $value = $_POST[$key] ?? '';

    if (!is_string($value)) {
        return '';
    }

    return trim(str_replace(["\0", "\r\n", "\r"], ['', "\n", "\n"], $value));
}

function redirectForm(string $page, string $anchor, string $status): void
{
    header("Location: {$page}?status={$status}#{$anchor}", true, 303);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    http_response_code(405);
    exit('Method not allowed.');
}

$formType = postedString('form_type');
$forms = [
    'contact' => ['contactus.html', 'contact-form', 'DVK website contact message'],
    'quote' => ['index.html', 'contact', 'DVK website quote request'],
];

if (!isset($forms[$formType])) {
    http_response_code(400);
    exit('Invalid form submission.');
}

[$returnPage, $returnAnchor, $subject] = $forms[$formType];
$name = postedString('name');
$email = postedString('email');
$phone = postedString('phone');
$service = postedString('service');
$message = postedString('message');
$allowedServices = [
    'Road freight',
    'Air freight',
    'Ocean freight',
    'Warehousing',
    'Other logistics support',
];

$isValid = $name !== ''
    && strlen($name) <= 120
    && filter_var($email, FILTER_VALIDATE_EMAIL) !== false
    && strlen($email) <= 254
    && $phone !== ''
    && strlen($phone) <= 40
    && in_array($service, $allowedServices, true)
    && strlen($message) <= 5000
    && ($formType === 'quote' || $message !== '');

if (!$isValid) {
    redirectForm($returnPage, $returnAnchor, 'invalid');
}

$body = implode("\n", [
    'Form: ' . ($formType === 'quote' ? 'Quote request' : 'Contact message'),
    'Name: ' . $name,
    'Email: ' . $email,
    'Phone: ' . $phone,
    'Service: ' . $service,
    'Message: ' . ($message !== '' ? $message : 'Quote requested; no additional message provided.'),
]);

$headers = implode("\r\n", [
    'From: DVK International Logistics <' . MAIL_FROM . '>',
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
]);

if (!mail(MAIL_RECIPIENT, $subject, $body, $headers)) {
    redirectForm($returnPage, $returnAnchor, 'failed');
}

redirectForm($returnPage, $returnAnchor, 'sent');

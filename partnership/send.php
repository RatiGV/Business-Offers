<?php
// Partnership request form handler (AJAX).
const MAIL_TO = 'business@smartacademy.ge';
const MAIL_FROM = 'no-reply@smartacademy.ge';
header('Content-Type: application/json; charset=utf-8');
function out($ok, $error = '')
{
    echo json_encode($ok ? ['ok' => true] : ['ok' => false, 'error' => $error], JSON_UNESCAPED_UNICODE);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    out(false, 'Method not allowed');
}
if (!empty($_POST['website'])) {
    out(true);
}
function field($key, $max, $multiline = false)
{
    $v = trim((string)($_POST[$key] ?? ''));
    $v = $multiline ? preg_replace('/\r\n?/', "\n", $v) : preg_replace('/[\r\n\t]+/', ' ', $v);
    return mb_substr($v, 0, $max);
}
$company = field('company', 160);
$name = field('name', 120);
$position = field('position', 120);
$phone = field('phone', 40);
$email = field('email', 160);
$interest = field('interest', 120);
$message = field('message', 2000, true);
if ($company === '' || $name === '' || $phone === '' || $interest === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    out(false, 'გთხოვთ, სწორად შეავსოთ სავალდებულო ველები.');
}
$ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '';
$ip = trim(explode(',', $ip)[0]);
$device = json_decode((string)($_POST['device'] ?? ''), true);
if (!is_array($device)) {
    $device = [];
}
$device['serverUserAgent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
$e = fn($s) => htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
$rows = [
    'კომპანია' => $company,
    'სახელი და გვარი' => $name,
    'პოზიცია' => $position,
    'ტელეფონი' => $phone,
    'ელ. ფოსტა' => $email,
    'მიმართულება' => $interest,
    'კომენტარი' => $message,
    'IP' => $ip,
    'გვერდი' => $_SERVER['HTTP_REFERER'] ?? '',
    'დრო' => date('Y-m-d H:i:s'),
];
foreach ($device as $k => $v) {
    $rows['Device: ' . $k] = is_scalar($v) ? $v : json_encode($v);
}
$html = '<table cellpadding="6" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px">';
foreach ($rows as $k => $v) {
    $html .= '<tr><td style="border:1px solid #ddd;font-weight:bold;vertical-align:top">' . $e($k) . '</td><td style="border:1px solid #ddd">' . nl2br($e(mb_substr((string)$v, 0, 2000))) . '</td></tr>';
}
$html .= '</table>';
$subject = 'Partnership Request - ' . $name . ' - ' . $company . ' - ' . $interest;
$headers = [
    'MIME-Version: 1.0',
    'Content-Type: text/html; charset=UTF-8',
    'From: Smart Academy Partnership <' . MAIL_FROM . '>',
    'Reply-To: ' . $email,
];
$sent = mail(MAIL_TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', $html, implode("\r\n", $headers));
if (!$sent) {
    http_response_code(500);
    out(false, 'გაგზავნა ვერ მოხერხდა, სცადეთ ხელახლა.');
}
out(true);

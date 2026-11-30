<?php
/**
 * B2B Marketplace Redesign — Backend Lead Handler
 * Processes B2B "Post Requirement" submissions with spam protection,
 * local JSON storage, and optional email / database dispatch.
 */

// 1. Set headers for JSON response and CORS
header('Content-Type: application/json; charset=UTF-8');
header('X-Content-Type-Options: nosniff');

// Configure your notification recipient email here:
$admin_notification_email = 'sales@international.nexteck.uk'; // Replace with [your@email.com]

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'success' => false,
        'message' => 'Method Not Allowed. Only POST requests are accepted.'
    ]);
    exit;
}

// 2. Read incoming JSON payload
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!is_array($data)) {
    // Fallback to standard form POST
    $data = $_POST;
}

// 3. Spam Protection: Honeypot field check
if (!empty($data['website_url'])) {
    http_response_code(422);
    echo json_encode([
        'success' => false,
        'message' => 'Spam detected. Submission blocked.'
    ]);
    exit;
}

// 4. Basic IP Rate Limiting (Max 5 requests per 10 minutes)
$client_ip = $_SERVER['REMOTE_ADDR'] ?? 'UNKNOWN';
$rate_dir = __DIR__ . '/storage/ratelimit';
if (!is_dir($rate_dir)) {
    @mkdir($rate_dir, 0755, true);
}
$rate_file = $rate_dir . '/' . md5($client_ip) . '.json';
$current_time = time();

if (file_exists($rate_file)) {
    $rate_data = json_decode(@file_get_contents($rate_file), true);
    if (is_array($rate_data) && ($current_time - $rate_data['start_time']) < 600) {
        if ($rate_data['count'] >= 5) {
            http_response_code(429);
            echo json_encode([
                'success' => false,
                'message' => 'Too many requests. Please wait a few minutes before submitting again.'
            ]);
            exit;
        }
        $rate_data['count']++;
    } else {
        $rate_data = ['start_time' => $current_time, 'count' => 1];
    }
} else {
    $rate_data = ['start_time' => $current_time, 'count' => 1];
}
@file_put_contents($rate_file, json_encode($rate_data));

// 5. Input Extraction & Sanitization
$product_name = trim(filter_var($data['product_name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
$quantity     = trim(filter_var($data['quantity'] ?? '', FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION));
$unit         = trim(filter_var($data['unit'] ?? 'Piece', FILTER_SANITIZE_SPECIAL_CHARS));
$req_type     = trim(filter_var($data['req_type'] ?? 'One-time', FILTER_SANITIZE_SPECIAL_CHARS));
$buyer_name   = trim(filter_var($data['name'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
$mobile       = trim(filter_var($data['mobile'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
$email        = trim(filter_var($data['email'] ?? '', FILTER_SANITIZE_EMAIL));
$city         = trim(filter_var($data['city'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));
$details      = trim(filter_var($data['details'] ?? '', FILTER_SANITIZE_SPECIAL_CHARS));

// 6. Server-Side Validation
$errors = [];

if (empty($product_name)) {
    $errors[] = 'Product name is required.';
}
if (empty($quantity) || !is_numeric($quantity) || floatval($quantity) <= 0) {
    $errors[] = 'Valid quantity is required.';
}
if (empty($buyer_name)) {
    $errors[] = 'Buyer name is required.';
}
if (empty($mobile) || strlen(preg_replace('/\D/', '', $mobile)) < 7) {
    $errors[] = 'Valid phone/mobile number is required.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Valid email address is required.';
}
if (empty($city)) {
    $errors[] = 'City/Country is required.';
}

if (!empty($errors)) {
    http_response_code(400);
    echo json_encode([
        'success' => false,
        'message' => implode(' ', $errors),
        'errors'  => $errors
    ]);
    exit;
}

// 7. Generate Unique Lead / Reference ID
$lead_id = 'REQ-' . date('Ymd') . '-' . strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));

$lead_record = [
    'lead_id'      => $lead_id,
    'product_name' => $product_name,
    'quantity'     => $quantity,
    'unit'         => $unit,
    'req_type'     => $req_type,
    'buyer_name'   => $buyer_name,
    'mobile'       => $mobile,
    'email'        => $email,
    'city'         => $city,
    'details'      => $details,
    'ip_address'   => $client_ip,
    'created_at'   => date('Y-m-d H:i:s'),
    'user_agent'   => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
];

// 8. Store lead in leads.json file (Safe with LOCK_EX)
$storage_dir = __DIR__ . '/storage';
if (!is_dir($storage_dir)) {
    @mkdir($storage_dir, 0755, true);
}
$leads_file = $storage_dir . '/leads.json';

$existing_leads = [];
if (file_exists($leads_file)) {
    $json_content = @file_get_contents($leads_file);
    $existing_leads = json_decode($json_content, true);
    if (!is_array($existing_leads)) {
        $existing_leads = [];
    }
}

array_unshift($existing_leads, $lead_record);
@file_put_contents($leads_file, json_encode($existing_leads, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES), LOCK_EX);

// 9. Optional: Send HTML Email Notification to Admin / Sales Team
$email_subject = "New B2B Lead [{$lead_id}]: {$product_name} ({$quantity} {$unit})";
$email_body = "
<html>
<head>
  <title>New B2B Procurement Requirement</title>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f4f6f8; padding: 20px; }
    .card { background: #ffffff; border-radius: 8px; padding: 24px; max-width: 600px; margin: auto; border: 1px solid #e0e0e0; }
    .header { border-bottom: 2px solid #0B5ED7; padding-bottom: 12px; margin-bottom: 16px; }
    .field { margin-bottom: 12px; }
    .label { font-weight: bold; color: #555555; font-size: 13px; }
    .value { color: #111111; font-size: 15px; margin-top: 2px; }
    .highlight { background: #e8f1fd; padding: 8px 12px; border-radius: 4px; border-left: 4px solid #0B5ED7; }
  </style>
</head>
<body>
  <div class='card'>
    <div class='header'>
      <h2 style='color:#0B5ED7; margin:0;'>New B2B Requirement Received</h2>
      <p style='color:#777; margin:4px 0 0;'>Reference ID: <strong>{$lead_id}</strong></p>
    </div>
    <div class='field highlight'>
      <div class='label'>Product Needed:</div>
      <div class='value'><strong>{$product_name}</strong> &mdash; {$quantity} {$unit} ({$req_type})</div>
    </div>
    <div class='field'>
      <div class='label'>Buyer Name:</div>
      <div class='value'>{$buyer_name}</div>
    </div>
    <div class='field'>
      <div class='label'>Phone / Mobile:</div>
      <div class='value'>{$mobile}</div>
    </div>
    <div class='field'>
      <div class='label'>Email Address:</div>
      <div class='value'><a href='mailto:{$email}'>{$email}</a></div>
    </div>
    <div class='field'>
      <div class='label'>City / Country:</div>
      <div class='value'>{$city}</div>
    </div>
    <div class='field'>
      <div class='label'>Additional Details:</div>
      <div class='value'>" . (!empty($details) ? nl2br($details) : '<em>None specified</em>') . "</div>
    </div>
    <div style='margin-top:20px; font-size:12px; color:#888; border-top:1px solid #eee; padding-top:12px;'>
      Submitted on: {$lead_record['created_at']} | IP: {$client_ip}
    </div>
  </div>
</body>
</html>
";

$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=UTF-8\r\n";
$headers .= "From: B2B Sourcing Portal <noreply@" . ($_SERVER['HTTP_HOST'] ?? 'marketplace.local') . ">\r\n";
$headers .= "Reply-To: {$email}\r\n";

// Suppress warning if local server has no sendmail configured
@mail($admin_notification_email, $email_subject, $email_body, $headers);

// 10. Optional Database Insertion Template (MySQL / PDO)
/*
try {
    $pdo = new PDO('mysql:host=localhost;dbname=YOUR_DB;charset=utf8mb4', 'DB_USER', 'DB_PASS', [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);
    $stmt = $pdo->prepare('INSERT INTO leads (lead_id, product_name, quantity, unit, req_type, buyer_name, mobile, email, city, details, ip_address, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())');
    $stmt->execute([$lead_id, $product_name, $quantity, $unit, $req_type, $buyer_name, $mobile, $email, $city, $details, $client_ip]);
} catch (\PDOException $e) {
    // Log database error silently
}
*/

// 11. Return Success Response
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Thank you! Your requirement has been posted successfully. Suppliers will contact you shortly.',
    'lead_id' => $lead_id
]);
exit;

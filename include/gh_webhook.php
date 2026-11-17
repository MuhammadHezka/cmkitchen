<?php
// Debugging: Create a log file to capture responses
file_put_contents('webhook_debug.log', "Webhook triggered\n", FILE_APPEND);

// Secret token for security (set this in the GitHub webhook)
$secret = 'pull_req_cmkitchen';

// Get the payload from GitHub
$payload = file_get_contents('php://input');
file_put_contents('webhook_debug.log', "Payload: " . $payload . "\n", FILE_APPEND);

// Get the GitHub signature
$signature = $_SERVER['HTTP_X_HUB_SIGNATURE_256'] ?? '';
file_put_contents('webhook_debug.log', "Signature: " . $signature . "\n", FILE_APPEND);

// Check if payload or signature is empty
if (!$payload || !$signature) {
    file_put_contents('webhook_debug.log', "Missing payload or signature\n", FILE_APPEND);
    http_response_code(403);
    echo "<script>alert('Unauthorized: Missing payload or signature')</script>";
    exit;
}

// Validate the payload signature
$calculated_signature = 'sha256=' . hash_hmac('sha256', $payload, $secret);
file_put_contents('webhook_debug.log', "Calculated Signature: " . $calculated_signature . "\n", FILE_APPEND);

if (!hash_equals($calculated_signature, $signature)) {
    file_put_contents('webhook_debug.log', "Signature mismatch\n", FILE_APPEND);
    http_response_code(403);
    echo "<script>alert('Unauthorized: Signature mismatch')</script>";
    exit;
}

// If validation passes, execute the pull script
$output = shell_exec('sh /home/citramandiri/cmkitchen.id/auto_pull.sh 2>&1');
file_put_contents('webhook_debug.log', "Git pull output: " . $output . "\n", FILE_APPEND);

http_response_code(200);
echo "<script>alert('Pull successful!')</script>";

// Test webhook
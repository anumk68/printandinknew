<?php

function getUserIP() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        return $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        // Can contain multiple IPs (comma separated), take the first
        $ipList = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR']);
        return trim($ipList[0]);
    } else {
        return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
    }
}

$user_ip = getUserIP();

// For local testing
if ($user_ip == '::1') {
    $user_ip = '124.253.249.76'; // Example: IP of Punjab (India)
} else if ($user_ip == '188.213.202.17') { 
    // Block this specific IP
    $block = true;    
}

// Get location from IP
$apiUrl = "http://ip-api.com/json/{$user_ip}";
$response = @file_get_contents($apiUrl);
$location = $response ? json_decode($response, true) : null;

// Countries allowed (ISO codes)
$allowed_countries = ['US', 'CA', 'AU', 'GB',];

// ----------------------------
// Reference country codes
// United States      US
// Canada             CA
// India              IN
// Pakistan           PK
// United Kingdom     GB
// Australia          AU
// Germany            DE
// France             FR
// Italy              IT
// Spain              ES
// China              CN
// Japan              JP
// United Arab Emirates AE
// Saudi Arabia       SA
// South Africa       ZA
// Brazil             BR
// Russia             RU
// ----------------------------

// Default: block everyone
$block = true;

if ($location && $location['status'] === 'success') {
    $countryCode = $location['countryCode'];
    if (in_array($countryCode, $allowed_countries)) {
        $block = false; // Allow only if in allowed list
    }
} else {
    // Fallback: if API fails, decide what to do
    $block = true; // Block when unsure
}

if ($block) {
    // Send 403 status
    header("HTTP/1.1 403 Forbidden");
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Site Under Maintenance</title>
  <link rel="icon" type="image/x-icon" href="include.png">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background: #f8f9fa;
      display: flex;
      align-items: center;
      justify-content: center;
      height: 100vh;
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    .notice-box {
      background: #ffffff;
      padding: 50px 40px;
      border-radius: 15px;
      box-shadow: 0 6px 18px rgba(0,0,0,0.1);
      text-align: center;
      max-width: 500px;
    }
    .notice-box img {
      width: 120px;
      margin-bottom: 20px;
    }
    .notice-box h2 {
      font-size: 1.8rem;
      color: #333;
      margin-bottom: 15px;
    }
    .notice-box p {
      font-size: 1.1rem;
      color: #555;
      margin-bottom: 20px;
    }
 
  </style>
</head>
<body>
  <div class="notice-box">
    <img src="include.png" alt="Maintenance Icon">
    <h2>We’ll Be Back Soon!</h2>
    <p>Our site is currently undergoing scheduled maintenance.<br>
    Thank you for your patience and understanding.</p>
   
  </div>
</body>
</html>
    <?php
    exit();
}

// If not blocked, load site content
?>

<?php
// jwt.php

function base64url_encode($data) {
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64url_decode($data) {
    $pad = strlen($data) % 4;
    if ($pad) {
        $data .= str_repeat('=', 4 - $pad);
    }
    return base64_decode(strtr($data, '-_', '+/'));
}

function generate_jwt($payload, $secret = JWT_SECRET) {
    $header = json_encode(['alg' => 'HS256', 'typ' => 'JWT']);
    $header_b64 = base64url_encode($header);
    
    $payload_b64 = base64url_encode(json_encode($payload));
    
    $signature = hash_hmac('sha256', $header_b64 . "." . $payload_b64, $secret, true);
    $signature_b64 = base64url_encode($signature);
    
    return $header_b64 . "." . $payload_b64 . "." . $signature_b64;
}

function decode_jwt($token, $secret = JWT_SECRET) {
    $parts = explode('.', $token);
    if (count($parts) != 3) {
        throw new Exception("Invalid token format");
    }
    
    list($header_b64, $payload_b64, $signature_b64) = $parts;
    
    $expected_sig = hash_hmac('sha256', $header_b64 . "." . $payload_b64, $secret, true);
    $expected_sig_b64 = base64url_encode($expected_sig);
    
    if (!hash_equals($expected_sig_b64, $signature_b64)) {
        throw new Exception("Invalid signature");
    }
    
    $payload = json_decode(base64url_decode($payload_b64), true);
    if (isset($payload['exp']) && time() > $payload['exp']) {
        throw new Exception("Token has expired");
    }
    
    return $payload;
}
?>

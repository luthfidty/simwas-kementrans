<?php
function base64url_decode($data)
{
    return base64_decode(strtr($data, '-_', '+/'));
}

function verify_jwt($jwt, $secret)
{
    $parts = explode('.', $jwt);
    if (count($parts) != 3) return false;

    list($header_b64, $payload_b64, $signature_b64) = $parts;

    $valid_signature = hash_hmac('sha256', "$header_b64.$payload_b64", $secret, true);
    $valid_signature_b64 = rtrim(strtr(base64_encode($valid_signature), '+/', '-_'), '=');

    if (!hash_equals($valid_signature_b64, $signature_b64)) {
        return false;
    }

    $payload = json_decode(base64url_decode($payload_b64));

    if (!$payload) return false;

    if (isset($payload->exp) && time() > $payload->exp) {
        return false; // Expired
    }

    return $payload;
}
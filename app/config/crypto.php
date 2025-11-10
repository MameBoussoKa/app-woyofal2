<?php

// Generate a client ID
// A client ID should be unique and can be a simple UUID or a more complex identifier.
function generateClientId(): string
{
    // Using UUID v4 for good randomness and uniqueness
    return sprintf(
        '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0x0fff) | 0x4000,
        mt_rand(0, 0x3fff) | 0x8000,
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff),
        mt_rand(0, 0xffff)
    );
}

// Generate a client secret
// A client secret should be a cryptographically secure random string.
function generateClientSecret(int $length = 64): string
{
    // Use random_bytes for cryptographically secure random number generation
    try {
        $bytes = random_bytes($length / 2); // Half the length for hex encoding
        return bin2hex($bytes);
    } catch (Exception $e) {
        // Handle error if secure random source is not available
        error_log("Error generating client secret: " . $e->getMessage());
        // Fallback to a less secure method if absolutely necessary, but not recommended for production
        return sha1(uniqid(mt_rand(), true));
    }
}

$clientId = generateClientId();
$clientSecret = generateClientSecret();

echo "Client ID: " . $clientId . "\n";
echo "Client Secret: " . $clientSecret . "\n";

?>
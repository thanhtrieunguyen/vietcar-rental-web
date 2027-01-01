<?php

$key = base64_decode(getenv('DEMO_DB_KEY') ?: '', true);
$payload = file_get_contents(__DIR__.'/database/demo.sqlite.enc');
if ($key === false || strlen($key) !== 32 || $payload === false || strlen($payload) < 29) {
    fwrite(STDERR, "Demo database key or snapshot is missing.\n");
    exit(1);
}

$plain = openssl_decrypt(substr($payload, 28), 'aes-256-gcm', $key, OPENSSL_RAW_DATA, substr($payload, 0, 12), substr($payload, 12, 16));
if ($plain === false) {
    fwrite(STDERR, "Cannot decrypt demo database.\n");
    exit(1);
}
file_put_contents(__DIR__.'/database/demo.sqlite', $plain);

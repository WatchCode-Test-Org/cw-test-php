<?php
function strong($data, $key, $iv, &$tag) {
    return openssl_encrypt($data, "aes-256-gcm", $key, 0, $iv, $tag); // @cbom AES-256-GCM
}

function weak($data, $key, $iv) {
    openssl_encrypt($data, "des-ede3-cbc", $key, 0, $iv); // @cbom 3DES-CBC
    openssl_encrypt($data, "aes-128-ecb", $key); // @cbom AES-128-ECB
    md5($data); // @cbom MD5
    sha1($data); // @cbom SHA-1
    openssl_pkey_new(["private_key_bits" => 1024, "private_key_type" => OPENSSL_KEYTYPE_RSA]); // @cbom RSA-1024
}

function other($data, $secret) {
    hash_hmac("sha256", $data, $secret); // @cbom HMAC-SHA-256
    hash_pbkdf2("sha256", $secret, "salt", 1000); // @cbom PBKDF2-SHA-256
    password_hash($secret, PASSWORD_BCRYPT); // @cbom bcrypt
}

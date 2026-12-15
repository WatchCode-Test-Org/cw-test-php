<?php
// Deliberately vulnerable. Each flaw is marked with "@sast CWE"; "@safe" marks code that must not be reported.
$db = new mysqli("localhost", "app", getenv("DB_PASSWORD"), "app");

$db->query("SELECT * FROM users WHERE id = '" . $_GET["id"] . "'"); // @sast CWE-89 SQL injection
system("ping -c 1 " . $_GET["host"]); // @sast CWE-78 OS command injection
echo "<h1>Hello " . $_GET["name"] . "</h1>"; // @sast CWE-79 Reflected XSS
include "pages/" . $_GET["page"]; // @sast CWE-98 File inclusion
$prefs = unserialize($_COOKIE["prefs"]); // @sast CWE-502 Unsafe deserialization
move_uploaded_file($_FILES["f"]["tmp_name"], "uploads/" . $_FILES["f"]["name"]); // @sast CWE-434 Unrestricted file upload
$resetToken = md5(rand()); // @sast CWE-330 Predictable random token

$st = $db->prepare("SELECT * FROM users WHERE id = ?"); // @safe CWE-89 Parameterized query
$st->bind_param("s", $_GET["id"]);
$st->execute();

header("Location: " . $_GET["next"]); // @sast CWE-601 Open redirect

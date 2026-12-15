<?php
$params = [];
if (isset($_GET['room_type']) && is_string($_GET['room_type'])) $params['room_type'] = $_GET['room_type'];
if (isset($_GET['status']) && in_array($_GET['status'], ['Available','Unavailable'], true)) $params['status'] = $_GET['status'];
if (isset($_GET['address']) && is_string($_GET['address'])) $params['q'] = $_GET['address'];
if (isset($_GET['price']) && in_array($_GET['price'], ['low','medium','high'], true)) $params['price'] = $_GET['price'];
header('Location: index.php' . ($params ? '?' . http_build_query($params) : ''));
exit;
?>
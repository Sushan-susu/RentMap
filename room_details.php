<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid room ID.'); }
header('Location: room_detail1.php?id=' . $id, true, 301);
exit;
?>
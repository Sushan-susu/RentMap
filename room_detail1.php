<?php
require_once __DIR__ . '/db.php';
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id || $id < 1) { http_response_code(400); exit('Invalid room ID.'); }
$stmt = $conn->prepare('SELECT * FROM room_detail WHERE id = ?');
$stmt->bind_param('i', $id);
$stmt->execute();
$room = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
if (!$room) { http_response_code(404); exit('Room not found.'); }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?= e($room['room_type']) ?> | RentMap</title>
<style>*{box-sizing:border-box}body{margin:0;padding:20px;background:#f4f7fb;color:#243247;font:16px Arial}.wrap{max-width:1000px;margin:auto;background:white;padding:24px;border-radius:12px;box-shadow:0 6px 24px #0001}.top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}.btn{display:inline-block;padding:10px 15px;border-radius:7px;background:#147d64;color:white;text-decoration:none}.photos{display:grid;grid-template-columns:2fr 1fr;gap:10px;margin:20px 0}.photos img{width:100%;height:260px;object-fit:cover;border-radius:8px;background:#e2e8f0}.side{display:grid;gap:10px}.side img{height:125px}.details{display:grid;grid-template-columns:1fr 1fr;gap:14px}.panel{background:#f8fafc;padding:16px;border-radius:8px;overflow-wrap:anywhere}.status{font-weight:bold}.desc{white-space:pre-wrap;overflow-wrap:anywhere}@media(max-width:700px){.photos,.details{grid-template-columns:1fr}.photos img,.side img{height:220px}}</style></head><body>
<main class="wrap"><div class="top"><h1><?= e($room['room_type']) ?></h1><a class="btn" href="index.php">← Back to listings</a></div>
<div class="photos"><img src="<?= e($room['image1'] ?: 'placeholder.jpg') ?>" alt="Main room photo"><div class="side"><img src="<?= e($room['image2'] ?: 'placeholder.jpg') ?>" alt="Room photo 2"><img src="<?= e($room['image3'] ?: 'placeholder.jpg') ?>" alt="Room photo 3"></div></div>
<p class="status" style="color:<?= $room['status']==='Available'?'#13856f':'#b45309' ?>">Status: <?= e($room['status']) ?></p>
<div class="details"><section class="panel"><h2>Owner and location</h2><p><strong>Owner:</strong> <?= e($room['owner_name']) ?></p><p><strong>Address:</strong> <?= e($room['address']) ?></p><p><strong>Phone:</strong> <?= e($room['contact_numbers']) ?></p><p><strong>WhatsApp:</strong> <?= e($room['whatsapp_numbers']) ?></p></section>
<section class="panel"><h2>Rent and facilities</h2><p><strong>Rent:</strong> Rs. <?= e($room['rent']) ?>/month</p><p><strong>Wi-Fi:</strong> <?= e($room['wifi_charge']) ?></p><p><strong>Electricity:</strong> <?= e($room['electricity_charge']) ?></p><p><strong>Facilities:</strong> <?= e($room['facilities']) ?></p><p><strong>Other facilities:</strong> <?= e($room['extra_facilities']) ?></p></section>
<section class="panel"><h2>Availability</h2><p><?= e($room['available_for']) ?></p><p><strong>Restrictions:</strong> <?= e($room['restrictions']) ?></p><p><strong>Other restrictions:</strong> <?= e($room['other_restrictions']) ?></p><p><strong>Other charges:</strong> <?= e($room['other_charges']) ?></p></section>
<section class="panel"><h2>Description</h2><p class="desc"><?= e($room['additional_description']) ?></p></section></div></main></body></html>
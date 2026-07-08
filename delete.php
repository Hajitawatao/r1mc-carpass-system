<?php
require_once 'config.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $conn->prepare("SELECT * FROM car_passes WHERE id = ?");
$stmt->bind_param('i', $id);
$stmt->execute();
$row = $stmt->get_result()->fetch_assoc();

if (!$row) {
    header('Location: index.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm'])) {
    $del = $conn->prepare("DELETE FROM car_passes WHERE id = ?");
    $del->bind_param('i', $id);
    $del->execute();
    header('Location: index.php?msg=deleted');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Delete Car Pass Record - R1MC MIS</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="title-bar">
    <div class="logo"><img src="assets/images/r1mc-logo.png" alt="R1MC Logo"></div>
    <div class="title-text">
        <h1>REGION 1 MEDICAL CENTER</h1>
        <span>Management Information Services &middot; Car Pass Record System</span>
    </div>
</div>

<div class="toolbar">
    <div class="toolbar-title">🗑️ Delete Record</div>
    <div class="toolbar-actions">
        <a href="index.php" class="btn btn-outline">← Back to List</a>
    </div>
</div>

<div class="confirm-card">
    <h2 style="margin-top:0;">Delete this record?</h2>
    <p>You are about to permanently delete:</p>
    <p style="font-size:15px;">
        <strong><?= htmlspecialchars($row['control_no']) ?></strong> —
        <?= htmlspecialchars($row['employee_name']) ?>
        (<?= htmlspecialchars($row['plate_no'] ?? 'no plate') ?>)
    </p>
    <p style="color:#c5221f; font-size:12.5px;">This action cannot be undone.</p>
    <form method="post" style="margin-top:18px; display:flex; gap:10px; justify-content:center;">
        <a href="index.php" class="btn btn-cancel">Cancel</a>
        <button type="submit" name="confirm" value="1" class="btn btn-delete">Yes, Delete</button>
    </form>
</div>

</body>
</html>

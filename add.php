<?php
require_once 'config.php';

$errors = [];
$values = [
    'control_no' => '', 'or_no' => '', 'employee_id' => '', 'employee_name' => '',
    'office_department' => '', 'plate_no' => '', 'model' => '', 'color' => '', 'installation_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $v) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if ($values['control_no'] === '') $errors[] = 'Control No. is required.';
    if ($values['employee_name'] === '') $errors[] = 'Employee Name is required.';

    if (!$errors) {
        // uniqueness check
        $chk = $conn->prepare("SELECT id FROM car_passes WHERE control_no = ?");
        $chk->bind_param('s', $values['control_no']);
        $chk->execute();
        if ($chk->get_result()->num_rows > 0) {
            $errors[] = 'That Control No. already exists.';
        }
    }

    if (!$errors) {
        $stmt = $conn->prepare("INSERT INTO car_passes
            (control_no, or_no, employee_id, employee_name, office_department, plate_no, model, color, installation_date)
            VALUES (?,?,?,?,?,?,?,?,?)");
        $installDate = $values['installation_date'] !== '' ? $values['installation_date'] : null;
        $stmt->bind_param('sssssssss',
            $values['control_no'], $values['or_no'], $values['employee_id'], $values['employee_name'],
            $values['office_department'], $values['plate_no'], $values['model'], $values['color'], $installDate
        );
        if ($stmt->execute()) {
            header('Location: index.php?msg=added');
            exit;
        } else {
            $errors[] = 'Database error: ' . $conn->error;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add Car Pass Record - R1MC MIS</title>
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
    <div class="toolbar-title">➕ New Car Pass Record</div>
    <div class="toolbar-actions">
        <a href="index.php" class="btn btn-outline">← Back to List</a>
    </div>
</div>

<?php if ($errors): ?>
    <div class="alert alert-error">
        <?php foreach ($errors as $e) echo htmlspecialchars($e) . '<br>'; ?>
    </div>
<?php endif; ?>

<div class="form-card">
    <h2>Record Details</h2>
    <form method="post">
        <div class="form-grid">
            <div class="field">
                <label>Control No. *</label>
                <input type="text" name="control_no" value="<?= htmlspecialchars($values['control_no']) ?>" placeholder="2025-035" required>
            </div>
            <div class="field">
                <label>OR No.</label>
                <input type="text" name="or_no" value="<?= htmlspecialchars($values['or_no']) ?>">
            </div>
            <div class="field">
                <label>Employee ID</label>
                <input type="text" name="employee_id" value="<?= htmlspecialchars($values['employee_id']) ?>">
            </div>
            <div class="field">
                <label>Employee Name *</label>
                <input type="text" name="employee_name" value="<?= htmlspecialchars($values['employee_name']) ?>" required>
            </div>
            <div class="field full">
                <label>Office / Department</label>
                <input type="text" name="office_department" value="<?= htmlspecialchars($values['office_department']) ?>">
            </div>
            <div class="field">
                <label>Plate No.</label>
                <input type="text" name="plate_no" value="<?= htmlspecialchars($values['plate_no']) ?>">
            </div>
            <div class="field">
                <label>Model</label>
                <input type="text" name="model" value="<?= htmlspecialchars($values['model']) ?>">
            </div>
            <div class="field">
                <label>Color</label>
                <input type="text" name="color" value="<?= htmlspecialchars($values['color']) ?>">
            </div>
            <div class="field">
                <label>Installation Date</label>
                <input type="date" name="installation_date" value="<?= htmlspecialchars($values['installation_date']) ?>">
            </div>
        </div>
        <div class="form-actions">
            <a href="index.php" class="btn btn-cancel">Cancel</a>
            <button type="submit" class="btn btn-save">Save Record</button>
        </div>
    </form>
</div>

</body>
</html>

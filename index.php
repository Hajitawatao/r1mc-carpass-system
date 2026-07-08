<?php
require_once 'config.php';

// ---------- Search / filter inputs ----------
$search = trim($_GET['q'] ?? '');
$dept   = trim($_GET['dept'] ?? '');
$sort   = $_GET['sort'] ?? 'control_no';
$dir    = (isset($_GET['dir']) && strtolower($_GET['dir']) === 'desc') ? 'DESC' : 'ASC';

$allowedSort = ['control_no','or_no','employee_id','employee_name','office_department','plate_no','model','color','installation_date'];
if (!in_array($sort, $allowedSort, true)) $sort = 'control_no';

// ---------- Build query ----------
$where = [];
$params = [];
$types = '';

if ($search !== '') {
    $where[] = "(control_no LIKE ? OR employee_name LIKE ? OR plate_no LIKE ? OR employee_id LIKE ? OR or_no LIKE ?)";
    $like = "%$search%";
    for ($i = 0; $i < 5; $i++) { $params[] = $like; $types .= 's'; }
}
if ($dept !== '') {
    $where[] = "office_department = ?";
    $params[] = $dept;
    $types .= 's';
}

$sql = "SELECT * FROM car_passes";
if ($where) $sql .= " WHERE " . implode(' AND ', $where);
$sql .= " ORDER BY $sort $dir";

$stmt = $conn->prepare($sql);
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();
$total = $result->num_rows;

// ---------- Department list for filter dropdown ----------
$deptResult = $conn->query("SELECT DISTINCT office_department FROM car_passes WHERE office_department IS NOT NULL AND office_department <> '' ORDER BY office_department");

function sortLink($col, $label, $sort, $dir) {
    $newDir = ($sort === $col && $dir === 'ASC') ? 'desc' : 'asc';
    $arrow = '';
    if ($sort === $col) $arrow = $dir === 'ASC' ? ' ▲' : ' ▼';
    $q = $_GET;
    $q['sort'] = $col;
    $q['dir'] = $newDir;
    return '<a href="?' . http_build_query($q) . '">' . htmlspecialchars($label) . $arrow . '</a>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>R1MC MIS - Car Pass Records</title>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>

<div class="title-bar">
    <div class="logo"><img src="assets/images/r1logo.png" alt="R1MC Logo"></div>
    <div class="title-text">
        <h1>REGION 1 MEDICAL CENTER</h1>
        <span>Management Information Services &middot; Car Pass Record System</span>
    </div>
</div>

<div class="toolbar">
    <div class="toolbar-title">🚗 Car Pass Records</div>
    <div class="toolbar-actions">
        <a href="add.php" class="btn btn-primary">+ New Record</a>
        <a href="index.php" class="btn btn-outline">Reset Filters</a>
    </div>
</div>

<?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success">
        <?php
        $messages = [
            'added' => 'Record added successfully.',
            'updated' => 'Record updated successfully.',
            'deleted' => 'Record deleted successfully.',
        ];
        echo htmlspecialchars($messages[$_GET['msg']] ?? 'Done.');
        ?>
    </div>
<?php endif; ?>

<form class="filter-bar" method="get">
    <input type="text" name="q" placeholder="Search control no, name, plate no..." value="<?= htmlspecialchars($search) ?>">
    <select name="dept" onchange="this.form.submit()">
        <option value="">All Offices / Departments</option>
        <?php while ($d = $deptResult->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($d['office_department']) ?>" <?= $dept === $d['office_department'] ? 'selected' : '' ?>>
                <?= htmlspecialchars($d['office_department']) ?>
            </option>
        <?php endwhile; ?>
    </select>
    <button type="submit" class="btn btn-primary" style="padding:8px 18px; background:#fff; color:var(--accent-blue-dark);">Search</button>
    <span class="stat">Records matching filter</span>
</form>

<div class="section-bar">
    <span>Car Pass Records</span>
    <span class="count">Total Records: <b style="color:#fff;"><?= $total ?></b></span>
</div>

<div class="sheet-wrap">
<table class="sheet">
    <thead>
        <tr>
            <th>#</th>
            <th><?= sortLink('control_no', 'Control No.', $sort, $dir) ?></th>
            <th><?= sortLink('or_no', 'OR No.', $sort, $dir) ?></th>
            <th><?= sortLink('employee_id', 'Employee ID', $sort, $dir) ?></th>
            <th><?= sortLink('employee_name', 'Employee Name', $sort, $dir) ?></th>
            <th><?= sortLink('office_department', 'Office/Department', $sort, $dir) ?></th>
            <th><?= sortLink('plate_no', 'Plate No.', $sort, $dir) ?></th>
            <th><?= sortLink('model', 'Model', $sort, $dir) ?></th>
            <th><?= sortLink('color', 'Color', $sort, $dir) ?></th>
            <th><?= sortLink('installation_date', 'Installation Date', $sort, $dir) ?></th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php if ($total === 0): ?>
        <tr class="empty-row"><td colspan="11">No records found. Try adjusting your search or filters.</td></tr>
    <?php else: $i = 1; while ($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $i++ ?></td>
            <td class="control-cell"><?= htmlspecialchars($row['control_no']) ?></td>
            <td><?= htmlspecialchars($row['or_no'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['employee_id'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['employee_name']) ?></td>
            <td><?php if ($row['office_department']): ?><span class="pill"><?= htmlspecialchars($row['office_department']) ?></span><?php endif; ?></td>
            <td><?= htmlspecialchars($row['plate_no'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['model'] ?? '') ?></td>
            <td><?= htmlspecialchars($row['color'] ?? '') ?></td>
            <td><?= $row['installation_date'] ? date('m/d/Y', strtotime($row['installation_date'])) : '' ?></td>
            <td class="actions">
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-edit" style="padding:5px 10px;">Edit</a>
                <a href="delete.php?id=<?= $row['id'] ?>" class="btn btn-delete" style="padding:5px 10px;">Delete</a>
            </td>
        </tr>
    <?php endwhile; endif; ?>
    </tbody>
</table>
</div>

</body>
</html>

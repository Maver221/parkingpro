<?php
require '../includes/db.php';


if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("Location: editslot.php");
    exit;
}

$id = $_GET['id'];

// ดึงข้อมูล slot เดิม
$stmt = $pdo->prepare("
    SELECT s.*, z.name AS zone_name, z.type AS zone_type
    FROM slots s
    JOIN zones z ON s.zone_id = z.id
    WHERE s.id = ?
");
$stmt->execute([$id]);
$slot = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$slot) {
    header("Location: editslot.php");
    exit;
}

// บันทึกการแก้ไข
if (isset($_POST['save'])) {
    $slot_number = trim($_POST['slot_number']);
    $status = $_POST['status'];

    $pdo->prepare("
        UPDATE slots 
        SET slot_number = ?, status = ?
        WHERE id = ?
    ")->execute([$slot_number, $status, $id]);

    header("Location: editslot.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>Admin - Edit Slot</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

    <style>
        /* ===== Dark Admin Card ===== */
.card-dark {
    background: linear-gradient(180deg,#1f242b,#171b21);
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,.05);
    color: #e5e7eb;
    box-shadow: 0 10px 30px rgba(0,0,0,.4);
}

.card-dark label {
    color: #9ca3af;
    font-weight: 500;
}

.card-dark .form-control,
.card-dark .form-select {
    background: #0f1318;
    border: 1px solid rgba(255,255,255,.08);
    color: #fff;
    border-radius: 10px;
}

.card-dark .form-control:focus,
.card-dark .form-select:focus {
    background: #0f1318;
    color: #fff;
    border-color: #facc15;
    box-shadow: none;
}

/* ===== Status badge ===== */
.badge-available {
    background: #16a34a;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px;
}

.badge-booked {
    background: #dc2626;
    padding: 6px 12px;
    border-radius: 999px;
    font-size: 13px;
}

/* ===== Buttons ===== */
.btn-save {
    background: #22c55e;
    border: none;
    border-radius: 10px;
    padding: 8px 20px;
    font-weight: 600;
}

.btn-save:hover {
    background: #16a34a;
}

.btn-back {
    background: #374151;
    border: none;
    border-radius: 10px;
    padding: 8px 20px;
    color: #e5e7eb;
}

.btn-back:hover {
    background: #4b5563;
}

    </style>
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="container-fluid">
<div class="row">

<!-- เมนู -->
<div class="col-md-3 bg-dark text-white vh-100 p-3">
    <h5 class="mb-4">Admin Menu</h5>
    <ul class="nav flex-column">
        <li class="nav-item"><a class="nav-link text-white" href="users.php">จัดการผู้ใช้</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="vehicle_types.php">จัดการประเภทรถ</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="zones.php">จัดการโซน</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="topup_codes.php">โค้ดเติมเงิน</a></li>
        <li class="nav-item"><a class="nav-link text-white active" href="editslot.php">จัดการ SLOT</a></li>
        <li class="nav-item"><a class="nav-link text-white" href="reserve.php">การจอง</a></li>
    </ul>
</div>

<!-- เนื้อหา -->
<div class="col-md-9 p-4">
    <h3 class="mb-4">✏️ แก้ไขช่องจอด</h3>

    <div class="card-dark p-4 mx-auto" style="max-width:1100px;">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">ชื่อช่อง</label>
                <input
                    type="text"
                    name="slot_number"
                    class="form-control"
                    value="<?= htmlspecialchars($slot['slot_number']) ?>"
                    required
                >
            </div>

            <div class="mb-3">
                <label class="form-label">โซน</label>
                <input
                    type="text"
                    class="form-control"
                    value="<?= $slot['zone_name'] ?> (<?= strtoupper($slot['zone_type']) ?>)"
                    disabled
                >
            </div>

            <div class="mb-4">
                <label class="form-label">สถานะ</label><br>

                <?php if($slot['status']=='available'): ?>
                    <span class="badge-available mb-2 d-inline-block">available</span>
                <?php else: ?>
                    <span class="badge-booked mb-2 d-inline-block">booked</span>
                <?php endif; ?>

                <select name="status" class="form-select mt-2">
                    <option value="available" <?= $slot['status']=='available'?'selected':'' ?>>
                        available
                    </option>
                    <option value="booked" <?= $slot['status']=='booked'?'selected':'' ?>>
                        booked
                    </option>
                </select>
            </div>

            <div class="d-flex gap-3">
                <button name="save" class="btn btn-save">
                    บันทึก
                </button>
                <a href="editslot.php" class="btn btn-back">
                    ย้อนกลับ
                </a>
            </div>

        </form>
    </div>
</div>

</div>
</div>

</body>
</html>

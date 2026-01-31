<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'admin') {
    header("Location: ../index.php");
    exit;
}

// ลบการจอง
if (isset($_GET['del'])) {
    $stmt = $pdo->prepare("DELETE FROM bookings WHERE id=?");
    $stmt->execute([$_GET['del']]);
    header("Location: reserve.php");
    exit;
}

// โหลดข้อมูลการจอง (JOIN ของจริง)
$sql = "
SELECT 
    b.id,
    u.username,
    b.start_time,
    b.end_time,
    b.price,
    b.license_plate,
    vt.name AS vehicle_type,
    s.slot_number,
    z.name AS zone_name,
    z.type AS zone_type
FROM bookings b
JOIN users u ON b.user_id = u.id
JOIN vehicle_types vt ON b.vehicle_type_id = vt.id
JOIN slots s ON b.slot_id = s.id
JOIN zones z ON s.zone_id = z.id
ORDER BY b.id DESC
";


$reserves = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>การจอง</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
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
        <li class="nav-item"><a class="nav-link text-white" href="editslot.php">จัดการ SLOT</a></li>
        <li class="nav-item"><a class="nav-link text-white active" href="reserve.php">การจอง</a></li>
    </ul>
</div>

<!-- เนื้อหา -->
<div class="col-md-9 p-4">
    <h3 class="mb-3">📅 การจอง</h3>

    <table class="table table-dark table-hover align-middle">
        <thead>
            <tr>
                <th>ID</th>
                <th>ชื่อผู้จอง</th>
                <th>ช่วงเวลา</th>
                <th>ช่อง</th>
                <th>โซน</th>
                <th>ทะเบียน</th>
                <th>ประเภทรถ</th>
                <th>ราคา</th>
                <th>จัดการ</th>
            </tr>

        </thead>
        <tbody>

        <?php if(count($reserves)==0): ?>
            <tr>
                <td colspan="9" class="text-center text-white">ยังไม่มีการจอง</td>
            </tr>
        <?php endif; ?>

        <?php foreach ($reserves as $r): ?>
        <tr>
            <td><?= $r['id'] ?></td>
            <td><?= htmlspecialchars($r['username']) ?></td>
            <td>
                <?= $r['start_time'] ?><br>
                <small class="text-white">ถึง <?= $r['end_time'] ?></small>
            </td>
            <td><?= $r['slot_number'] ?></td>
            <td><?= $r['zone_name'] ?> (<?= strtoupper($r['zone_type']) ?>)</td>
            <td><?= htmlspecialchars($r['license_plate']) ?></td>
            <td><?= htmlspecialchars($r['vehicle_type']) ?></td>
            <td class="text-white fw-bold">
                <?= number_format($r['price'] ?? 0) ?> ฿
            </td>
            <td>
                <a href="?del=<?= $r['id'] ?>"
                class="btn btn-danger btn-sm"
                onclick="return confirm('ลบจริงนะ ไม่คืนเงินให้ด้วย 😈')">
                ลบ
                </a>
            </td>
        </tr>
        <?php endforeach; ?>

        </tbody>
    </table>

</div>
</div>
</div>

</body>
</html>

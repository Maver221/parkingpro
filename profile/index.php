<?php
require '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$userId = $_SESSION['user_id'];
$redirectPath = "/parkingpro/profile/profile.php";

/* ===============================
   ยกเลิกการจอง + คืนเงิน
   =============================== */
if (isset($_GET['cancel'])) {
    $bookingId = (int)$_GET['cancel'];

    $pdo->beginTransaction();

    try {
        // ดึง booking (ต้องเป็นของ user นี้)
        $stmt = $pdo->prepare("
            SELECT slot_id, start_time, price
            FROM bookings
            WHERE id = ? AND user_id = ?
        ");
        $stmt->execute([$bookingId, $userId]);
        $booking = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$booking) {
            throw new Exception("ไม่พบการจอง");
        }

        $slotId = $booking['slot_id'];
        $price  = (int)$booking['price'];

        $now = new DateTime();
        $startTime = new DateTime($booking['start_time']);

        // นาทีที่เลยจากเวลาเริ่ม
        $diffMinutes = ($now->getTimestamp() - $startTime->getTimestamp()) / 60;

        // คำนวณเงินคืน
        $refund = 0;

        if ($now < $startTime) {
            // ยังไม่ถึงเวลาเริ่ม
            $refund = $price;
        } elseif ($diffMinutes <= 30) {
            // เกินเวลาเริ่ม แต่ไม่เกิน 30 นาที
            $refund = floor($price / 2);
        }
        // เกิน 30 นาที → ไม่คืน

        // คืนเงิน (ถ้ามี)
        if ($refund > 0) {
            $pdo->prepare("
                UPDATE users
                SET balance = balance + ?
                WHERE id = ?
            ")->execute([$refund, $userId]);
        }

        // ลบ booking
        $pdo->prepare("DELETE FROM bookings WHERE id = ?")
            ->execute([$bookingId]);

        // ปลดล็อก slot
        $pdo->prepare("
            UPDATE slots
            SET status = 'available'
            WHERE id = ?
        ")->execute([$slotId]);

        $pdo->commit();

        header("Location: ".$_SERVER['REQUEST_URI']);
        exit;


    } catch (Exception $e) {
        $pdo->rollBack();
        echo "<script>alert('เกิดข้อผิดพลาดในการยกเลิกการจอง');</script>";
    }
}

/* ===============================
   ข้อมูลผู้ใช้
   =============================== */
$stmt = $pdo->prepare("
    SELECT username, email, balance
    FROM users
    WHERE id = ?
");
$stmt->execute([$userId]);
$u = $stmt->fetch(PDO::FETCH_ASSOC);

/* ===============================
   ประวัติการจอง
   =============================== */
$histStmt = $pdo->prepare("
    SELECT
        b.id AS booking_id,
        b.start_time,
        b.end_time,
        b.price,
        s.slot_number
    FROM bookings b
    JOIN slots s ON b.slot_id = s.id
    WHERE b.user_id = ?
    ORDER BY b.id DESC
");
$histStmt->execute([$userId]);
$histories = $histStmt->fetchAll(PDO::FETCH_ASSOC);

/* ===============================
   ยอดเติมเงินรวม
   =============================== */
$totalTopup = 0;
try {
    $topupStmt = $pdo->prepare("
        SELECT COALESCE(SUM(amount),0)
        FROM topup_history
        WHERE user_id = ?
    ");
    $topupStmt->execute([$userId]);
    $totalTopup = (int)$topupStmt->fetchColumn();
} catch (Exception $e) {
    $totalTopup = 0;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>โปรไฟล์ผู้ใช้</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<?php include '../includes/navbar.php'; ?>

<div class="container mt-5">
<div class="row">

<!-- ===== ข้อมูลส่วนตัว ===== -->
<div class="col-md-4 mb-4">
    <div class="card-custom">
        <h5 class="mb-3">👤 ข้อมูลส่วนตัว</h5>

        <p>
            <b>User:</b> <?= htmlspecialchars($u['username']) ?><br>
            <b>Email:</b> <?= htmlspecialchars($u['email']) ?>
        </p>

        <p>
            <b>Balance ปัจจุบัน:</b>
            <span class="text-success fw-bold">
                <?= number_format($u['balance']) ?>
            </span> บาท
        </p>

        <p>
            <b>ยอดเติมเงินรวม:</b>
            <span class="text-warning fw-bold">
                <?= number_format($totalTopup) ?>
            </span> บาท
        </p>

        <a href="repassword.php" class="btn btn-primary w-100">
            แก้ไขข้อมูลส่วนตัว
        </a>
    </div>
</div>

<!-- ===== ประวัติการจอง ===== -->
<div class="col-md-8">
    <div class="card-custom">
        <h5 class="mb-3">📅 ประวัติการจอง</h5>

        <table class="table table-dark table-hover">
            <thead>
                <tr>
                    <th>ช่อง</th>
                    <th>เวลาเริ่ม</th>
                    <th>เวลาสิ้นสุด</th>
                    <th>ราคา</th>
                    <th>จัดการ</th>
                </tr>
            </thead>
            <tbody>

            <?php if (count($histories) === 0): ?>
                <tr>
                    <td colspan="5" class="text-center text-muted">
                        ยังไม่มีประวัติการจอง
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($histories as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['slot_number']) ?></td>
                    <td><?= $r['start_time'] ?></td>
                    <td><?= $r['end_time'] ?></td>
                    <td class="text-warning fw-bold">
                        <?= number_format($r['price']) ?> บาท
                    </td>
                    <td>
                        <a href="?cancel=<?= $r['booking_id'] ?>"
                           class="btn btn-danger btn-sm"
                           onclick="return confirm('ยกเลิกการจองนี้?\nระบบจะคืนเงินตามเงื่อนไข')">
                           ยกเลิก
                        </a>
                    </td>
                </tr>
            <?php endforeach; ?>

            </tbody>
        </table>
    </div>
</div>

</div>
</div>

</body>
</html>

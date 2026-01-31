<?php
require '../includes/db.php';
session_start();

/* โหลดข้อมูล */
$types = $pdo->query("SELECT * FROM vehicle_types")->fetchAll(PDO::FETCH_ASSOC);
$zones = $pdo->query("SELECT * FROM zones")->fetchAll(PDO::FETCH_ASSOC);

$slots = $pdo->query("
    SELECT s.*, z.type AS zone_type
    FROM slots s
    JOIN zones z ON s.zone_id = z.id
")->fetchAll(PDO::FETCH_ASSOC);

/* Logic จอง */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_SESSION['user_id'])) {
    $slot_id = $_POST['slot_id'];

    $user = $pdo->prepare("SELECT balance FROM users WHERE id=?");
    $user->execute([$_SESSION['user_id']]);

    if ($user->fetchColumn() >= 50) {
        $pdo->prepare("UPDATE slots SET status='booked' WHERE id=?")->execute([$slot_id]);
        $pdo->prepare("UPDATE users SET balance=balance-50 WHERE id=?")->execute([$_SESSION['user_id']]);

        $pdo->prepare("
            INSERT INTO bookings (user_id, slot_id, vehicle_type_id, license_plate, start_time, end_time)
            VALUES (?, ?, ?, ?, ?, ?)
        ")->execute([
            $_SESSION['user_id'],
            $slot_id,
            $_POST['vehicle_type'],
            $_POST['plate'],
            $_POST['start_time'],
            $_POST['end_time']
        ]);

        echo "<script>alert('จองสำเร็จ!');location='../home/home.php';</script>";
        exit;
    } else {
        echo "<script>alert('เงินไม่พอ!');location='../topup/index.php';</script>";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ParkingPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">

    <style>
    /* ===== SLOT UI ===== */
    .slot-container{
        display:grid;
        grid-template-columns:repeat(auto-fill,minmax(90px,1fr));
        gap:14px;
    }
    .slot-box{
        height:70px;
        border-radius:14px;
        display:flex;
        align-items:center;
        justify-content:center;
        gap:6px;
        font-weight:bold;
        cursor:pointer;
        transition:.2s;
    }
    .slot-booked{
        background:rgba(220,53,69,.2);
        border:2px solid #dc3545;
        color:#dc3545;
        cursor:not-allowed;
    }
    .slot-normal{
        background:rgba(40,167,69,.2);
        border:2px solid #28a745;
        color:#28a745;
    }
    .slot-vip{
        background:linear-gradient(135deg,#d4af37,#ffef9f);
        border:2px solid #d4af37;
        color:#7a5c00;
    }
    .slot-selected{
        outline:3px solid #0d6efd;
        transform:scale(1.05);
    }
    .slot-emoji{font-size:22px;}
    </style>
</head>

<body>
    <?php include '../includes/navbar.php'; ?>

    <!-- ข้อกำหนดในการจอง -->
<div class="alert alert-warning mb-3" style="border-radius:14px;">
    <h6 class="fw-bold mb-2">
        <i class="fas fa-exclamation-triangle"></i> ข้อกำหนดในการจอง
    </h6>
    <ul class="mb-0 small">
        <li>
            หากทำการจองแล้ว <b>ไม่มาตามเวลาที่กำหนด</b>
            จะ <span class="text-danger fw-bold">ไม่มีการคืนเงินทุกกรณี</span>
        </li>
        <li>
            การยกเลิกการจอง
            <ul>
                <li>
                    หาก <b>ยกเลิกภายใน 30 นาที</b>
                    จะ <span class="text-success fw-bold">คืนเงินเต็มจำนวน</span>
                </li>
                <li>
                    หาก <b>ยกเลิกเมื่อเกิน 30 นาที</b>
                    จะ <span class="text-warning fw-bold">คืนเงินเพียง 50%</span>
                </li>
                <li>
                    ท่าน <b>จะต้องยกเลิกก่อนถึงที่เวลาการจอง เช่น จองไว้ 14:30 จะต้องยกเลิกก่อนที่จะถึง 14:30 และต้องยกเลิกภายใน 30 นาทีตั้งแต่ทำการจอง</b>
                    ถึงจะ <span class="text-success fw-bold">คืนเงินเจ็มจำนวน</span>
                </li>
            </ul>
        </li>
    </ul>
</div>


    <div class="container mt-5">
    <div class="row">

    <!-- LEFT -->
    <div class="col-md-4 mb-4">
    <div class="card-custom">
    <h4 class="fw-bold mb-3"><i class="fas fa-cog"></i> ตั้งค่าการจอง</h4>

    <form method="post">
    <div class="mb-3">
    <label>ประเภทรถ</label>
    <select name="vehicle_type" id="vehicleType" class="form-select">
    <?php foreach($types as $t): ?>
    <option value="<?= $t['id'] ?>"><?= $t['name'] ?></option>
    <?php endforeach; ?>
    </select>
    </div>

    <div class="mb-3">
    <label>โซน</label>
    <select id="zoneSelect" class="form-select">
    <?php foreach($zones as $z): ?>
    <option value="<?= $z['id'] ?>" data-type="<?= $z['type'] ?>">
    <?= $z['name'] ?>
    </option>
    <?php endforeach; ?>
    </select>
    </div>

    <div class="mb-3">
    <label>ทะเบียน</label>
    <input name="plate" class="form-control" required>
    </div>

    <div class="row">
    <div class="col-6"><input type="datetime-local" name="start_time" class="form-control" required></div>
    <div class="col-6"><input type="datetime-local" name="end_time" class="form-control" required></div>
    </div>

    <input type="hidden" name="slot_id" id="selectedSlotId">
    <div id="selectedSlotDisplay" class="alert alert-info d-none mt-3">
    เลือกช่อง: <b id="slotName"></b><br>
    ราคา: <b><span id="slotPrice"></span> บาท</b>
    </div>


    <button class="btn btn-primary-custom w-100 mt-3">จองช่อง</button>
    </form>
    </div>
    </div>

    <!-- RIGHT -->
    <div class="col-md-8">
    <div class="card-custom h-100">

    <div class="slot-container">
    <?php foreach($slots as $s): ?>

    <div class="slot-box
        <?= $s['status']=='booked'
            ? 'slot-booked'
            : ($s['zone_type']=='vip' ? 'slot-vip' : 'slot-normal') ?>"
        data-vehicle="<?= $s['vehicle_type_id'] ?>"
        data-zone-type="<?= $s['zone_type'] ?>"
        data-base="<?= $s['slot_number'] ?>"
        onclick="selectSlot(this, <?= $s['id'] ?>)">

        <span class="slot-emoji">🚗</span>
        <span class="slot-name">
            <?= $s['zone_type']=='vip'
                ? 'VIP '.$s['slot_number']
                : $s['slot_number'] ?>
        </span>
    </div>


    <?php endforeach; ?>
    </div>

    </div>
    </div>

    </div>
    </div>

    <script>
    const vehicleSel = document.getElementById('vehicleType');
    const zoneSel = document.getElementById('zoneSelect');

    function emojiByVehicle(id){
        if(id==2) return '🏍️';
        if(id==3) return '🏎️';
        return '🚗';
    }

    function updateSlots(){
        const vehicleId = vehicleSel.value;
        const selectedZoneType =
            zoneSel.options[zoneSel.selectedIndex].dataset.type; // vip / normal

        document.querySelectorAll('.slot-box').forEach(s => {
            const base = s.dataset.base;

            // 1) กรองตามประเภทรถ
            if (s.dataset.vehicle !== vehicleId) {
                s.style.display = 'none';
                return;
            }

            // 2) กรองตามโซน (หัวใจของปัญหานี้)
            if (s.dataset.zoneType !== selectedZoneType) {
                s.style.display = 'none';
                return;
            }

            s.style.display = 'flex';

            // emoji ตามรถ
            s.querySelector('.slot-emoji').innerText = emojiByVehicle(vehicleId);

            // สี + ชื่อ จาก slot จริง
            s.classList.remove('slot-normal','slot-vip');
            if (s.classList.contains('slot-booked')) return;

            if (s.dataset.zoneType === 'vip') {
                s.classList.add('slot-vip');
                s.querySelector('.slot-name').innerText = 'VIP ' + base;
            } else {
                s.classList.add('slot-normal');
                s.querySelector('.slot-name').innerText = base;
            }
        });

        // reset selection ถ้าเปลี่ยนโซน
        document.getElementById('selectedSlotDisplay').classList.add('d-none');
        document.getElementById('selectedSlotId').value = '';
        document
            .querySelectorAll('.slot-box')
            .forEach(e => e.classList.remove('slot-selected'));
    }

    function selectSlot(el, id) {
        if (el.classList.contains('slot-booked')) return;

        // clear selection
        document.querySelectorAll('.slot-box')
            .forEach(e => e.classList.remove('slot-selected'));

        el.classList.add('slot-selected');
        document.getElementById('selectedSlotId').value = id;

        // ชื่อช่อง
        const slotName = el.querySelector('.slot-name').innerText;
        document.getElementById('slotName').innerText = slotName;

        // ราคาอิงโซน ONLY
        let price = 50; // default normal
        if (el.dataset.zoneType === 'vip') {
            price = 100;
        }

        document.getElementById('slotPrice').innerText = price;

        document.getElementById('selectedSlotDisplay')
        .classList.remove('d-none');
    }



    vehicleSel.addEventListener('change',updateSlots);
    zoneSel.addEventListener('change',updateSlots);
    updateSlots();
    </script>

</body>
</html>

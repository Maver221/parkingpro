<?php
require '../includes/db.php';
if ($_SESSION['role'] != 'admin') header("Location: ../index.php");

// เพิ่ม
if(isset($_POST['add'])){
    $pdo->prepare("INSERT INTO topup_codes (code, amount) VALUES (?,?)")
        ->execute([$_POST['code'], $_POST['amount']]);
}

// ลบ
if(isset($_GET['del'])){
    $pdo->prepare("DELETE FROM topup_codes WHERE id=?")
        ->execute([$_GET['del']]);
}

$codes = $pdo->query("SELECT * FROM topup_codes")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include '../includes/navbar.php'; ?>

    <div class="container-fluid">
        <div class="row">

            <!-- เมนูด้านขวา -->
            <div class="col-md-3 bg-dark text-white vh-100 p-3">
                <h5 class="mb-4">Admin Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link text-white" href="users.php">จัดการผู้ใช้</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="vehicle_types.php">จัดการประเภทรถ</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="zones.php">จัดการโซน</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="topup_codes.php">โค้ดเติมเงิน</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="editslot.php">จัดการ SLOT</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="reserve.php">การจอง</a></li>
                </ul>
            </div>

            <!-- เนื้อหา -->
            <div class="col-md-9 p-4">
                <h2>Admin Dashboard</h2>
                <p>ยินดีต้อนรับแอดมิน 🧠</p>

                <div class="container mt-4">
                    <h3>จัดการโค้ดเติมเงิน</h3>

                    <form method="post" class="row g-2 mb-3">
                        <div class="col">
                            <input name="code" class="form-control" placeholder="โค้ด" required>
                        </div>
                        <div class="col">
                            <input name="amount" type="number" class="form-control" placeholder="จำนวนเงิน" required>
                        </div>
                        <div class="col">
                            <button name="add" class="btn btn-success w-100">เพิ่ม</button>
                        </div>
                    </form>

                    <table class="table table-dark table-hover">
                        <tr>
                            <th>ID</th>
                            <th>Code</th>
                            <th>Amount</th>
                            <th>จัดการ</th>
                        </tr>
                        <?php foreach($codes as $c): ?>
                        <tr>
                            <td><?= $c['id'] ?></td>
                            <td><?= $c['code'] ?></td>
                            <td><?= $c['amount'] ?></td>
                            <td>
                            <a href="?del=<?= $c['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('ลบโค้ดนี้?')">ลบ</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </table>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

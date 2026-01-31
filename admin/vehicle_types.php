<?php
    require '../includes/db.php';
    if ($_SESSION['role'] != 'admin') header("Location: ../home.php");

    // เพิ่ม
    if(isset($_POST['add'])){
        $pdo->prepare("INSERT INTO vehicle_types (name) VALUES (?)")
            ->execute([$_POST['name']]);
    }

    // ลบ
    if(isset($_GET['del'])){
        $pdo->prepare("DELETE FROM vehicle_types WHERE id=?")
            ->execute([$_GET['del']]);
    }

    $types = $pdo->query("SELECT * FROM vehicle_types")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"><link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php   include '../includes/navbar.php'; ?>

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
                    <h3>จัดการประเภทรถ</h3>

                    <form method="post" class="d-flex mb-3">
                        <input name="name" class="form-control me-2" placeholder="ชื่อประเภทรถ" required>
                        <button name="add" class="btn btn-success">เพิ่ม</button>
                    </form>

                    <table class="table table-dark table-hover">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อ</th>
                            <th>จัดการ</th>
                        </tr>

                        <?php foreach($types as $t): ?>

                        <tr>
                            <td><?= $t['id'] ?></td>
                            <td><?= $t['name'] ?></td>
                            <td>
                            <a href="?del=<?= $t['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('ลบจริงไหม')">ลบ</a>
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

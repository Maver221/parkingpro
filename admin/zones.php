<?php
    require '../includes/db.php';
    if ($_SESSION['role'] != 'admin') header("Location: ../home.php");

    // เพิ่มโซน
    if(isset($_POST['add_zone'])){
        $stmt = $pdo->prepare("INSERT INTO zones (name) VALUES (?)");
        $stmt->execute([$_POST['name']]);

        // กันกดรีเฟรชแล้วเพิ่มซ้ำ
        header("Location: zones.php");
        exit;
    }

    // ลบโซน
    if(isset($_GET['del_zone'])){
        $pdo->prepare("DELETE FROM zones WHERE id=?")
            ->execute([$_GET['del_zone']]);

        header("Location: zones.php");
        exit;
    }

$zones = $pdo->query("SELECT * FROM zones")->fetchAll();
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
                    <h3>จัดการโซน</h3>

                    <form method="post" class="row g-2 mb-3">
                        <div class="col">
                            <input name="name" class="form-control" placeholder="ชื่อโซน" required>
                        </div>
                        <div class="col">
                            <button name="add_zone" class="btn btn-success w-100">เพิ่มโซน</button>
                        </div>
                    </form>

                    <table class="table table-dark">
                        <tr>
                            <th>ID</th>
                            <th>ชื่อ</th>
                            <th>จัดการ</th>
                        </tr>
                        <?php foreach($zones as $z): ?>
                        <tr>
                            <td><?= $z['id'] ?></td>
                            <td><?= $z['name'] ?></td>
                            <td>
                            <a href="?del_zone=<?= $z['id'] ?>" class="btn btn-danger btn-sm"
                            onclick="return confirm('ลบโซนนี้?')">ลบ</a>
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

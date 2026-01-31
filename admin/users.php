<?php
    require '../includes/db.php';
    if ($_SESSION['role'] != 'admin') header("Location: ../home.php");

    $users = $pdo->query("SELECT id, username, email, role FROM users")->fetchAll();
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
                    <h3>จัดการผู้ใช้</h3>

                    <table class="table table-dark table-hover">
                        <thead>
                            <tr>
                            <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>จัดการ</th>
                            </tr>
                        </thead>

                        <tbody>
                        <?php foreach($users as $u): ?>
                            <tr>
                                <td><?= $u['id'] ?></td>
                                <td><?= $u['username'] ?></td>
                                <td><?= $u['email'] ?></td>
                                <td><?= $u['role'] ?></td>
                                <td>
                                <a href="user_edit.php?id=<?= $u['id'] ?>" class="btn btn-sm btn-warning">แก้ไข</a>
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

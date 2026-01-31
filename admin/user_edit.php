<?php
    require '../includes/db.php';
    if ($_SESSION['role'] != 'admin') header("Location: ../home.php");

    $id = $_GET['id'];
    $user = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $user->execute([$id]);
    $u = $user->fetch();

    if(isset($_POST['save'])){
        $sql = "UPDATE users SET username=?, email=?, role=?";
        $data = [$_POST['username'], $_POST['email'], $_POST['role']];

        if(!empty($_POST['password'])){
            $sql .= ", password=?";
            $data[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }
        $sql .= " WHERE id=?";
        $data[] = $id;

        $pdo->prepare($sql)->execute($data);
        header("Location: users.php");
    }

    if(isset($_POST['delete'])){
        $pdo->prepare("DELETE FROM users WHERE id=?")->execute([$id]);
        header("Location: users.php");
    }
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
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

            <div class="col-md-9 p-4">
                <h2>Admin Dashboard</h2>
                <p>ยินดีต้อนรับแอดมิน 🧠</p>

                <div class="d-flex justify-content-center align-items-center" style="min-height: 70vh;">
                    <div class="card card-custom p-4 shadow-sm" style="width: 100%; max-width: 1000px;">
                        <h3 class="text-center mb-4">แก้ไขผู้ใช้</h3>

                        <form method="post">
                            <div class="mb-2">
                                <label class="form-label">Username</label>
                                <input type="text" class="form-control" name="username" value="<?= isset($u['username']) ? $u['username'] : '' ?>" placeholder="Username">
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" value="<?= isset($u['email']) ? $u['email'] : '' ?>" placeholder="Email">
                            </div>

                            <div class="mb-2">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" name="password" placeholder="รหัสใหม่ (ไม่กรอก = ไม่เปลี่ยน)">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Role</label>
                                <select class="form-select" name="role">
                                    <option value="user" <?= (isset($u['role']) && $u['role'] == 'user') ? 'selected' : '' ?>>user</option>
                                    <option value="admin" <?= (isset($u['role']) && $u['role'] == 'admin') ? 'selected' : '' ?>>admin</option>
                                </select>
                            </div>

                            <button type="submit" name="save" class="btn btn-success w-100 mb-2">
                                บันทึกการเปลี่ยนแปลง
                            </button>
                        </form>

                        <form method="post" onsubmit="return confirm('คุณแน่ใจหรือไม่ที่จะลบบัญชีนี้?');">
                            <button type="submit" name="delete" class="btn btn-danger w-100">
                                ลบบัญชี
                            </button>
                        </form>

                    </div>
                </div>
            </div> 
        </div> 
    </div> 
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
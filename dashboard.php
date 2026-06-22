<?php
include 'includes/config.php';

if (!isset($_SESSION['admin_logged'])) {
    header("Location: admin_login.php");
    exit();
}

// 1. معالجة تحديث حالة الحجز (قبول/إلغاء)
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $action = $_GET['action'];
    if ($action == 'confirm') {
        $conn->query("UPDATE reservations SET status='مؤكد' WHERE id=$id");
    } elseif ($action == 'cancel') {
        $conn->query("UPDATE reservations SET status='ملغي' WHERE id=$id");
    }
    header("Location: dashboard.php?msg=status_updated");
    exit();
}

// 2. معالجة إضافة منتج جديد للمنيو من داخل اللوحة
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_item'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $price = floatval($_POST['price']);
    $category_id = intval($_POST['category_id']);

    $stmt = $conn->prepare("INSERT INTO menu_items (category_id, title, description, price) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("issd", $category_id, $title, $description, $price);
    $stmt->execute();
    $stmt->close();
    header("Location: dashboard.php?msg=item_added");
    exit();
}

$reservations = $conn->query("SELECT * FROM reservations ORDER BY id DESC");
$categories = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>لوحة القيادة والإدارة | كافيه ليالي</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container-fluid">
            <span class="navbar-brand mb-0 h1"><i class="fas fa-chart-line me-2"></i> لوحة إدارة كافيه ليالي (أهلاً بالمشرف)</span>
            <a href="logout.php" class="btn btn-outline-danger btn-sm">تسجيل الخروج</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- قسم إضافة منتج جديد للمنيو -->
            <div class="col-lg-4 mb-4">
                <div class="card p-3 shadow-sm border-0">
                    <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-plus-circle text-success me-2"></i> إضافة صنف جديد للمنيو</h5>
                    <form action="dashboard.php" method="POST">
                        <div class="mb-2">
                            <label class="form-label small">اسم الصنف/المشروب</label>
                            <input type="text" name="title" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">القسم</label>
                            <select name="category_id" class="form-select form-select-sm">
                                <?php while($cat = $categories->fetch_assoc()) {
                                    echo "<option value='".$cat['id']."'>".$cat['name']."</option>";
                                } ?>
                            </select>
                        </div>
                        <div class="mb-2">
                            <label class="form-label small">السعر (ج.م)</label>
                            <input type="number" step="0.01" name="price" class="form-control form-control-sm" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small">الوصف والمكونات</label>
                            <textarea name="description" class="form-control form-control-sm" rows="2"></textarea>
                        </div>
                        <button type="submit" name="add_item" class="btn btn-success btn-sm w-100">حفظ ونشر في المنيو فوراً</button>
                    </form>
                </div>
            </div>

            <!-- جدول إدارة الحجوزات والعربونات -->
            <div class="col-lg-8">
                <div class="card p-3 shadow-sm border-0">
                    <h5 class="fw-bold mb-3 border-bottom pb-2"><i class="fas fa-calendar-alt text-primary me-2"></i> طلبات الحجز الحالية ومراجعة دفع العربون</h5>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle small">
                            <thead class="table-dark">
                                <tr>
                                    <th>العميل</th>
                                    <th>الموعد</th>
                                    <th>الأشخاص</th>
                                    <th>بيانات العربون</th>
                                    <th>الحالة</th>
                                    <th>الإجراء المتخذ</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if($reservations->num_rows > 0): ?>
                                    <?php while($res = $reservations->fetch_assoc()): ?>
                                        <tr>
                                            <td><strong><?php echo $res['customer_name']; ?></strong><br><span class="text-muted"><?php echo $res['customer_phone']; ?></span></td>
                                            <td><?php echo $res['res_date']; ?><br><?php echo $res['res_time']; ?></td>
                                            <td><?php echo $res['guests_count']; ?></td>
                                            <td><span class="badge bg-info text-dark"><?php echo $res['deposit_reference']; ?></span></td>
                                            <td>
                                                <?php 
                                                if($res['status'] == 'قيد الانتظار') echo '<span class="badge bg-warning text-dark">قيد الانتظار</span>';
                                                elseif($res['status'] == 'مؤكد') echo '<span class="badge bg-success">تم التأكيد</span>';
                                                else echo '<span class="badge bg-danger">ملغي</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <?php if($res['status'] == 'قيد الانتظار'): ?>
                                                    <a href="dashboard.php?action=confirm&id=<?php echo $res['id']; ?>" class="btn btn-xs btn-success btn-sm px-2">تأكيد الاستلام</a>
                                                    <a href="dashboard.php?action=cancel&id=<?php echo $res['id']; ?>" class="btn btn-xs btn-danger btn-sm px-2">إلغاء</a>
                                                <?php else: ?>
                                                    <span class="text-muted small">تمت معالجته</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr><td colspan="6" class="text-center text-muted">لا يوجد طلبات حجز مسجلة حالياً.</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>

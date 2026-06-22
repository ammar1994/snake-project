<?php 
include 'includes/config.php';
$notification = "";

// معالجة إرسال فورم الحجز
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submit_reservation'])) {
    $name = sanitize($_POST['customer_name']);
    $phone = sanitize($_POST['customer_phone']);
    $date = sanitize($_POST['res_date']);
    $time = sanitize($_POST['res_time']);
    $guests = intval($_POST['guests_count']);
    $deposit = sanitize($_POST['deposit_reference']);

    // فحص الإدخال: تمنع حجز موعد في الماضي
    if (strtotime($date) < strtotime(date('Y-m-d'))) {
        $notification = "<div class='alert alert-danger'>خطأ: لا يمكن اختيار تاريخ قديم!</div>";
    } else {
        $stmt = $conn->prepare("INSERT INTO reservations (customer_name, customer_phone, res_date, res_time, guests_count, deposit_reference) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssis", $name, $phone, $date, $time, $guests, $deposit);
        if ($stmt->execute()) {
            $notification = "<div class='alert alert-success'>تم إرسال طلب حجزك بنجاح. يرجى انتظار تأكيد الإدارة بعد مراجعة رقم العربون.</div>";
        } else {
            $notification = "<div class='alert alert-danger'>حدث خطأ أثناء الحجز، يرجى المحاولة لاحقاً.</div>";
        }
        $stmt->close();
    }
}

// جلب التصنيفات والمنتجات للمنيو
$categories_res = $conn->query("SELECT * FROM categories");
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>كافيه ليالي | الفخامة والذوق الأصيل</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root { --main-color: #4a3b32; --accent-color: #c5a880; --bg-light: #fdfbf7; }
        body { background-color: var(--bg-light); font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #333; }
        .navbar { background-color: var(--main-color) !important; }
        .hero-section { background: linear-gradient(rgba(0,0,0,0.65), rgba(0,0,0,0.65)), url('https://images.unsplash.com/photo-1554118811-1e0d58224f24?q=80&w=1200') center/cover; padding: 120px 0; color: white; text-shadow: 2px 2px 4px rgba(0,0,0,0.6); }
        .section-title { color: var(--main-color); position: relative; margin-bottom: 40px; font-weight: bold; }
        .section-title::after { content: ''; width: 60px; height: 3px; background-color: var(--accent-color); position: absolute; bottom: -10px; right: 50%; transform: translateX(50%); }
        .menu-item-card { border: 1px solid rgba(74, 59, 50, 0.1); border-radius: 12px; background: white; transition: transform 0.3s; }
        .menu-item-card:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .btn-custom { background-color: var(--main-color); color: white; border: 1px solid var(--main-color); }
        .btn-custom:hover { background-color: var(--accent-color); color: var(--main-color); }
    </style>
</head>
<body>

    <!-- القائمة العلوية -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand" href="#" style="color: var(--accent-color); font-weight: bold;">كافيه ليالي</a>
            <button class="navbar-expand-lg navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto me-0">
                    <li class="nav-item"><a class="nav-link active" href="#">الرئيسية</a></li>
                    <li class="nav-item"><a class="nav-link" href="#menu">قائمة الطعام</a></li>
                    <li class="nav-item"><a class="nav-link" href="#booking">حجز طاولة</a></li>
                    <li class="nav-item"><a class="nav-link" href="#contact">اتصل بنا</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- الهيرو -->
    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-3 fw-bold mb-3">مرحباً بك في كافيه ليالي</h1>
            <p class="lead mb-4 fs-3">حيث تلتقي عراقة المذاق مع حداثة التصميم والعرض</p>
            <a href="#booking" class="btn btn-lg btn-custom px-5 py-3 fw-bold">احجز طاولتك الآن ومسبقاً</a>
        </div>
    </section>

    <!-- المنيو الديناميكي -->
    <section id="menu" class="container my-5 py-4">
        <h2 class="text-center section-title">قائمة الطعام والمشروبات</h2>
        
        <?php while($cat = $categories_res->fetch_assoc()): ?>
            <h4 class="mt-5 mb-4 text-secondary"><i class="fas fa-mug-hot me-2 text-warning"></i> <?php echo $cat['name']; ?></h4>
            <div class="row g-4">
                <?php 
                $cat_id = $cat['id'];
                $items_res = $conn->query("SELECT * FROM menu_items WHERE category_id = $cat_id AND is_available = 1");
                if($items_res->num_rows > 0):
                    while($item = $items_res->fetch_assoc()):
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="p-3 menu-item-card d-flex align-items-center">
                            <div class="flex-grow-1">
                                <h5 class="fw-bold mb-1"><?php echo $item['title']; ?></h5>
                                <p class="small text-muted mb-2"><?php echo $item['description']; ?></p>
                                <span class="fw-bold text-success"><?php echo $item['price']; ?> ج.م</span>
                            </div>
                        </div>
                    </div>
                <?php 
                    endwhile;
                else:
                    echo "<p class='text-muted ms-3'>سيتم إضافة عناصر قريباً في هذا القسم.</p>";
                endif;
                ?>
            </div>
        <?php endwhile; ?>
    </section>

    <!-- نظام الحجز المتكامل والعربون -->
    <section id="booking" class="bg-light py-5 border-top border-bottom">
        <div class="container">
            <h2 class="text-center section-title">حجز طاولة مسبقة الدفع</h2>
            <div class="row justify-content-center mt-5">
                <div class="col-lg-8">
                    <div class="card p-4 shadow border-0 rounded-3">
                        <?php echo $notification; ?>
                        <form action="index.php#booking" method="POST">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">الاسم الكريم</label>
                                    <input type="text" name="customer_name" class="form-control" placeholder="الاسم الكامل" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label fw-bold">رقم التواصل</label>
                                    <input type="tel" name="customer_phone" class="form-control" placeholder="رقم الموبايل" required>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">التاريخ</label>
                                    <input type="date" name="res_date" class="form-control" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">الوقت</label>
                                    <input type="time" name="res_time" class="form-control" required>
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label class="form-label fw-bold">عدد الحضور</label>
                                    <input type="number" name="guests_count" min="1" max="12" class="form-control" required>
                                </div>
                            </div>

                            <!-- بوابة إشعار الدفع بالعربون -->
                            <div class="p-3 my-4 rounded-3" style="background-color: #fff9e6; border-right: 5px solid #ffc107;">
                                <h5 class="text-warning-dark fw-bold mb-2"><i class="fas fa-wallet me-2"></i> تأكيد الجدية بدفع العربون (Deposit)</h5>
                                <p class="small mb-3 text-muted">تطلب الإدارة تحويل مبلغ **50 ج.م** كعربون مسترد لضمان حجز الطاولة وعدم إلغائها تلقائياً. يرجى التحويل عبر فودافون كاش أو إنستا باي للرقم التالي: <strong>01023456789</strong> ثم كتابة الرقم التعريفي للتحويل هنا:</p>
                                <input type="text" name="deposit_reference" class="form-control bg-white" placeholder="أدخل رقم التحويل أو اسم المحول لتأكيد الطلب" required>
                            </div>

                            <button type="submit" name="submit_reservation" class="btn btn-custom w-100 btn-lg py-3 fw-bold">إرسال طلب الحجز الآن للمراجعة</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- الفوتر والتواصل -->
    <footer id="contact" class="bg-dark text-white text-center py-5">
        <div class="container">
            <p class="fs-4 mb-2" style="color: var(--accent-color);">كافيه ليالي</p>
            <p class="text-muted">عنواننا: شارع المعز، القاهرة، جمهورية مصر العربية</p>
            <div class="d-flex justify-content-center gap-3 my-3">
                <a href="#" class="text-white fs-4"><i class="fab fa-facebook"></i></a>
                <a href="#" class="text-white fs-4"><i class="fab fa-instagram"></i></a>
                <a href="#" class="text-white fs-4"><i class="fab fa-whatsapp"></i></a>
            </div>
            <hr class="w-25 mx-auto bg-secondary">
            <p class="small text-muted mb-0">جميع الحقوق محفوظة &copy; 2026</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

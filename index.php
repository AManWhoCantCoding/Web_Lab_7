<html>
<head>
    <meta charset="utf-8">
    <title>Laptop Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container my-3">
    <!-- Banner -->   
    <div class="w-100 mb-3">
    <img src="images/banner.jpg" 
         alt="Banner" 
         class="img-fluid w-100 rounded-0" 
         style="max-height:150px; object-fit:cover;">
    </div>

        <!-- Menu trên cùng -->
        <nav class="navbar navbar-expand-lg navbar-dark bg-danger mb-3 rounded">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold" href="#">LaptopStore</a>
            </div>
        </nav>

        <!-- Nội dung chính -->
        <div class="row">
            <!-- Menu bên trái -->
            <div class="col-md-3 mb-3">
                <div class="list-group">
                    <?php include "lmenu.php"; ?>
                </div>
            </div>

            <!-- Content -->
            <div class="col-md-9 mb-3">
                <div class="bg-success bg-opacity-25 p-3 rounded shadow-sm">
                    <?php include "content.php"; ?>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="bg-success text-white mt-4 p-4 rounded">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <h5 class="border-bottom pb-2">Thông tin cửa hàng</h5>
                    <p class="mb-1">LaptopStore XYZ</p>
                    <p class="mb-1">Địa chỉ: 123 Đường ABC, Quận 1, TP.HCM</p>
                    <p class="mb-1">Hotline: 0909 123 456</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="border-bottom pb-2">Liên hệ</h5>
                    <p class="mb-1">Email: contact@laptopstore.com</p>
                    <p class="mb-1">Fanpage: facebook.com/laptopstore</p>
                    <p class="mb-1">Youtube: LaptopStore Channel</p>
                </div>
                <div class="col-md-4 mb-3">
                    <h5 class="border-bottom pb-2">Chính sách</h5>
                    <p class="mb-1">Giao hàng toàn quốc</p>
                    <p class="mb-1">Bảo hành 12 tháng</p>
                    <p class="mb-1">Đổi trả trong 7 ngày</p>
                </div>
            </div>
        </footer>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

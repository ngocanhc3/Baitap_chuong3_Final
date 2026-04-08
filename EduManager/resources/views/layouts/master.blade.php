<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EduEnglish - Học Tiếng Anh Online')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #7c3aed;
            --success-color: #059669;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --light-bg: #f8fafc;
            --card-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --border-radius: 12px;
        }

        body {
            background: linear-gradient(135deg, #e0f2fe 0%, #f3e8ff 50%, #fef3c7 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            line-height: 1.6;
        }

        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            box-shadow: var(--card-shadow);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(45deg, #fff, #e0f2fe);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
        }

        .sidebar {
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            min-height: 100vh;
            box-shadow: var(--card-shadow);
            border-right: 1px solid #e5e7eb;
        }

        .sidebar .nav-link {
            color: #374151;
            font-weight: 500;
            padding: 12px 20px;
            margin: 4px 8px;
            border-radius: var(--border-radius);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .sidebar .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(79, 70, 229, 0.1), transparent);
            transition: left 0.5s;
        }

        .sidebar .nav-link:hover::before {
            left: 100%;
        }

        .sidebar .nav-link:hover {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            transform: translateX(8px);
            box-shadow: 0 8px 25px rgba(79, 70, 229, 0.15);
        }

        .sidebar .nav-link i {
            width: 20px;
            transition: transform 0.3s ease;
        }

        .sidebar .nav-link:hover i {
            transform: scale(1.1);
        }

        .main-content {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border-radius: var(--border-radius) 0 0 var(--border-radius);
            box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
        }

        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .card-header {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border-bottom: 1px solid #e5e7eb;
            border-radius: var(--border-radius) var(--border-radius) 0 0 !important;
            font-weight: 600;
            color: #374151;
        }

        .btn {
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn:hover::before {
            left: 100%;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        }

        .form-control {
            border-radius: 8px;
            border: 2px solid #e5e7eb;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.8);
        }

        .form-control:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
            background: white;
        }

        .table {
            border-radius: var(--border-radius);
            overflow: hidden;
            box-shadow: var(--card-shadow);
        }

        .table thead th {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            color: white;
            font-weight: 600;
            border: none;
            padding: 16px;
        }

        .table tbody tr {
            transition: all 0.3s ease;
        }

        .table tbody tr:hover {
            background: linear-gradient(135deg, #f8fafc, #e2e8f0);
            transform: scale(1.01);
        }

        .badge {
            border-radius: 20px;
            font-weight: 500;
            padding: 6px 12px;
        }

        .alert {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: var(--card-shadow);
        }

        .page-header {
            border-radius: var(--border-radius);
            overflow: hidden;
        }

        .welcome-header {
            position: relative;
        }

        .welcome-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><defs><pattern id="grain" width="100" height="100" patternUnits="userSpaceOnUse"><circle cx="25" cy="25" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="75" cy="75" r="1" fill="rgba(255,255,255,0.1)"/><circle cx="50" cy="10" r="0.5" fill="rgba(255,255,255,0.1)"/></pattern></defs><rect width="100" height="100" fill="url(%23grain)"/></svg>');
            pointer-events: none;
        }

        .display-4 {
            font-weight: 700;
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .text-primary { color: var(--primary-color) !important; }
        .text-secondary { color: var(--secondary-color) !important; }
        .bg-primary { background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)) !important; }

        .modal-content {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .modal-header {
            border-radius: var(--border-radius) var(--border-radius) 0 0;
        }

        /* Loading animation */
        @keyframes pulse {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.5; }
        }

        .loading {
            animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }

        /* Custom scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(135deg, #4f46e5, #7c3aed);
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(135deg, #3730a3, #581c87);
        }
            transform: translateX(5px);
        }
        .main-content {
            background: rgba(255,255,255,0.95);
            border-radius: 15px 0 0 15px;
            box-shadow: -2px 0 10px rgba(0,0,0,0.1);
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .btn-primary {
            background: linear-gradient(45deg, #ff6b6b, #4ecdc4);
            border: none;
            border-radius: 25px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            transform: scale(1.05);
            box-shadow: 0 5px 15px rgba(255,107,107,0.4);
        }
        .table {
            border-radius: 10px;
            overflow: hidden;
        }
        .table thead {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
        }
        .alert {
            border-radius: 10px;
            border: none;
        }
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            border-color: #ff6b6b;
            box-shadow: 0 0 0 0.2rem rgba(255,107,107,0.25);
        }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="fas fa-graduation-cap me-2"></i>EduEnglish
            </a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-2 sidebar p-4">
                <h5 class="text-center mb-4 text-white"><i class="fas fa-bars me-2"></i>Menu</h5>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="{{ route('dashboard') }}">
                            <i class="fas fa-tachometer-alt me-2"></i>Trang chủ
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="{{ route('courses.index') }}">
                            <i class="fas fa-book me-2"></i>Khóa học
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="{{ route('lessons.index') }}">
                            <i class="fas fa-chalkboard-teacher me-2"></i>Bài học
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="{{ route('enrollments.index') }}">
                            <i class="fas fa-users me-2"></i>Đăng ký học
                        </a>
                    </li>
                    <li class="nav-item mb-2">
                        <a class="nav-link" href="#about" data-bs-toggle="modal" data-bs-target="#aboutModal">
                            <i class="fas fa-info-circle me-2"></i>Giới thiệu
                        </a>
                    </li>
                </ul>
            </aside>

            <main class="col-md-10 main-content p-4">
                @include('components.alert')
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- About Modal -->
    <div class="modal fade" id="aboutModal" tabindex="-1" aria-labelledby="aboutModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-gradient-primary text-white">
                    <h4 class="modal-title fw-bold" id="aboutModalLabel">
                        <i class="fas fa-info-circle me-2"></i>Giới thiệu về EduEnglish
                    </h4>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Hero Section -->
                    <div class="text-center mb-4">
                        <div class="d-inline-block p-3 bg-primary bg-opacity-10 rounded-circle mb-3">
                            <i class="fas fa-graduation-cap fa-4x text-primary"></i>
                        </div>
                        <h2 class="text-primary fw-bold mb-2">EduEnglish</h2>
                        <p class="text-muted fs-5 mb-3">Nền tảng học tiếng Anh trực tuyến hàng đầu Việt Nam</p>
                        <div class="row text-center mb-3">
                            <div class="col-md-3">
                                <div class="p-2">
                                    <h4 class="text-primary fw-bold">8+</h4>
                                    <small class="text-muted">Khóa học chuyên sâu</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-2">
                                    <h4 class="text-success fw-bold">15,000+</h4>
                                    <small class="text-muted">Học viên đã tham gia</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-2">
                                    <h4 class="text-info fw-bold">40+</h4>
                                    <small class="text-muted">Bài học chất lượng</small>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="p-2">
                                    <h4 class="text-warning fw-bold">4.9/5</h4>
                                    <small class="text-muted">Đánh giá học viên</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Mission & Vision -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card border-primary h-100">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="fas fa-bullseye me-2"></i>Sứ mệnh</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Đem đến phương pháp học tiếng Anh hiệu quả, giúp hàng triệu người Việt Nam
                                    tự tin giao tiếp và chinh phục các chứng chỉ quốc tế.</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card border-success h-100">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Tầm nhìn</h5>
                                </div>
                                <div class="card-body">
                                    <p class="mb-0">Trở thành nền tảng học tiếng Anh số 1 Việt Nam, kết nối giáo dục
                                    chất lượng với công nghệ tiên tiến.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Features & Technology -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-star me-2"></i>Tính năng nổi bật</h5>
                            <div class="list-group list-group-flush">
                                <div class="list-group-item px-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Khóa học từ cơ bản đến nâng cao</strong> - A1 đến IELTS
                                </div>
                                <div class="list-group-item px-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Giảng viên chuyên nghiệp</strong> - Bản ngữ và chuyên gia Việt Nam
                                </div>
                                <div class="list-group-item px-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Học tập linh hoạt</strong> - Bất cứ lúc nào, bất cứ đâu
                                </div>
                                <div class="list-group-item px-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Ôn luyện thi chứng chỉ</strong> - IELTS, TOEIC, TOEFL
                                </div>
                                <div class="list-group-item px-0">
                                    <i class="fas fa-check-circle text-success me-2"></i>
                                    <strong>Theo dõi tiến độ</strong> - Báo cáo chi tiết và thống kê
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h5 class="text-primary mb-3"><i class="fas fa-cogs me-2"></i>Công nghệ hiện đại</h5>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fab fa-laravel fa-2x text-danger mb-1"></i>
                                        <br><small class="text-muted">Laravel</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-database fa-2x text-info mb-1"></i>
                                        <br><small class="text-muted">MySQL</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fab fa-bootstrap fa-2x text-primary mb-1"></i>
                                        <br><small class="text-muted">Bootstrap 5</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="text-center p-2 border rounded">
                                        <i class="fas fa-mobile-alt fa-2x text-success mb-1"></i>
                                        <br><small class="text-muted">Responsive</small>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <h6 class="text-muted mb-2">Khóa học nổi bật:</h6>
                                <div class="d-flex flex-wrap gap-1">
                                    <span class="badge bg-primary">Tiếng Anh Cơ bản</span>
                                    <span class="badge bg-success">IELTS Intensive</span>
                                    <span class="badge bg-info">Business English</span>
                                    <span class="badge bg-warning">Academic English</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Why Choose Us -->
                    <div class="bg-light p-3 rounded mb-4">
                        <h5 class="text-center text-primary mb-3">
                            <i class="fas fa-question-circle me-2"></i>Tại sao chọn EduEnglish?
                        </h5>
                        <div class="row">
                            <div class="col-md-4 text-center">
                                <i class="fas fa-users fa-2x text-primary mb-2"></i>
                                <h6>Cộng đồng học tập</h6>
                                <small class="text-muted">Kết nối với hàng nghìn học viên trên toàn quốc</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="fas fa-certificate fa-2x text-success mb-2"></i>
                                <h6>Chứng chỉ quốc tế</h6>
                                <small class="text-muted">Được công nhận bởi các tổ chức giáo dục hàng đầu</small>
                            </div>
                            <div class="col-md-4 text-center">
                                <i class="fas fa-headset fa-2x text-info mb-2"></i>
                                <h6>Hỗ trợ 24/7</h6>
                                <small class="text-muted">Đội ngũ hỗ trợ luôn sẵn sàng giúp đỡ bạn</small>
                            </div>
                        </div>
                    </div>

                    <!-- Contact & Footer -->
                    <hr>
                    <div class="row">
                        <div class="col-md-8">
                            <h6 class="text-primary mb-2"><i class="fas fa-envelope me-2"></i>Liên hệ với chúng tôi</h6>
                            <p class="mb-1"><strong>Email:</strong> support@eduenglish.vn</p>
                            <p class="mb-1"><strong>Hotline:</strong> 1900 XXX XXX</p>
                            <p class="mb-1"><strong>Website:</strong> www.eduenglish.vn</p>
                            <p class="mb-0"><strong>Địa chỉ:</strong> Tầng 5, Tòa nhà ABC, Quận 1, TP.HCM</p>
                        </div>
                        <div class="col-md-4 text-center">
                            <div class="p-3 bg-primary bg-opacity-10 rounded">
                                <h6 class="text-primary mb-2">Theo dõi chúng tôi</h6>
                                <div class="d-flex justify-content-center gap-2">
                                    <a href="#" class="text-primary"><i class="fab fa-facebook fa-lg"></i></a>
                                    <a href="#" class="text-info"><i class="fab fa-twitter fa-lg"></i></a>
                                    <a href="#" class="text-danger"><i class="fab fa-youtube fa-lg"></i></a>
                                    <a href="#" class="text-primary"><i class="fab fa-linkedin fa-lg"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="text-center mt-4 pt-3 border-top">
                        <p class="text-muted mb-1">
                            <strong>EduEnglish</strong> - Học tiếng Anh hiệu quả, chinh phục tương lai!
                        </p>
                        <small class="text-muted">
                            Phiên bản 1.0.0 | Phát triển bởi đội ngũ EduEnglish © 2026
                        </small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Đóng
                    </button>
                    <a href="/courses" class="btn btn-primary">
                        <i class="fas fa-graduation-cap me-2"></i>Bắt đầu học ngay
                    </a>
                </div>
            </div>
        </div>
    </div>
                        </p>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Đóng
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
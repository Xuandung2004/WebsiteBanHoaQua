<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký - FreshFruit</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #d4edda, #81c784);
            background-size: cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-card {
            background-color: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 450px;
            padding: 2.5rem;
            animation: fadeIn 1s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .input-field {
            border: 1px solid #E5E7EB;
            padding: 1rem 1.5rem;
            border-radius: 9999px;
            transition: all 0.3s ease;
            outline: none;
        }

        .input-field:focus {
            border-color: #66BB6A;
            box-shadow: 0 0 0 3px rgba(102, 187, 106, 0.3);
        }

        .action-button {
            background: linear-gradient(45deg, #A5D6A7, #66BB6A);
            color: white;
            padding: 1rem 2.5rem;
            border-radius: 9999px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 5px 15px rgba(102, 187, 106, 0.4);
        }

        .action-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(102, 187, 106, 0.6);
        }

        .fruit-icon {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 1.5rem;
        }
    </style>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="register-card">
        <div class="fruit-icon">🍏🥑🍐</div>

        <h2 class="text-3xl font-bold text-center text-gray-800 mb-2">Tạo tài khoản mới</h2>
        <p class="text-center text-gray-500 mb-8">Nhanh chóng và dễ dàng</p>

        <!-- Form này sẽ gửi dữ liệu đến file PHP xử lý đăng ký -->
        <form action="dangkixuly.php" method="POST" class="space-y-6">
            <div>
                <label for="fullName" class="block text-sm font-medium text-gray-700 sr-only">Họ và Tên</label>
                <input type="text" id="ten" name="ten" required placeholder="Họ và Tên" class="input-field w-full">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-gray-700 sr-only">Địa chỉ Email</label>
                <input type="email" id="taikhoan" name="taikhoan" required placeholder="Địa chỉ Email"
                    class="input-field w-full">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium text-gray-700 sr-only">Mật khẩu</label>
                <input type="password" id="matkhau" name="matkhau" required placeholder="Mật khẩu"
                    class="input-field w-full">
            </div>

            <div>
                <button type="submit" class="action-button w-full">
                    Đăng Ký
                </button>
            </div>
        </form>

        <div class="mt-8 text-center text-sm text-gray-600">
            Bạn đã có tài khoản?
            <!-- Liên kết đến trang đăng nhập -->
            <a href="dangnhap.php"
                class="font-medium text-green-500 hover:text-green-600 transition-colors duration-200">
                Đăng nhập ngay
            </a>
        </div>
    </div>
</body>

</html>
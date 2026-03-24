<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Admin - UniShop</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    🛡️ Admin Panel
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Đăng nhập vào hệ thống quản trị
                </p>
            </div>
            
            <div class="bg-white py-8 px-6 shadow rounded-lg">
                @if ($errors->any())
                    <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded">
                        @foreach ($errors->all() as $error)
                            <p class="text-sm">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form class="space-y-6" action="{{ route('admin.login.post') }}" method="POST">
                    @csrf
                    
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">
                            Email
                        </label>
                        <input id="email" name="email" type="email" required 
                               value="{{ old('email', 'admin@unishop.com') }}"
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm">
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700">
                            Mật khẩu
                        </label>
                        <input id="password" name="password" type="password" required 
                               value="admin123"
                               class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-lg focus:outline-none focus:ring-blue-500 focus:border-blue-500 focus:z-10 sm:text-sm">
                    </div>

                    <div>
                        <button type="submit" 
                                class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-lg text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Đăng nhập
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t pt-6">
                    <div class="text-sm text-gray-600 space-y-2">
                        <p class="font-semibold">Thông tin đăng nhập mặc định:</p>
                        <p>📧 Email: <span class="font-mono bg-gray-100 px-2 py-1 rounded">admin@unishop.com</span></p>
                        <p>🔑 Mật khẩu: <span class="font-mono bg-gray-100 px-2 py-1 rounded">admin123</span></p>
                    </div>
                </div>

                <div class="mt-4 text-center">
                    <a href="{{ route('home') }}" class="text-sm text-blue-600 hover:text-blue-500">
                        ← Quay về trang chủ
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>

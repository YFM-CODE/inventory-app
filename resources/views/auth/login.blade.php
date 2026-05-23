<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — StokPro</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
</head>

<body
    class="min-h-screen bg-gradient-to-br from-slate-900 via-slate-800 to-primary-900 flex items-center justify-center p-4"
    style="--tw-gradient-stops: #0f172a, #1e293b, #1e3a8a">
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #1e3a8a 100%);
        }
    </style>

    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-blue-600 rounded-2xl mb-4 shadow-lg">
                <i class="fa-solid fa-boxes-stacked text-white text-2xl"></i>
            </div>
            <h1 class="text-3xl font-bold text-white">StokPro</h1>
            <p class="text-slate-400 mt-1 text-sm">Sistem Manajemen Inventaris</p>
        </div>

        <!-- Card -->
        <div class="bg-white rounded-2xl shadow-2xl p-8">
            <h2 class="text-xl font-semibold text-slate-800 mb-6">Masuk ke Akun Anda</h2>

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 rounded-lg px-4 py-3 text-sm mb-4">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.post') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                    <div class="relative">
                        <i class="fa-regular fa-envelope absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="admin@inventory.com">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <i class="fa-solid fa-lock absolute left-3 top-2.5 text-slate-400 text-sm"></i>
                        <input type="password" name="password" required
                            class="w-full pl-9 pr-4 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            placeholder="••••••••">
                    </div>
                </div>
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                        class="rounded border-slate-300 text-blue-600">
                    <label for="remember" class="ml-2 text-sm text-slate-600">Ingat saya</label>
                </div>
                <button type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 rounded-lg transition-colors text-sm">
                    <i class="fa-solid fa-right-to-bracket mr-2"></i>Masuk
                </button>
            </form>

            <div class="mt-6 pt-4 border-t border-slate-100">
                <p class="text-xs text-slate-500 text-center mb-2">Demo credentials:</p>
                <div class="grid grid-cols-2 gap-2 text-xs">
                    <div class="bg-blue-50 rounded-lg p-2 text-center">
                        <p class="font-semibold text-blue-800">Admin</p>
                        <p class="text-blue-600">admin@inventory.com</p>
                        <p class="text-blue-600">admin123</p>
                    </div>
                    <div class="bg-slate-50 rounded-lg p-2 text-center">
                        <p class="font-semibold text-slate-700">Staff</p>
                        <p class="text-slate-600">staff@inventory.com</p>
                        <p class="text-slate-600">staff123</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>

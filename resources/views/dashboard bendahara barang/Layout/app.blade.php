<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Sistem Peminjaman Aset Kelurahan Duta Kranji</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <!-- Header/Navbar -->
    <nav class="bg-blue-700 text-white shadow-lg">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-landmark text-xl"></i>
                    <h1 class="text-xl font-bold">Sistem Peminjaman Aset</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="flex items-center space-x-2">
                        <img src="https://ui-avatars.com/api/?name=Bendahara&background=0D8ABC&color=fff" alt="Bendahara" class="w-8 h-8 rounded-full">
                        <span>Bendahara Barang</span>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-800 hover:bg-blue-900 px-4 py-2 rounded-lg transition">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container mx-auto px-4 py-8">
        @yield('content')
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-6 mt-12">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; 2023 Kelurahan Duta Kranji - Sistem Peminjaman Aset dan Inventaris</p>
            <p class="text-gray-400 text-sm mt-2">Dibangun dengan Laravel dan Tailwind CSS</p>
        </div>
    </footer>

    @yield('scripts')
</body>
</html>
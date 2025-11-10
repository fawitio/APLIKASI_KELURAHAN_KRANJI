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
                    <!-- User Info - Bagian yang Diperbaiki -->
                    <div class="flex items-center space-x-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=6D28D9&color=fff" 
                             alt="{{ auth()->user()->name }}" class="w-8 h-8 rounded-full">
                        <div class="text-right">
                            <div class="font-medium text-sm">{{ auth()->user()->name }}</div>
                            <div class="text-blue-100 text-xs capitalize">
                                @if(auth()->user()->role == 'bendahara')
                                    <i class="fas fa-user-tie mr-1"></i> Bendahara Barang
                                @elseif(auth()->user()->role == 'sekretariat')
                                    <i class="fas fa-file-alt mr-1"></i> Sekretariat
                                @elseif(auth()->user()->role == 'pegawai')
                                    <i class="fas fa-users mr-1"></i> Pegawai PNS
                                @else
                                    <i class="fas fa-user mr-1"></i> {{ auth()->user()->role }}
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Logout Button -->
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="bg-blue-800 hover:bg-blue-900 px-4 py-2 rounded-lg transition flex items-center space-x-2">
                            <i class="fas fa-sign-out-alt"></i>
                            <span>Logout</span>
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
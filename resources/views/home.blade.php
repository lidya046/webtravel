<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Website</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-blue-600">TravelWeb</h1>
                <div class="space-x-6">
                    <a href="/" class="text-gray-700 hover:text-blue-600">Home</a>
                    <a href="/paket" class="text-gray-700 hover:text-blue-600">Paket Wisata</a>
                    <a href="/about" class="text-gray-700 hover:text-blue-600">About</a>
                    <a href="/contact" class="text-gray-700 hover:text-blue-600">Contact</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-500 to-purple-600 text-white py-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h1 class="text-5xl font-bold mb-4">Jelajahi Destinasi Impian Anda</h1>
            <p class="text-xl mb-8">Temukan paket wisata terbaik dengan harga terjangkau</p>
            <a href="/paket" class="bg-white text-blue-600 px-8 py-3 rounded-full font-semibold hover:bg-gray-100 transition">
                Lihat Paket Wisata
            </a>
        </div>
    </div>

    <!-- Paket Populer -->
    <div class="max-w-7xl mx-auto px-4 py-16">
        <h2 class="text-3xl font-bold text-center mb-12">Paket Wisata Populer</h2>
        
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Card 1 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1537996194471-e657df975ab4?w=400" alt="Bali" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Bali Paradise</h3>
                    <p class="text-gray-600 mb-4">4 Hari 3 Malam</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Rp 3.500.000</span>
                        <a href="/paket" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Detail</a>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1528127269322-539801943592?w=400" alt="Yogyakarta" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Yogyakarta Heritage</h3>
                    <p class="text-gray-600 mb-4">3 Hari 2 Malam</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Rp 2.200.000</span>
                        <a href="/paket" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Detail</a>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                <img src="https://images.unsplash.com/photo-1559827260-dc66d52bef19?w=400" alt="Raja Ampat" class="w-full h-48 object-cover">
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Raja Ampat Explorer</h3>
                    <p class="text-gray-600 mb-4">5 Hari 4 Malam</p>
                    <div class="flex justify-between items-center">
                        <span class="text-2xl font-bold text-blue-600">Rp 7.500.000</span>
                        <a href="/paket" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Detail</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; 2024 TravelWeb. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
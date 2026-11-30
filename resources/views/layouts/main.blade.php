<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Website Profile')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#6366f1',
                        secondary: '#8b5cf6',
                    }
                }
            }
        }
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .gradient-text { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .glass { background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); }
        .card-hover { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); }
        .card-hover:hover { transform: translateY(-10px); box-shadow: 0 20px 40px rgba(102, 126, 234, 0.3); }
        .nav-link { position: relative; }
        .nav-link::after { content: ''; position: absolute; bottom: -4px; left: 0; width: 0; height: 2px; background: linear-gradient(90deg, #667eea, #764ba2); transition: width 0.3s; }
        .nav-link:hover::after { width: 100%; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-20px); } }
        .float { animation: float 6s ease-in-out infinite; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .fade-in { animation: fadeIn 0.8s ease-out; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    <!-- Navbar -->
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-lg shadow-sm border-b border-gray-100">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/" class="text-2xl font-bold gradient-text">MyProfile</a>
            <div class="hidden md:flex space-x-8">
                <a href="/" class="nav-link text-gray-700 hover:text-purple-600 font-medium transition">Home</a>
                <a href="/about" class="nav-link text-gray-700 hover:text-purple-600 font-medium transition">About</a>
                <a href="/services" class="nav-link text-gray-700 hover:text-purple-600 font-medium transition">Services</a>
                <a href="/portofolio" class="nav-link text-gray-700 hover:text-purple-600 font-medium transition">Portofolio</a>
                <a href="/contact" class="nav-link text-gray-700 hover:text-purple-600 font-medium transition">Contact</a>
            </div>
            <a href="/contact" class="hidden md:block px-5 py-2 gradient-bg text-white rounded-full font-medium hover:shadow-lg hover:shadow-purple-300 transition">Hire Me</a>
        </div>
    </nav>

    <!-- Konten -->
    <main class="pt-20">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="gradient-bg text-white mt-20">
        <div class="container mx-auto px-6 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">MyProfile</h3>
                    <p class="text-purple-100">Website profile pribadi yang dibuat dengan Laravel 12.</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2 text-purple-100">
                        <li><a href="/" class="hover:text-white transition">Home</a></li>
                        <li><a href="/about" class="hover:text-white transition">About</a></li>
                        <li><a href="/services" class="hover:text-white transition">Services</a></li>
                        <li><a href="/portofolio" class="hover:text-white transition">Portofolio</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Contact</h4>
                    <p class="text-purple-100">📧 email@example.com</p>
                    <p class="text-purple-100">📱 +62 812-3456-7890</p>
                </div>
            </div>
            <div class="border-t border-purple-300/30 mt-8 pt-6 text-center text-purple-100">
                <p>&copy; 2026 <span class="font-semibold text-white">Febriyani Kistianingrum</span>. All rights reserved.</p>
                <p class="text-sm mt-1">Built with ❤️ using Laravel 12</p>
            </div>
        </div>
    </footer>

</body>
</html>
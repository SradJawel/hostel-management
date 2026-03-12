<?php
require_once __DIR__ . '/config.php';
$settings = getSettings();
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?php echo htmlspecialchars($settings['hostel_name']); ?></title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                extend: {
                    colors: {
                        brand: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981', // Emerald 500
                            600: '#059669',
                            700: '#047857',
                            900: '#064e3b',
                        },
                        slate: {
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    },
                    boxShadow: {
                        'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02)',
                        'card': '0 0 0 1px rgba(0,0,0,0.03), 0 2px 8px rgba(0,0,0,0.04)',
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { -webkit-tap-highlight-color: transparent; }
        .gradient-bg { background: linear-gradient(135deg, #10b981 0%, #047857 100%); }
        .mobile-menu-enter { transform: translateX(100%); transition: transform 0.3s ease-in-out; }
        .mobile-menu-active { transform: translateX(0); }
    </style>
</head>
<body class="bg-gray-50 text-slate-800 font-sans min-h-screen flex flex-col antialiased">
    <!-- Navbar -->
    <nav class="bg-white/90 backdrop-blur-md border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <!-- Logo -->
                <div class="flex items-center">
                    <a href="<?php echo BASE_URL; ?>/" class="flex items-center gap-2 group">
                        <div class="w-8 h-8 bg-brand-600 rounded-lg flex items-center justify-center text-white shadow-lg shadow-brand-500/30 group-hover:scale-105 transition-transform">
                            <i class="fas fa-home"></i>
                        </div>
                        <span class="text-lg font-bold text-slate-900 tracking-tight group-hover:text-brand-700 transition-colors">
                            <?php echo htmlspecialchars($settings['hostel_name']); ?>
                        </span>
                    </a>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex items-center space-x-2">
                    <?php if (isTenantLoggedIn()): ?>
                        <a href="<?php echo BASE_URL; ?>/dashboard.php" class="text-slate-600 hover:text-brand-600 font-medium px-3 py-2 transition-colors">
                            <i class="fas fa-columns mr-1"></i> Dashboard
                        </a>
                        <div class="h-6 w-px bg-gray-200 mx-2"></div>
                        <a href="<?php echo BASE_URL; ?>/logout.php" class="text-red-500 hover:text-red-700 font-medium px-3 py-2 transition-colors">
                            Logout
                        </a>
                    <?php elseif (isAdminLoggedIn()): ?>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="text-slate-600 hover:text-brand-600 font-medium px-3 py-2">
                            <i class="fas fa-cog mr-1"></i> Admin Panel
                        </a>
                        <a href="<?php echo BASE_URL; ?>/admin/logout.php" class="text-red-500 hover:text-red-700 font-medium px-3 py-2">
                            Logout
                        </a>
                    <?php else: ?>
                        <a href="<?php echo BASE_URL; ?>/login.php" class="text-slate-600 hover:text-brand-600 font-medium px-4 py-2 transition-colors">
                            Login
                        </a>
                        <a href="<?php echo BASE_URL; ?>/register.php" class="bg-brand-600 text-white px-5 py-2.5 rounded-full text-sm font-medium hover:bg-brand-700 shadow-lg shadow-brand-500/30 hover:-translate-y-0.5 transition-all">
                            Register Now
                        </a>
                        <a href="<?php echo BASE_URL; ?>/admin/" class="ml-2 text-slate-400 hover:text-slate-600 text-sm">
                            <i class="fas fa-lock"></i>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Mobile Menu Button -->
                <div class="flex items-center md:hidden">
                    <button id="mobile-menu-btn" class="p-2 rounded-md text-slate-600 hover:bg-slate-100 focus:outline-none">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu Overlay -->
        <div id="mobile-menu" class="fixed inset-0 z-50 bg-slate-900/50 backdrop-blur-sm hidden opacity-0 transition-opacity duration-300">
            <!-- Drawer -->
            <div class="fixed inset-y-0 right-0 w-64 bg-white shadow-2xl transform translate-x-full transition-transform duration-300 ease-out flex flex-col" id="mobile-drawer">
                <div class="p-4 border-b border-gray-100 flex justify-between items-center">
                    <span class="font-bold text-lg text-slate-800">Menu</span>
                    <button id="close-menu-btn" class="p-2 rounded-full hover:bg-slate-100 text-slate-500">
                        <i class="fas fa-times text-lg"></i>
                    </button>
                </div>
                
                <div class="p-4 space-y-4">
                    <?php 
                    // Session Status
                    $isTenant = isTenantLoggedIn();
                    $isAdmin = isAdminLoggedIn();
                    ?>

                    <?php if ($isTenant): ?>
                        <div class="px-3 py-2 mb-2 bg-brand-50 rounded-lg">
                            <p class="text-xs font-semibold text-brand-600 uppercase tracking-wider">Logged In As</p>
                            <p class="font-bold text-slate-800 truncate"><?php echo $_SESSION['tenant_name'] ?? 'Tenant'; ?></p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>/dashboard.php" class="flex items-center px-3 py-3 rounded-lg text-slate-700 hover:bg-brand-50 hover:text-brand-600 transition-colors">
                            <i class="fas fa-columns w-8 text-center"></i> Dashboard
                        </a>
                        <div class="border-t border-gray-100 my-4"></div>
                        <a href="<?php echo BASE_URL; ?>/logout.php" class="flex items-center px-3 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt w-8 text-center"></i> Logout
                        </a>
                    
                    <?php elseif ($isAdmin): ?>
                         <div class="px-3 py-2 mb-2 bg-slate-100 rounded-lg">
                            <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Admin Account</p>
                        </div>
                        <a href="<?php echo BASE_URL; ?>/admin/dashboard.php" class="flex items-center px-3 py-3 rounded-lg text-slate-700 hover:bg-slate-100 transition-colors">
                            <i class="fas fa-cog w-8 text-center"></i> Dashboard
                        </a>
                        <a href="<?php echo BASE_URL; ?>/admin/logout.php" class="flex items-center px-3 py-3 rounded-lg text-red-600 hover:bg-red-50 transition-colors">
                            <i class="fas fa-sign-out-alt w-8 text-center"></i> Logout
                        </a>
                    
                    <?php else: ?>
                        <!-- Visitor Menu (Default) -->
                        <a href="<?php echo BASE_URL; ?>/" class="flex items-center px-3 py-3 rounded-lg text-slate-700 hover:bg-slate-50">
                            <span class="w-8 text-center"><i class="fas fa-home text-gray-400"></i></span>
                            <span class="font-medium">Home</span>
                        </a>
                        
                        <a href="<?php echo BASE_URL; ?>/login.php" class="flex items-center px-3 py-3 rounded-lg text-slate-700 hover:bg-slate-50">
                            <span class="w-8 text-center"><i class="fas fa-sign-in-alt text-gray-400"></i></span>
                            <span class="font-medium">Tenant Login</span>
                        </a>
                        
                        <a href="<?php echo BASE_URL; ?>/register.php" class="block mt-6 px-4 py-3 rounded-lg bg-brand-600 text-white text-center font-bold shadow-md active:scale-95 transition-transform">
                            Register New Account
                        </a>
                        
                        <div class="mt-8 pt-6 border-t border-gray-100">
                            <p class="text-xs text-center text-gray-400 mb-2 uppercase tracking-wide">Staff Access</p>
                            <a href="<?php echo BASE_URL; ?>/admin/" class="block text-center px-4 py-2 text-slate-500 hover:text-slate-800 text-sm font-medium hover:bg-gray-50 rounded-md transition-colors">
                                <i class="fas fa-lock mr-2"></i> Admin Login
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <script>
        const btn = document.getElementById('mobile-menu-btn');
        const closeBtn = document.getElementById('close-menu-btn');
        const menu = document.getElementById('mobile-menu');
        const drawer = document.getElementById('mobile-drawer');

        function openMenu() {
            menu.classList.remove('hidden');
            setTimeout(() => {
                menu.classList.remove('opacity-0');
                drawer.classList.remove('translate-x-full');
            }, 10);
        }

        function closeMenu() {
            menu.classList.add('opacity-0');
            drawer.classList.add('translate-x-full');
            setTimeout(() => {
                menu.classList.add('hidden');
            }, 300);
        }

        if(btn) btn.addEventListener('click', openMenu);
        if(closeBtn) closeBtn.addEventListener('click', closeMenu);
        if(menu) menu.addEventListener('click', (e) => {
            if(e.target === menu) closeMenu();
        });
    </script>

    <?php if ($flash): ?>
    <div class="max-w-7xl mx-auto px-4 mt-4">
        <div class="p-4 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
            <?php echo htmlspecialchars($flash['message']); ?>
        </div>
    </div>
    <?php endif; ?>

    <main class="max-w-7xl mx-auto px-4 py-8">

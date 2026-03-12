<?php
require_once __DIR__ . '/../includes/config.php';

if (!isAdminLoggedIn()) {
    redirect('index.php');
}

$settings = getSettings();
$flash = getFlash();
$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Admin - <?php echo htmlspecialchars($settings['hostel_name']); ?></title>
    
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
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        body { -webkit-tap-highlight-color: transparent; }
        .sidebar-link { transition: all 0.2s; }
        .sidebar-link:hover, .sidebar-link.active {
            background: rgba(255,255,255,0.1);
            border-left: 4px solid #fbbf24;
        }
        /* Mobile Sidebar Transitions */
        .sidebar-overlay { transition: opacity 0.3s; opacity: 0; pointer-events: none; }
        .sidebar-overlay.open { opacity: 1; pointer-events: auto; }
        .sidebar { transition: transform 0.3s ease-in-out; transform: translateX(-100%); }
        .sidebar.open { transform: translateX(0); }
        @media (min-width: 1024px) {
            .sidebar { transform: translateX(0); }
        }
    </style>
</head>
<body class="bg-gray-50 font-sans text-slate-800">
    <div class="flex h-screen overflow-hidden">
        <!-- Mobile Sidebar Overlay -->
        <div id="sidebar-overlay" class="fixed inset-0 z-20 bg-black/50 lg:hidden sidebar-overlay" onclick="toggleSidebar()"></div>

        <!-- Sidebar -->
        <aside id="sidebar" class="fixed inset-y-0 left-0 z-30 w-64 bg-slate-900 text-white lg:static lg:translate-x-0 sidebar flex flex-col">
            <div class="flex items-center justify-between p-6 border-b border-slate-700">
                <div>
                    <h1 class="text-xl font-bold flex items-center gap-2">
                        <span class="w-8 h-8 bg-brand-600 rounded flex items-center justify-center text-sm">
                            <i class="fas fa-cog"></i>
                        </span>
                        Admin
                    </h1>
                    <p class="text-slate-400 text-xs mt-1 truncate max-w-[150px]"><?php echo htmlspecialchars($settings['hostel_name']); ?></p>
                </div>
                <button class="lg:hidden text-slate-400 hover:text-white" onclick="toggleSidebar()">
                    <i class="fas fa-times text-xl"></i>
                </button>
            </div>
            
            <nav class="flex-1 overflow-y-auto py-4">
                <a href="dashboard.php" class="sidebar-link flex items-center px-6 py-3 mb-1 <?php echo $currentPage === 'dashboard.php' ? 'active' : 'text-slate-300 hover:text-white'; ?>">
                    <i class="fas fa-home w-6 text-center"></i>
                    <span class="ml-2">Dashboard</span>
                </a>
                <a href="tenants.php" class="sidebar-link flex items-center px-6 py-3 mb-1 <?php echo $currentPage === 'tenants.php' ? 'active' : 'text-slate-300 hover:text-white'; ?>">
                    <i class="fas fa-users w-6 text-center"></i>
                    <span class="ml-2">Tenants</span>
                </a>
                <a href="payments.php" class="sidebar-link flex items-center px-6 py-3 mb-1 <?php echo $currentPage === 'payments.php' ? 'active' : 'text-slate-300 hover:text-white'; ?>">
                    <i class="fas fa-money-bill w-6 text-center"></i>
                    <span class="ml-2">Payments</span>
                </a>
                <a href="rooms.php" class="sidebar-link flex items-center px-6 py-3 mb-1 <?php echo $currentPage === 'rooms.php' ? 'active' : 'text-slate-300 hover:text-white'; ?>">
                    <i class="fas fa-door-open w-6 text-center"></i>
                    <span class="ml-2">Rooms</span>
                </a>
                <a href="settings.php" class="sidebar-link flex items-center px-6 py-3 mb-1 <?php echo $currentPage === 'settings.php' ? 'active' : 'text-slate-300 hover:text-white'; ?>">
                    <i class="fas fa-cogs w-6 text-center"></i>
                    <span class="ml-2">Settings</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-slate-700 bg-slate-800">
                <a href="<?php echo BASE_URL; ?>/" class="flex items-center text-slate-300 hover:text-white mb-3 text-sm transition-colors">
                    <i class="fas fa-external-link-alt w-6 text-center"></i>
                    <span class="ml-2">View Website</span>
                </a>
                <a href="logout.php" class="flex items-center text-red-400 hover:text-red-300 text-sm transition-colors">
                    <i class="fas fa-sign-out-alt w-6 text-center"></i>
                    <span class="ml-2">Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content Wrapper -->
        <div class="flex-1 flex flex-col min-w-0 overflow-hidden">
            <!-- Mobile Header -->
            <header class="bg-white shadow-sm lg:hidden flex items-center justify-between p-4 z-10 relative">
                <button onclick="toggleSidebar()" class="text-slate-600 focus:outline-none">
                    <i class="fas fa-bars text-xl"></i>
                </button>
                <span class="font-bold text-slate-800">Admin Panel</span>
                <div class="w-6"></div> <!-- Spacer for centering -->
            </header>

            <!-- Main Scrollable Area -->
            <main class="flex-1 overflow-y-auto p-4 md:p-8">
                <?php if ($flash): ?>
                <div class="mb-6 p-4 rounded-lg flex items-center gap-3 <?php echo $flash['type'] === 'success' ? 'bg-green-50 text-green-700 border border-green-200' : 'bg-red-50 text-red-700 border border-red-200'; ?>">
                    <i class="fas <?php echo $flash['type'] === 'success' ? 'fa-check-circle' : 'fa-exclamation-circle'; ?>"></i>
                    <?php echo htmlspecialchars($flash['message']); ?>
                </div>
                <?php endif; ?>

            <script>
                function toggleSidebar() {
                    document.getElementById('sidebar').classList.toggle('open');
                    document.getElementById('sidebar-overlay').classList.toggle('open');
                }
            </script>
            <?php if ($flash): ?>
            <div class="mb-6 p-4 rounded-lg <?php echo $flash['type'] === 'success' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo htmlspecialchars($flash['message']); ?>
            </div>
            <?php endif; ?>

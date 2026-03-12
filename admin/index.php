<?php
require_once '../includes/config.php';
$settings = getSettings();

$error = '';

if (isAdminLoggedIn()) {
    redirect('dashboard.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    
    if ($password === $settings['admin_password']) {
        $_SESSION['admin_logged_in'] = true;
        redirect('dashboard.php');
    } else {
        $error = "Invalid password";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - <?php echo htmlspecialchars($settings['hostel_name']); ?></title>
    
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                fontFamily: {
                    sans: ['Inter', 'sans-serif'],
                },
                extend: {
                    colors: {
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
</head>
<body class="bg-slate-900 min-h-screen flex items-center justify-center p-4">
    
    <div class="max-w-md w-full">
        <!-- Logo/Icon -->
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-slate-800 rounded-2xl flex items-center justify-center mx-auto mb-4 border border-slate-700 shadow-2xl">
                <i class="fas fa-shield-alt text-4xl text-blue-500"></i>
            </div>
            <h1 class="text-3xl font-bold text-white tracking-tight">Admin Access</h1>
            <p class="text-slate-400 mt-2">Enter your security credential to continue</p>
        </div>

        <div class="bg-white rounded-2xl p-8 shadow-2xl relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-blue-500 to-cyan-400"></div>

            <?php if ($error): ?>
            <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded flex items-center">
                <i class="fas fa-lock text-red-500 mr-3"></i>
                <p class="text-sm text-red-700 font-medium"><?php echo htmlspecialchars($error); ?></p>
            </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Password</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-key text-slate-400"></i>
                        </div>
                        <input type="password" name="password" required 
                            class="pl-10 w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-shadow text-slate-800 placeholder-slate-400"
                            placeholder="••••••••">
                    </div>
                </div>

                <button type="submit" class="w-full bg-slate-900 hover:bg-slate-800 text-white font-bold py-3.5 rounded-xl transition-all transform hover:-translate-y-0.5 shadow-lg">
                    Authenticate
                </button>
            </form>

            <div class="mt-8 pt-6 border-t border-slate-100 text-center">
                <a href="<?php echo BASE_URL; ?>/" class="text-sm text-slate-500 hover:text-slate-700 flex items-center justify-center gap-2 transition-colors">
                    <i class="fas fa-arrow-left"></i> Return to Site
                </a>
            </div>
        </div>
        
        <p class="text-center text-slate-600 text-xs mt-8 opacity-50">
            Authorized Personnel Only • <?php echo htmlspecialchars($settings['hostel_name']); ?>
        </p>
    </div>

</body>
</html>
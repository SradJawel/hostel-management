<?php
require_once 'includes/config.php';
$pdo = getDB();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');

    if (empty($email) || empty($phone)) {
        $error = "Please enter both email and phone number";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM tenants WHERE email = ? AND phone = ?");
        $stmt->execute([$email, $phone]);
        $tenant = $stmt->fetch();

        if ($tenant) {
            if ($tenant['status'] === 'approved') {
                $_SESSION['tenant_id'] = $tenant['id'];
                $_SESSION['tenant_name'] = $tenant['full_name'];
                redirect('dashboard.php');
            } elseif ($tenant['status'] === 'pending') {
                $error = "Your registration is pending approval.";
            } else {
                $error = "Your registration was rejected. Please contact admin.";
            }
        } else {
            $error = "Invalid email or phone number.";
        }
    }
}

include 'includes/header.php';
?>

<div class="min-h-[80vh] flex items-center justify-center -mt-8">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
            <!-- Header -->
            <div class="bg-brand-600 px-8 py-10 text-center relative overflow-hidden">
                <div class="absolute inset-0 bg-brand-700 opacity-50 pattern-grid-lg"></div>
                <div class="relative z-10">
                    <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 text-white text-3xl shadow-lg">
                        <i class="fas fa-user-circle"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-white">Welcome Back!</h2>
                    <p class="text-brand-100 mt-2 text-sm">Enter your details to access your dashboard</p>
                </div>
            </div>

            <!-- Form -->
            <div class="p-8">
                <?php if ($error): ?>
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded-md flex items-start">
                    <i class="fas fa-exclamation-circle text-red-500 mt-1 mr-3"></i>
                    <p class="text-sm text-red-700 font-medium"><?php echo htmlspecialchars($error); ?></p>
                </div>
                <?php endif; ?>

                <form method="POST" class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-envelope text-slate-400"></i>
                            </div>
                            <input type="email" name="email" required 
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                class="pl-10 w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow outline-none text-slate-800 placeholder-slate-400"
                                placeholder="name@example.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <i class="fas fa-phone text-slate-400"></i>
                            </div>
                            <input type="tel" name="phone" required 
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                class="pl-10 w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 transition-shadow outline-none text-slate-800 placeholder-slate-400"
                                placeholder="08012345678">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-3.5 rounded-xl shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-0.5 active:translate-y-0">
                        Sign In to Dashboard
                    </button>
                </form>

                <div class="mt-8 text-center border-t border-slate-100 pt-6">
                    <p class="text-slate-500 text-sm">New here?</p>
                    <a href="<?php echo BASE_URL; ?>/register.php" class="inline-block mt-2 text-brand-600 hover:text-brand-700 font-bold hover:underline transition-colors">
                        Register for a Room
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Admin Link -->
        <div class="text-center mt-6">
            <a href="<?php echo BASE_URL; ?>/admin/" class="text-xs text-slate-400 hover:text-slate-600 transition-colors">
                <i class="fas fa-lock mr-1"></i> Admin Access
            </a>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

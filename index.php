<?php
require_once 'includes/config.php';
$settings = getSettings();
$pdo = getDB();

try {
    $stmt = $pdo->query("SELECT * FROM rooms ORDER BY room_number");
    $rooms = $stmt->fetchAll();
} catch (PDOException $e) {
    $rooms = [];
}

$availableCount = 0;
foreach ($rooms as $room) {
    if (isset($room['is_available']) && $room['is_available']) $availableCount++;
}

include 'includes/header.php';
?>

<div class="flex-grow">
    <!-- Hero Section -->
    <section class="bg-brand-50 border-b border-brand-100 py-16 md:py-24 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
        <div class="absolute inset-0 z-0 opacity-10">
            <div class="absolute -right-20 -top-20 w-96 h-96 bg-brand-500 rounded-full blur-3xl"></div>
            <div class="absolute left-0 bottom-0 w-64 h-64 bg-blue-500 rounded-full blur-3xl"></div>
        </div>
        
        <div class="max-w-4xl mx-auto text-center relative z-10">
            <span class="inline-block py-1 px-3 rounded-full bg-brand-100 text-brand-700 text-sm font-semibold mb-4 border border-brand-200">
                ✨ Now Accepting New Students
            </span>
            <h1 class="text-4xl md:text-6xl font-extrabold text-slate-900 tracking-tight mb-6 leading-tight">
                Welcome to <span class="text-brand-600"><?php echo htmlspecialchars($settings['hostel_name']); ?></span>
            </h1>
            <p class="text-xl md:text-2xl text-slate-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                A peaceful, secure, and Muslim-friendly environment designed for your academic success and spiritual growth.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="<?php echo BASE_URL; ?>/register.php" class="px-8 py-4 bg-brand-600 text-white rounded-xl text-lg font-semibold hover:bg-brand-700 hover:shadow-lg shadow-brand-500/30 transition-all transform hover:-translate-y-1">
                    Register for a Room
                </a>
                <a href="#rooms" class="px-8 py-4 bg-white text-slate-700 border border-slate-200 rounded-xl text-lg font-semibold hover:bg-slate-50 hover:border-slate-300 transition-all">
                    View Availability
                </a>
            </div>
        </div>
    </section>

    <!-- Stats & Features -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white rounded-2xl p-6 shadow-card border border-slate-100">
                <div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center text-blue-600 text-xl mb-4">
                    <i class="fas fa-door-open"></i>
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <p class="text-slate-500 text-sm font-medium">Total Rooms</p>
                        <h3 class="text-3xl font-bold text-slate-800">8 Rooms</h3>
                    </div>
                    <div class="text-right">
                        <span class="text-green-600 font-bold text-lg"><?php echo $availableCount; ?></span>
                        <span class="text-slate-400 text-sm block">Available</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-card border border-slate-100">
                <div class="w-12 h-12 bg-brand-100 rounded-xl flex items-center justify-center text-brand-600 text-xl mb-4">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-medium">Monthly Plan</p>
                    <h3 class="text-3xl font-bold text-slate-800"><?php echo formatMoney($settings['monthly_rate']); ?></h3>
                    <p class="text-slate-400 text-sm">per room / month</p>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-6 shadow-card border border-slate-100">
                <div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center text-purple-600 text-xl mb-4">
                    <i class="fas fa-calendar-alt"></i>
                </div>
                <div>
                    <p class="text-slate-500 text-sm font-medium">Weekly Plan</p>
                    <h3 class="text-3xl font-bold text-slate-800"><?php echo formatMoney($settings['weekly_rate']); ?></h3>
                    <p class="text-slate-400 text-sm">per room / week</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Features Grid -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl font-bold text-slate-900 mb-4">Why Choose Us?</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">We provide more than just a room; we provide a community and an environment that supports your lifestyle.</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
                    <div class="w-16 h-16 bg-brand-100 rounded-full flex items-center justify-center mx-auto mb-6 text-brand-600 text-2xl">
                        <i class="fas fa-mosque"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Muslim-Friendly</h3>
                    <p class="text-slate-600">A peaceful environment that respects and supports Islamic values and practices.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-6 text-blue-600 text-2xl">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Safe & Secure</h3>
                    <p class="text-slate-600">Your safety is our priority. We maintain a secure environment for all residents.</p>
                </div>
                <div class="text-center p-6 rounded-2xl bg-slate-50 hover:bg-slate-100 transition-colors">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-6 text-yellow-600 text-2xl">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h3 class="text-xl font-bold text-slate-800 mb-3">Reliable Utilities</h3>
                    <p class="text-slate-600">Enjoy consistent access to essential utilities like water and electricity.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Rooms Availability -->
    <section id="rooms" class="py-20 bg-slate-50 border-t border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-center mb-12">
                <div>
                    <h2 class="text-3xl font-bold text-slate-900 mb-2">Room Availability</h2>
                    <p class="text-slate-600">Check live status of our rooms</p>
                </div>
                <div class="flex gap-4 mt-4 md:mt-0">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-brand-500 rounded-full"></div>
                        <span class="text-sm text-slate-600">Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 bg-red-500 rounded-full"></div>
                        <span class="text-sm text-slate-600">Occupied</span>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-8 gap-4">
                <?php foreach ($rooms as $room): ?>
                    <div class="group relative aspect-square rounded-2xl flex flex-col items-center justify-center transition-all duration-300 <?php echo $room['is_available'] ? 'bg-white border-2 border-brand-200 hover:border-brand-500 hover:shadow-lg' : 'bg-slate-100 border-2 border-slate-200 cursor-not-allowed opacity-75'; ?>">
                        <span class="text-2xl mb-2"><?php echo $room['is_available'] ? '🚪' : '🔒'; ?></span>
                        <span class="font-bold text-lg text-slate-700">Room <?php echo $room['room_number']; ?></span>
                        <?php if($room['is_available']): ?>
                            <span class="absolute bottom-2 text-xs font-medium text-brand-600 bg-brand-50 px-2 py-0.5 rounded-full">Free</span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-20 bg-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <div class="bg-brand-600 rounded-3xl p-10 md:p-16 shadow-2xl relative overflow-hidden">
                <div class="absolute inset-0 bg-brand-700 opacity-50 pattern-grid-lg"></div>
                <div class="relative z-10">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-6">Ready to secure your spot?</h2>
                    <p class="text-brand-100 text-lg mb-8 max-w-xl mx-auto">Don't wait until all rooms are taken. Register today and join our community.</p>
                    <div class="flex flex-col sm:flex-row justify-center gap-4">
                        <a href="<?php echo BASE_URL; ?>/register.php" class="px-8 py-3 bg-white text-brand-600 rounded-xl font-bold hover:bg-brand-50 transition-colors">
                            Register Now
                        </a>
                        <a href="tel:<?php echo $settings['hostel_phone']; ?>" class="px-8 py-3 bg-brand-700 text-white border border-brand-500 rounded-xl font-bold hover:bg-brand-800 transition-colors flex items-center justify-center gap-2">
                            <i class="fas fa-phone"></i> <?php echo $settings['hostel_phone']; ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include 'includes/footer.php'; ?>
<?php
require_once 'header.php';
$pdo = getDB();

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section = $_POST['section'] ?? '';

    if ($section === 'general') {
        $stmt = $pdo->prepare("UPDATE settings SET hostel_name = ?, hostel_address = ?, hostel_phone = ?, hostel_email = ? WHERE id = 1");
        $stmt->execute([
            $_POST['hostel_name'],
            $_POST['hostel_address'],
            $_POST['hostel_phone'],
            $_POST['hostel_email']
        ]);
        setFlash('success', 'General settings updated');
    }

    if ($section === 'pricing') {
        $stmt = $pdo->prepare("UPDATE settings SET monthly_rate = ?, weekly_rate = ? WHERE id = 1");
        $stmt->execute([
            $_POST['monthly_rate'],
            $_POST['weekly_rate']
        ]);
        setFlash('success', 'Pricing updated');
    }

    if ($section === 'payment') {
        $stmt = $pdo->prepare("UPDATE settings SET paystack_public_key = ?, paystack_secret_key = ? WHERE id = 1");
        $stmt->execute([
            $_POST['paystack_public_key'],
            $_POST['paystack_secret_key']
        ]);
        setFlash('success', 'Payment settings updated');
    }

    if ($section === 'password') {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            $stmt = $pdo->prepare("UPDATE settings SET admin_password = ? WHERE id = 1");
            $stmt->execute([$_POST['new_password']]);
            setFlash('success', 'Password updated');
        } else {
            setFlash('error', 'Passwords do not match');
        }
    }

    redirect('settings.php');
}

// Refresh settings
$settings = getSettings();
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">
    <i class="fas fa-cogs mr-2"></i>Settings
</h1>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- General Settings -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-building text-blue-500 mr-2"></i>General Settings
        </h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="section" value="general">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Hostel Name</label>
                <input type="text" name="hostel_name" required 
                    value="<?php echo htmlspecialchars($settings['hostel_name']); ?>"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="hostel_address" rows="2" 
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500"><?php echo htmlspecialchars($settings['hostel_address']); ?></textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="tel" name="hostel_phone" 
                    value="<?php echo htmlspecialchars($settings['hostel_phone']); ?>"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                <input type="email" name="hostel_email" 
                    value="<?php echo htmlspecialchars($settings['hostel_email']); ?>"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2 rounded-lg">
                Save Changes
            </button>
        </form>
    </div>

    <!-- Pricing Settings -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-tags text-green-500 mr-2"></i>Pricing
        </h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="section" value="pricing">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Monthly Rate (₦)</label>
                <input type="number" name="monthly_rate" required 
                    value="<?php echo $settings['monthly_rate']; ?>"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Weekly Rate (₦)</label>
                <input type="number" name="weekly_rate" required 
                    value="<?php echo $settings['weekly_rate']; ?>"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg">
                Update Pricing
            </button>
        </form>
    </div>

    <!-- Payment Settings -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-credit-card text-purple-500 mr-2"></i>Paystack Integration
        </h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="section" value="payment">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Public Key</label>
                <input type="text" name="paystack_public_key" 
                    value="<?php echo htmlspecialchars($settings['paystack_public_key']); ?>"
                    placeholder="pk_live_xxxxxxxx or pk_test_xxxxxxxx"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Secret Key</label>
                <input type="password" name="paystack_secret_key" 
                    value="<?php echo htmlspecialchars($settings['paystack_secret_key']); ?>"
                    placeholder="sk_live_xxxxxxxx or sk_test_xxxxxxxx"
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <p class="text-sm text-gray-500">
                Get your API keys from <a href="https://dashboard.paystack.com/#/settings/developers" target="_blank" class="text-blue-500 hover:underline">Paystack Dashboard</a>
            </p>

            <button type="submit" class="w-full bg-purple-500 hover:bg-purple-600 text-white py-2 rounded-lg">
                Save Payment Settings
            </button>
        </form>
    </div>

    <!-- Password Settings -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-lock text-red-500 mr-2"></i>Change Admin Password
        </h2>
        <form method="POST" class="space-y-4">
            <input type="hidden" name="section" value="password">
            
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">New Password</label>
                <input type="password" name="new_password" required 
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Confirm Password</label>
                <input type="password" name="confirm_password" required 
                    class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-blue-500">
            </div>

            <button type="submit" class="w-full bg-red-500 hover:bg-red-600 text-white py-2 rounded-lg">
                Update Password
            </button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>

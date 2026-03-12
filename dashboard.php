<?php
require_once 'includes/config.php';

if (!isTenantLoggedIn()) {
    redirect('login.php');
}

$pdo = getDB();
$settings = getSettings();

// Get tenant info
$stmt = $pdo->prepare("SELECT * FROM tenants WHERE id = ?");
$stmt->execute([$_SESSION['tenant_id']]);
$tenant = $stmt->fetch();

if (!$tenant) {
    redirect('logout.php');
}

// Get tenant's rooms
$roomIds = explode(',', $tenant['room_ids']);
$placeholders = implode(',', array_fill(0, count($roomIds), '?'));
$stmt = $pdo->prepare("SELECT * FROM rooms WHERE id IN ($placeholders)");
$stmt->execute($roomIds);
$rooms = $stmt->fetchAll();

// Get payments
$stmt = $pdo->prepare("SELECT * FROM payments WHERE tenant_id = ? ORDER BY due_date DESC");
$stmt->execute([$_SESSION['tenant_id']]);
$payments = $stmt->fetchAll();

// Calculate totals
$totalDue = 0;
$totalPaid = 0;
foreach ($payments as $payment) {
    if ($payment['status'] === 'pending' || $payment['status'] === 'overdue') {
        $totalDue += $payment['amount'];
    } else {
        $totalPaid += $payment['amount'];
    }
}

// Handle Paystack payment callback
if (isset($_GET['payment_success']) && isset($_GET['reference'])) {
    $reference = $_GET['reference'];
    
    // Verify with Paystack
    if (!empty($settings['paystack_secret_key'])) {
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => "https://api.paystack.co/transaction/verify/" . $reference,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER => [
                "Authorization: Bearer " . $settings['paystack_secret_key'],
            ],
        ]);
        $response = curl_exec($curl);
        curl_close($curl);
        
        $result = json_decode($response, true);
        
        if ($result && $result['status'] && $result['data']['status'] === 'success') {
            // Mark payment as paid
            $paymentId = $_GET['payment_id'] ?? 0;
            $stmt = $pdo->prepare("UPDATE payments SET status = 'paid', paid_date = CURDATE(), payment_reference = ?, payment_method = 'paystack' WHERE id = ? AND tenant_id = ?");
            $stmt->execute([$reference, $paymentId, $_SESSION['tenant_id']]);
            setFlash('success', 'Payment successful! Thank you.');
        }
    }
    redirect('dashboard.php');
}

include 'includes/header.php';
?>

<script src="https://js.paystack.co/v1/inline.js"></script>

<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">
                Welcome back, <?php echo htmlspecialchars($tenant['full_name']); ?>
            </h1>
            <p class="text-slate-500">Here's what's happening with your room today.</p>
        </div>
        <div class="px-4 py-2 bg-brand-50 text-brand-700 rounded-lg text-sm font-semibold border border-brand-100">
            Current Plan: <span class="uppercase"><?php echo htmlspecialchars($tenant['payment_plan']); ?></span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Rooms Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-slate-500 text-sm font-medium mb-1">My Rooms</p>
                <h3 class="text-3xl font-bold text-slate-800"><?php echo count($rooms); ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 text-slate-100 text-6xl">
                <i class="fas fa-door-open"></i>
            </div>
        </div>

        <!-- Amount Due Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-slate-500 text-sm font-medium mb-1">Total Due</p>
                <h3 class="text-3xl font-bold text-red-600"><?php echo formatMoney($totalDue); ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 text-red-50 text-6xl">
                <i class="fas fa-exclamation-circle"></i>
            </div>
        </div>

        <!-- Paid Card -->
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-slate-100 relative overflow-hidden">
            <div class="relative z-10">
                <p class="text-slate-500 text-sm font-medium mb-1">Total Paid</p>
                <h3 class="text-3xl font-bold text-emerald-600"><?php echo formatMoney($totalPaid); ?></h3>
            </div>
            <div class="absolute right-4 bottom-4 text-emerald-50 text-6xl">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
    </div>

    <!-- Active Rooms -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-key text-brand-500"></i> My Active Rooms
            </h2>
        </div>
        <div class="p-6">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <?php foreach ($rooms as $room): ?>
                <div class="group relative bg-white border-2 border-slate-200 rounded-xl p-4 text-center hover:border-brand-500 hover:shadow-md transition-all">
                    <div class="text-3xl mb-2 group-hover:scale-110 transition-transform">🚪</div>
                    <div class="font-bold text-lg text-slate-700">Room <?php echo $room['room_number']; ?></div>
                    <div class="text-xs text-slate-400 mt-1">Active Tenant</div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Payments Section -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50/50 flex justify-between items-center">
            <h2 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-file-invoice-dollar text-brand-500"></i> Payment History
            </h2>
        </div>

        <?php if (empty($payments)): ?>
        <div class="text-center py-12">
            <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-4 text-slate-400 text-2xl">
                <i class="fas fa-receipt"></i>
            </div>
            <h3 class="text-lg font-medium text-slate-900">No Payments Yet</h3>
            <p class="text-slate-500">When your rent is due, it will appear here.</p>
        </div>
        <?php else: ?>
        
        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-slate-500 text-xs uppercase font-semibold">
                    <tr>
                        <th class="px-6 py-4">Due Date</th>
                        <th class="px-6 py-4">Description</th>
                        <th class="px-6 py-4">Amount</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($payments as $payment): ?>
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4 text-slate-600 font-medium">
                            <?php echo date('M d, Y', strtotime($payment['due_date'])); ?>
                        </td>
                        <td class="px-6 py-4">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-800">
                                <?php echo ucfirst($payment['payment_type']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800">
                            <?php echo formatMoney($payment['amount']); ?>
                        </td>
                        <td class="px-6 py-4">
                            <?php 
                            $statusConfig = [
                                'paid' => ['bg' => 'bg-emerald-100', 'text' => 'text-emerald-700', 'icon' => 'fa-check'],
                                'pending' => ['bg' => 'bg-amber-100', 'text' => 'text-amber-700', 'icon' => 'fa-clock'],
                                'overdue' => ['bg' => 'bg-red-100', 'text' => 'text-red-700', 'icon' => 'fa-exclamation-triangle']
                            ];
                            $config = $statusConfig[$payment['status']] ?? $statusConfig['pending'];
                            ?>
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold <?php echo $config['bg'] . ' ' . $config['text']; ?>">
                                <i class="fas <?php echo $config['icon']; ?>"></i>
                                <?php echo ucfirst($payment['status']); ?>
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <?php if ($payment['status'] !== 'paid' && !empty($settings['paystack_public_key'])): ?>
                            <button onclick="payWithPaystack(<?php echo $payment['id']; ?>, <?php echo $payment['amount']; ?>)" 
                                class="inline-flex items-center gap-2 px-4 py-2 bg-brand-600 text-white rounded-lg text-sm font-semibold hover:bg-brand-700 transition-colors shadow-sm shadow-brand-500/30">
                                <i class="fas fa-credit-card"></i> Pay Now
                            </button>
                            <?php elseif ($payment['status'] === 'paid'): ?>
                            <span class="text-emerald-600 font-medium text-sm">
                                <i class="fas fa-check-double mr-1"></i> Paid
                            </span>
                            <?php else: ?>
                            <span class="text-slate-400 text-sm italic">Contact Admin</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Cards -->
        <div class="md:hidden p-4 space-y-4">
            <?php foreach ($payments as $payment): ?>
            <div class="bg-white rounded-xl border border-slate-200 p-4 shadow-sm">
                <div class="flex justify-between items-start mb-3">
                    <div>
                        <p class="text-xs text-slate-500 uppercase font-bold tracking-wider mb-1">Amount Due</p>
                        <p class="text-xl font-bold text-slate-900"><?php echo formatMoney($payment['amount']); ?></p>
                    </div>
                    <?php 
                    $config = $statusConfig[$payment['status']] ?? $statusConfig['pending'];
                    ?>
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg text-xs font-bold <?php echo $config['bg'] . ' ' . $config['text']; ?>">
                        <?php echo ucfirst($payment['status']); ?>
                    </span>
                </div>
                
                <div class="grid grid-cols-2 gap-4 mb-4 text-sm">
                    <div>
                        <span class="text-slate-400 text-xs block mb-1">Due Date</span>
                        <span class="font-medium text-slate-700"><?php echo date('M d, Y', strtotime($payment['due_date'])); ?></span>
                    </div>
                    <div>
                        <span class="text-slate-400 text-xs block mb-1">Type</span>
                        <span class="font-medium text-slate-700"><?php echo ucfirst($payment['payment_type']); ?></span>
                    </div>
                </div>

                <?php if ($payment['status'] !== 'paid' && !empty($settings['paystack_public_key'])): ?>
                <button onclick="payWithPaystack(<?php echo $payment['id']; ?>, <?php echo $payment['amount']; ?>)" 
                    class="w-full flex justify-center items-center gap-2 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 transition-colors shadow-lg shadow-brand-500/20 active:scale-95">
                    <i class="fas fa-lock"></i> Pay Securely
                </button>
                <?php elseif ($payment['status'] === 'paid'): ?>
                <div class="w-full py-3 bg-emerald-50 text-emerald-700 rounded-xl text-center font-bold border border-emerald-100">
                    <i class="fas fa-check-circle mr-1"></i> Payment Complete
                </div>
                <?php else: ?>
                <div class="w-full py-3 bg-slate-100 text-slate-500 rounded-xl text-center font-medium">
                    Pay Cash to Admin
                </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<?php if (!empty($settings['paystack_public_key'])): ?>
<script>
function payWithPaystack(paymentId, amount) {
    const handler = PaystackPop.setup({
        key: '<?php echo $settings['paystack_public_key']; ?>',
        email: '<?php echo $tenant['email']; ?>',
        amount: amount * 100, // Paystack expects amount in kobo
        currency: 'NGN',
        ref: 'HOSTEL-' + paymentId + '-' + Date.now(),
        metadata: {
            custom_fields: [
                {
                    display_name: "Payment Type",
                    variable_name: "payment_type",
                    value: "Rent"
                }
            ]
        },
        callback: function(response) {
            window.location.href = 'dashboard.php?payment_success=1&reference=' + response.reference + '&payment_id=' + paymentId;
        },
        onClose: function() {
            alert('Payment window closed');
        }
    });
    handler.openIframe();
}
</script>
<?php endif; ?>

<?php include 'includes/footer.php'; ?>
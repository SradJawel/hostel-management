<?php
require_once 'header.php';
$pdo = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'mark_paid') {
        $paymentId = $_POST['payment_id'] ?? 0;
        $stmt = $pdo->prepare("UPDATE payments SET status = 'paid', paid_date = CURDATE(), payment_method = 'cash' WHERE id = ?");
        $stmt->execute([$paymentId]);
        setFlash('success', 'Payment marked as paid');
        redirect('payments.php');
    }

    if ($action === 'create_payment') {
        $tenantId = $_POST['tenant_id'] ?? 0;
        $amount = $_POST['amount'] ?? 0;
        $paymentType = $_POST['payment_type'] ?? 'monthly';
        $dueDate = $_POST['due_date'] ?? date('Y-m-d');

        $stmt = $pdo->prepare("INSERT INTO payments (tenant_id, amount, payment_type, status, due_date) VALUES (?, ?, ?, 'pending', ?)");
        $stmt->execute([$tenantId, $amount, $paymentType, $dueDate]);
        setFlash('success', 'Payment created');
        redirect('payments.php');
    }
}

// Update overdue payments
$pdo->query("UPDATE payments SET status = 'overdue' WHERE status = 'pending' AND due_date < CURDATE()");

// Get filter
$statusFilter = $_GET['status'] ?? 'all';

// Get payments
$sql = "SELECT p.*, t.full_name, t.room_ids FROM payments p JOIN tenants t ON p.tenant_id = t.id";
if ($statusFilter !== 'all') {
    $sql .= " WHERE p.status = ?";
    $stmt = $pdo->prepare($sql . " ORDER BY p.due_date DESC");
    $stmt->execute([$statusFilter]);
} else {
    $stmt = $pdo->query($sql . " ORDER BY p.due_date DESC");
}
$payments = $stmt->fetchAll();

// Get approved tenants for creating new payments
$tenants = $pdo->query("SELECT * FROM tenants WHERE status = 'approved'")->fetchAll();
?>

<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">
        <i class="fas fa-money-bill mr-2"></i>Payment Records
    </h1>
    <button onclick="document.getElementById('createModal').classList.remove('hidden')" 
        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg">
        <i class="fas fa-plus mr-2"></i>Create Payment
    </button>
</div>

<!-- Filter Tabs -->
<div class="flex gap-2 mb-6">
    <a href="payments.php" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'all' ? 'bg-blue-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        All
    </a>
    <a href="payments.php?status=pending" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Pending
    </a>
    <a href="payments.php?status=paid" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'paid' ? 'bg-green-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Paid
    </a>
    <a href="payments.php?status=overdue" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'overdue' ? 'bg-red-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Overdue
    </a>
</div>

<!-- Payments List -->
<?php if (empty($payments)): ?>
    <div class="bg-white rounded-xl shadow-lg p-12 text-center text-gray-500">
        <div class="text-4xl mb-4">💰</div>
        <p>No payments found</p>
    </div>
<?php else: ?>
    <!-- Desktop Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hidden md:block">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Tenant</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Room(s)</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Amount</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Type</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Due Date</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($payments as $payment): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 font-semibold"><?php echo htmlspecialchars($payment['full_name']); ?></td>
                    <td class="px-6 py-4"><?php echo $payment['room_ids']; ?></td>
                    <td class="px-6 py-4 font-bold"><?php echo formatMoney($payment['amount']); ?></td>
                    <td class="px-6 py-4"><?php echo ucfirst($payment['payment_type']); ?></td>
                    <td class="px-6 py-4"><?php echo date('M d, Y', strtotime($payment['due_date'])); ?></td>
                    <td class="px-6 py-4">
                        <?php 
                        $statusClass = [
                            'paid' => 'bg-green-100 text-green-800',
                            'pending' => 'bg-yellow-100 text-yellow-800',
                            'overdue' => 'bg-red-100 text-red-800'
                        ][$payment['status']];
                        ?>
                        <span class="px-3 py-1 rounded-full text-sm <?php echo $statusClass; ?>">
                            <?php echo ucfirst($payment['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <?php if ($payment['status'] !== 'paid'): ?>
                        <form method="POST" class="inline">
                            <input type="hidden" name="action" value="mark_paid">
                            <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded text-sm">
                                <i class="fas fa-check mr-1"></i>Mark Paid
                            </button>
                        </form>
                        <?php else: ?>
                        <span class="text-green-600 text-sm">
                            <i class="fas fa-check-circle"></i> 
                            <?php echo $payment['payment_method'] ? ucfirst($payment['payment_method']) : 'Paid'; ?>
                        </span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-4">
        <?php foreach ($payments as $payment): ?>
        <div class="bg-white rounded-xl shadow p-4 border border-gray-100">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($payment['full_name']); ?></h3>
                    <p class="text-xs text-gray-500">Room <?php echo $payment['room_ids']; ?></p>
                </div>
                <?php 
                $statusClass = [
                    'paid' => 'bg-green-100 text-green-800',
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'overdue' => 'bg-red-100 text-red-800'
                ][$payment['status']];
                ?>
                <span class="px-2 py-1 rounded-full text-xs font-semibold <?php echo $statusClass; ?>">
                    <?php echo ucfirst($payment['status']); ?>
                </span>
            </div>
            
            <div class="grid grid-cols-2 gap-2 text-sm text-gray-600 mb-4">
                <div>
                    <span class="block text-xs text-gray-400">Amount</span>
                    <span class="font-bold text-gray-800"><?php echo formatMoney($payment['amount']); ?></span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400">Due Date</span>
                    <span><?php echo date('M d, Y', strtotime($payment['due_date'])); ?></span>
                </div>
                <div>
                    <span class="block text-xs text-gray-400">Type</span>
                    <span><?php echo ucfirst($payment['payment_type']); ?></span>
                </div>
            </div>
            
            <div class="flex justify-end pt-3 border-t border-gray-100">
                <?php if ($payment['status'] !== 'paid'): ?>
                <form method="POST" class="w-full">
                    <input type="hidden" name="action" value="mark_paid">
                    <input type="hidden" name="payment_id" value="<?php echo $payment['id']; ?>">
                    <button type="submit" class="w-full py-2 bg-green-50 text-green-600 bg-green-50 hover:bg-green-100 rounded-lg text-sm font-medium transition-colors">
                        Mark as Paid
                    </button>
                </form>
                <?php else: ?>
                <span class="w-full text-center py-2 text-green-600 text-sm font-medium bg-green-50 rounded-lg">
                    <i class="fas fa-check-circle mr-1"></i> Paid
                </span>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Create Payment Modal -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-xl p-6 w-full max-w-md mx-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-bold">Create Payment</h2>
            <button onclick="document.getElementById('createModal').classList.add('hidden')" class="text-gray-500 hover:text-gray-700">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form method="POST" class="space-y-4">
            <input type="hidden" name="action" value="create_payment">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tenant</label>
                <select name="tenant_id" required class="w-full border rounded-lg px-4 py-2">
                    <option value="">Select Tenant</option>
                    <?php foreach ($tenants as $tenant): ?>
                    <option value="<?php echo $tenant['id']; ?>">
                        <?php echo htmlspecialchars($tenant['full_name']); ?> (Room <?php echo $tenant['room_ids']; ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Amount (₦)</label>
                <input type="number" name="amount" required class="w-full border rounded-lg px-4 py-2" 
                    value="<?php echo $settings['monthly_rate']; ?>">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Type</label>
                <select name="payment_type" class="w-full border rounded-lg px-4 py-2">
                    <option value="monthly">Monthly</option>
                    <option value="weekly">Weekly</option>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Due Date</label>
                <input type="date" name="due_date" required class="w-full border rounded-lg px-4 py-2" 
                    value="<?php echo date('Y-m-d', strtotime('+1 month')); ?>">
            </div>

            <button type="submit" class="w-full bg-green-500 hover:bg-green-600 text-white py-2 rounded-lg">
                Create Payment
            </button>
        </form>
    </div>
</div>

<?php require_once 'footer.php'; ?>

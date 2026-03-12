<?php
require_once 'header.php';
$pdo = getDB();

// Get stats
$totalRooms = $pdo->query("SELECT COUNT(*) FROM rooms")->fetchColumn();
$availableRooms = $pdo->query("SELECT COUNT(*) FROM rooms WHERE is_available = 1")->fetchColumn();
$totalTenants = $pdo->query("SELECT COUNT(*) FROM tenants WHERE status = 'approved'")->fetchColumn();
$pendingApplications = $pdo->query("SELECT COUNT(*) FROM tenants WHERE status = 'pending'")->fetchColumn();
$totalRevenue = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status = 'paid'")->fetchColumn();
$pendingPayments = $pdo->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status IN ('pending', 'overdue')")->fetchColumn();

// Get recent applications
$stmt = $pdo->query("SELECT * FROM tenants WHERE status = 'pending' ORDER BY created_at DESC LIMIT 5");
$recentApplications = $stmt->fetchAll();

// Get overdue payments
$stmt = $pdo->query("SELECT p.*, t.full_name FROM payments p JOIN tenants t ON p.tenant_id = t.id WHERE p.status = 'overdue' ORDER BY p.due_date ASC LIMIT 5");
$overduePayments = $stmt->fetchAll();
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">
    <i class="fas fa-chart-line mr-2"></i>Dashboard
</h1>

<!-- Stats Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Rooms</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $totalRooms; ?></p>
            </div>
            <div class="text-4xl text-blue-500"><i class="fas fa-door-open"></i></div>
        </div>
        <p class="text-sm text-green-600 mt-2"><?php echo $availableRooms; ?> available</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Active Tenants</p>
                <p class="text-3xl font-bold text-gray-800"><?php echo $totalTenants; ?></p>
            </div>
            <div class="text-4xl text-green-500"><i class="fas fa-users"></i></div>
        </div>
        <a href="tenants.php?status=pending" class="text-sm text-yellow-600 mt-2 block hover:underline">
            <?php echo $pendingApplications; ?> pending applications
        </a>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Revenue</p>
                <p class="text-3xl font-bold text-green-600"><?php echo formatMoney($totalRevenue); ?></p>
            </div>
            <div class="text-4xl text-green-500"><i class="fas fa-naira-sign"></i></div>
        </div>
        <p class="text-sm text-gray-500 mt-2">All time</p>
    </div>

    <div class="bg-white rounded-xl p-6 shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Pending Payments</p>
                <p class="text-3xl font-bold text-red-600"><?php echo formatMoney($pendingPayments); ?></p>
            </div>
            <div class="text-4xl text-red-500"><i class="fas fa-clock"></i></div>
        </div>
        <a href="payments.php?status=overdue" class="text-sm text-red-600 mt-2 block hover:underline">View overdue</a>
    </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
    <!-- Pending Applications -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-user-clock text-yellow-500 mr-2"></i>
            Pending Applications
        </h2>
        <?php if (empty($recentApplications)): ?>
        <p class="text-gray-500 text-center py-4">No pending applications</p>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($recentApplications as $app): ?>
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($app['full_name']); ?></p>
                    <p class="text-sm text-gray-500">Room(s): <?php echo $app['room_ids']; ?></p>
                </div>
                <a href="tenants.php?action=view&id=<?php echo $app['id']; ?>" class="bg-blue-500 text-white px-3 py-1 rounded text-sm hover:bg-blue-600">
                    Review
                </a>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="tenants.php?status=pending" class="block text-center text-blue-500 hover:underline mt-4">View all</a>
        <?php endif; ?>
    </div>

    <!-- Overdue Payments -->
    <div class="bg-white rounded-xl p-6 shadow-lg">
        <h2 class="text-lg font-bold mb-4 flex items-center">
            <i class="fas fa-exclamation-triangle text-red-500 mr-2"></i>
            Overdue Payments
        </h2>
        <?php if (empty($overduePayments)): ?>
        <p class="text-gray-500 text-center py-4">No overdue payments 🎉</p>
        <?php else: ?>
        <div class="space-y-3">
            <?php foreach ($overduePayments as $payment): ?>
            <div class="flex items-center justify-between p-3 bg-red-50 rounded-lg">
                <div>
                    <p class="font-semibold"><?php echo htmlspecialchars($payment['full_name']); ?></p>
                    <p class="text-sm text-gray-500">Due: <?php echo date('M d, Y', strtotime($payment['due_date'])); ?></p>
                </div>
                <span class="font-bold text-red-600"><?php echo formatMoney($payment['amount']); ?></span>
            </div>
            <?php endforeach; ?>
        </div>
        <a href="payments.php?status=overdue" class="block text-center text-red-500 hover:underline mt-4">View all</a>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>

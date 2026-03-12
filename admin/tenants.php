<?php
require_once 'header.php';
$pdo = getDB();

// Handle actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $tenantId = $_POST['tenant_id'] ?? 0;

    if ($action === 'approve' && $tenantId) {
        // Get tenant info
        $stmt = $pdo->prepare("SELECT * FROM tenants WHERE id = ?");
        $stmt->execute([$tenantId]);
        $tenant = $stmt->fetch();

        if ($tenant) {
            // Update tenant status
            $stmt = $pdo->prepare("UPDATE tenants SET status = 'approved' WHERE id = ?");
            $stmt->execute([$tenantId]);

            // Mark rooms as occupied
            $roomIds = explode(',', $tenant['room_ids']);
            foreach ($roomIds as $roomId) {
                $stmt = $pdo->prepare("UPDATE rooms SET is_available = 0 WHERE id = ?");
                $stmt->execute([$roomId]);
            }

            // Create first payment record
            $rate = $tenant['payment_plan'] === 'monthly' ? $settings['monthly_rate'] : $settings['weekly_rate'];
            $totalAmount = $rate * count($roomIds);
            $dueDate = date('Y-m-d', strtotime($tenant['payment_plan'] === 'monthly' ? '+1 month' : '+1 week'));

            $stmt = $pdo->prepare("INSERT INTO payments (tenant_id, amount, payment_type, status, due_date) VALUES (?, ?, ?, 'pending', ?)");
            $stmt->execute([$tenantId, $totalAmount, $tenant['payment_plan'], $dueDate]);

            setFlash('success', 'Tenant approved successfully!');
        }
    } elseif ($action === 'reject' && $tenantId) {
        $stmt = $pdo->prepare("UPDATE tenants SET status = 'rejected' WHERE id = ?");
        $stmt->execute([$tenantId]);
        setFlash('success', 'Tenant rejected');
    } elseif ($action === 'remove' && $tenantId) {
        // Get tenant to free up rooms
        $stmt = $pdo->prepare("SELECT room_ids FROM tenants WHERE id = ?");
        $stmt->execute([$tenantId]);
        $tenant = $stmt->fetch();

        if ($tenant) {
            $roomIds = explode(',', $tenant['room_ids']);
            foreach ($roomIds as $roomId) {
                $stmt = $pdo->prepare("UPDATE rooms SET is_available = 1 WHERE id = ?");
                $stmt->execute([$roomId]);
            }
        }

        $stmt = $pdo->prepare("DELETE FROM tenants WHERE id = ?");
        $stmt->execute([$tenantId]);
        setFlash('success', 'Tenant removed');
    }

    redirect('tenants.php');
}

// Get filter
$statusFilter = $_GET['status'] ?? 'all';
$viewId = $_GET['id'] ?? null;

// Get single tenant for viewing
$viewTenant = null;
if ($viewId) {
    $stmt = $pdo->prepare("SELECT * FROM tenants WHERE id = ?");
    $stmt->execute([$viewId]);
    $viewTenant = $stmt->fetch();
}

// Get tenants list
$sql = "SELECT * FROM tenants";
if ($statusFilter !== 'all') {
    $sql .= " WHERE status = ?";
    $stmt = $pdo->prepare($sql . " ORDER BY created_at DESC");
    $stmt->execute([$statusFilter]);
} else {
    $stmt = $pdo->query($sql . " ORDER BY created_at DESC");
}
$tenants = $stmt->fetchAll();
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">
    <i class="fas fa-users mr-2"></i>Manage Tenants
</h1>

<?php if ($viewTenant): ?>
<!-- View Single Tenant -->
<div class="bg-white rounded-xl p-6 shadow-lg mb-6">
    <div class="flex justify-between items-start mb-6">
        <div>
            <h2 class="text-xl font-bold"><?php echo htmlspecialchars($viewTenant['full_name']); ?></h2>
            <span class="px-3 py-1 rounded-full text-sm <?php 
                echo $viewTenant['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                    ($viewTenant['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
            ?>">
                <?php echo ucfirst($viewTenant['status']); ?>
            </span>
        </div>
        <a href="tenants.php" class="text-gray-500 hover:text-gray-700">
            <i class="fas fa-times text-xl"></i>
        </a>
    </div>

    <div class="grid md:grid-cols-2 gap-6">
        <div>
            <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">Contact Information</h3>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($viewTenant['email']); ?></p>
            <p><strong>Phone:</strong> <?php echo htmlspecialchars($viewTenant['phone']); ?></p>
            <p><strong>Emergency:</strong> <?php echo htmlspecialchars($viewTenant['emergency_contact'] ?: 'N/A'); ?></p>
            <p><strong>School/Dept:</strong> <?php echo htmlspecialchars($viewTenant['school_department'] ?: 'N/A'); ?></p>
        </div>

        <div>
            <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">Room & Payment</h3>
            <p><strong>Room(s):</strong> <?php echo $viewTenant['room_ids']; ?></p>
            <p><strong>Payment Plan:</strong> <?php echo ucfirst($viewTenant['payment_plan']); ?></p>
            <p><strong>Registered:</strong> <?php echo date('M d, Y', strtotime($viewTenant['created_at'])); ?></p>
        </div>

        <div class="md:col-span-2">
            <h3 class="font-semibold text-gray-700 mb-3 border-b pb-2">
                <i class="fas fa-mosque mr-2"></i>Islamic Background
            </h3>
            <div class="grid md:grid-cols-2 gap-4">
                <p><strong>Muslim:</strong> <?php echo $viewTenant['is_muslim'] ? 'Yes ✅' : 'No'; ?></p>
                <p><strong>Prayer Frequency:</strong> <?php echo str_replace('_', ' ', ucfirst($viewTenant['prayer_frequency'])); ?></p>
                <p><strong>Quran Reading:</strong> <?php echo ucfirst($viewTenant['quran_reading']); ?></p>
                <p><strong>Mosque Attendance:</strong> <?php echo str_replace('_', ' ', ucfirst($viewTenant['mosque_attendance'])); ?></p>
            </div>
            <?php if ($viewTenant['additional_info']): ?>
            <p class="mt-4"><strong>Additional Info:</strong><br><?php echo nl2br(htmlspecialchars($viewTenant['additional_info'])); ?></p>
            <?php endif; ?>
        </div>
    </div>

    <?php if ($viewTenant['status'] === 'pending'): ?>
    <div class="flex gap-3 mt-6 pt-6 border-t">
        <form method="POST" class="inline">
            <input type="hidden" name="action" value="approve">
            <input type="hidden" name="tenant_id" value="<?php echo $viewTenant['id']; ?>">
            <button type="submit" class="bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-check mr-2"></i>Approve
            </button>
        </form>
        <form method="POST" class="inline" onsubmit="return confirm('Reject this application?')">
            <input type="hidden" name="action" value="reject">
            <input type="hidden" name="tenant_id" value="<?php echo $viewTenant['id']; ?>">
            <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-6 py-2 rounded-lg">
                <i class="fas fa-times mr-2"></i>Reject
            </button>
        </form>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

<!-- Filter Tabs -->
<div class="flex gap-2 mb-6">
    <a href="tenants.php" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'all' ? 'bg-blue-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        All
    </a>
    <a href="tenants.php?status=pending" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Pending
    </a>
    <a href="tenants.php?status=approved" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'approved' ? 'bg-green-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Approved
    </a>
    <a href="tenants.php?status=rejected" class="px-4 py-2 rounded-lg <?php echo $statusFilter === 'rejected' ? 'bg-red-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-100'; ?>">
        Rejected
    </a>
</div>

<!-- Tenants List -->
<?php if (empty($tenants)): ?>
    <div class="bg-white rounded-xl shadow-lg p-12 text-center text-gray-500">
        <div class="text-4xl mb-4">👥</div>
        <p>No tenants found</p>
    </div>
<?php else: ?>
    <!-- Desktop Table -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden hidden md:block">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Name</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Contact</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Room(s)</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Plan</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-6 py-3 text-left text-sm font-semibold text-gray-600">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                <?php foreach ($tenants as $tenant): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <div class="font-semibold"><?php echo htmlspecialchars($tenant['full_name']); ?></div>
                        <div class="text-sm text-gray-500"><?php echo $tenant['is_muslim'] ? '🕌 Muslim' : ''; ?></div>
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-sm"><?php echo htmlspecialchars($tenant['email']); ?></div>
                        <div class="text-sm text-gray-500"><?php echo htmlspecialchars($tenant['phone']); ?></div>
                    </td>
                    <td class="px-6 py-4"><?php echo $tenant['room_ids']; ?></td>
                    <td class="px-6 py-4"><?php echo ucfirst($tenant['payment_plan']); ?></td>
                    <td class="px-6 py-4">
                        <span class="px-3 py-1 rounded-full text-sm <?php 
                            echo $tenant['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                                ($tenant['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                        ?>">
                            <?php echo ucfirst($tenant['status']); ?>
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex gap-2">
                            <a href="tenants.php?id=<?php echo $tenant['id']; ?>" class="text-blue-500 hover:text-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                            <?php if ($tenant['status'] === 'approved'): ?>
                            <form method="POST" class="inline" onsubmit="return confirm('Remove this tenant? Their rooms will be freed.')">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="tenant_id" value="<?php echo $tenant['id']; ?>">
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <!-- Mobile Cards -->
    <div class="md:hidden space-y-4">
        <?php foreach ($tenants as $tenant): ?>
        <div class="bg-white rounded-xl shadow p-4 border border-gray-100">
            <div class="flex justify-between items-start mb-3">
                <div>
                    <h3 class="font-bold text-gray-800"><?php echo htmlspecialchars($tenant['full_name']); ?></h3>
                    <p class="text-xs text-gray-500"><?php echo $tenant['is_muslim'] ? '🕌 Muslim' : ''; ?></p>
                </div>
                <span class="px-2 py-1 rounded-full text-xs font-semibold <?php 
                    echo $tenant['status'] === 'approved' ? 'bg-green-100 text-green-800' : 
                        ($tenant['status'] === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800'); 
                ?>">
                    <?php echo ucfirst($tenant['status']); ?>
                </span>
            </div>
            
            <div class="space-y-2 text-sm text-gray-600 mb-4">
                <div class="flex items-center gap-2">
                    <i class="fas fa-door-open w-4 text-center"></i>
                    <span>Room <?php echo $tenant['room_ids']; ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-phone w-4 text-center"></i>
                    <span><?php echo htmlspecialchars($tenant['phone']); ?></span>
                </div>
                <div class="flex items-center gap-2">
                    <i class="fas fa-money-bill w-4 text-center"></i>
                    <span><?php echo ucfirst($tenant['payment_plan']); ?></span>
                </div>
            </div>
            
            <div class="flex justify-end gap-3 pt-3 border-t border-gray-100">
                <a href="tenants.php?id=<?php echo $tenant['id']; ?>" class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-lg text-sm font-medium">
                    View
                </a>
                <?php if ($tenant['status'] === 'approved'): ?>
                <form method="POST" class="inline" onsubmit="return confirm('Remove this tenant?')">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="tenant_id" value="<?php echo $tenant['id']; ?>">
                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-lg text-sm font-medium">
                        Remove
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>

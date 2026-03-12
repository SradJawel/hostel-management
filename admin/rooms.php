<?php
require_once 'header.php';
$pdo = getDB();

// Handle toggle availability
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $roomId = $_POST['room_id'] ?? 0;
    $action = $_POST['action'] ?? '';

    if ($action === 'toggle' && $roomId) {
        $stmt = $pdo->prepare("UPDATE rooms SET is_available = NOT is_available WHERE id = ?");
        $stmt->execute([$roomId]);
        setFlash('success', 'Room availability updated');
        redirect('rooms.php');
    }
}

// Get all rooms with tenant info
$rooms = [];
$stmt = $pdo->query("SELECT * FROM rooms ORDER BY room_number");
$allRooms = $stmt->fetchAll();

foreach ($allRooms as $room) {
    // Find tenant in this room
    $stmt = $pdo->prepare("SELECT * FROM tenants WHERE status = 'approved' AND FIND_IN_SET(?, room_ids)");
    $stmt->execute([$room['id']]);
    $room['tenant'] = $stmt->fetch();
    $rooms[] = $room;
}
?>

<h1 class="text-2xl font-bold text-gray-800 mb-6">
    <i class="fas fa-door-open mr-2"></i>Manage Rooms
</h1>

<!-- Room Stats -->
<div class="grid md:grid-cols-3 gap-6 mb-8">
    <?php 
    $available = count(array_filter($rooms, fn($r) => $r['is_available']));
    $occupied = count($rooms) - $available;
    ?>
    <div class="bg-white rounded-xl p-6 shadow-lg text-center">
        <div class="text-4xl font-bold text-blue-600"><?php echo count($rooms); ?></div>
        <div class="text-gray-600">Total Rooms</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-lg text-center">
        <div class="text-4xl font-bold text-green-600"><?php echo $available; ?></div>
        <div class="text-gray-600">Available</div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow-lg text-center">
        <div class="text-4xl font-bold text-red-600"><?php echo $occupied; ?></div>
        <div class="text-gray-600">Occupied</div>
    </div>
</div>

<!-- Rooms Grid -->
<div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
    <?php foreach ($rooms as $room): ?>
    <div class="bg-white rounded-xl p-6 shadow-lg <?php echo $room['is_available'] ? 'border-2 border-green-400' : 'border-2 border-red-400'; ?>">
        <div class="text-center mb-4">
            <div class="text-5xl mb-2"><?php echo $room['is_available'] ? '🚪' : '🔒'; ?></div>
            <h3 class="text-xl font-bold">Room <?php echo $room['room_number']; ?></h3>
            <span class="inline-block mt-2 px-3 py-1 rounded-full text-sm <?php echo $room['is_available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
                <?php echo $room['is_available'] ? 'Available' : 'Occupied'; ?>
            </span>
        </div>

        <?php if ($room['tenant']): ?>
        <div class="border-t pt-4 mt-4">
            <p class="text-sm text-gray-500">Occupied by:</p>
            <p class="font-semibold"><?php echo htmlspecialchars($room['tenant']['full_name']); ?></p>
            <p class="text-sm text-gray-500"><?php echo ucfirst($room['tenant']['payment_plan']); ?> plan</p>
        </div>
        <?php endif; ?>

        <form method="POST" class="mt-4">
            <input type="hidden" name="action" value="toggle">
            <input type="hidden" name="room_id" value="<?php echo $room['id']; ?>">
            <button type="submit" class="w-full py-2 rounded-lg text-sm <?php echo $room['is_available'] ? 'bg-red-100 text-red-800 hover:bg-red-200' : 'bg-green-100 text-green-800 hover:bg-green-200'; ?>">
                <?php echo $room['is_available'] ? 'Mark as Occupied' : 'Mark as Available'; ?>
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<?php require_once 'footer.php'; ?>

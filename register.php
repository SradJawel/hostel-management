<?php
require_once 'includes/config.php';
$settings = getSettings();
$pdo = getDB();

// Get available rooms
$stmt = $pdo->query("SELECT * FROM rooms WHERE is_available = 1 ORDER BY room_number");
$availableRooms = $stmt->fetchAll();

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get form data
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $emergencyContact = trim($_POST['emergency_contact'] ?? '');
    $schoolDepartment = trim($_POST['school_department'] ?? '');
    $selectedRooms = $_POST['rooms'] ?? [];
    $paymentPlan = $_POST['payment_plan'] ?? 'monthly';
    $isMuslim = isset($_POST['is_muslim']) ? 1 : 0;
    $prayerFrequency = $_POST['prayer_frequency'] ?? 'five_daily';
    $quranReading = $_POST['quran_reading'] ?? 'daily';
    $mosqueAttendance = $_POST['mosque_attendance'] ?? 'always';
    $additionalInfo = trim($_POST['additional_info'] ?? '');

    // Validation
    if (empty($fullName)) $errors[] = "Full name is required";
    if (empty($email)) $errors[] = "Email is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email format";
    if (empty($phone)) $errors[] = "Phone number is required";
    if (empty($selectedRooms)) $errors[] = "Please select at least one room";

    // Check if email already exists
    $stmt = $pdo->prepare("SELECT id FROM tenants WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        $errors[] = "Email already registered";
    }

    if (empty($errors)) {
        $roomIds = implode(',', $selectedRooms);
        
        $stmt = $pdo->prepare("INSERT INTO tenants (full_name, email, phone, emergency_contact, school_department, room_ids, payment_plan, is_muslim, prayer_frequency, quran_reading, mosque_attendance, additional_info, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending')");
        
        $stmt->execute([
            $fullName,
            $email,
            $phone,
            $emergencyContact,
            $schoolDepartment,
            $roomIds,
            $paymentPlan,
            $isMuslim,
            $prayerFrequency,
            $quranReading,
            $mosqueAttendance,
            $additionalInfo
        ]);

        $success = true;
    }
}

include 'includes/header.php';
?>

<div class="max-w-3xl mx-auto -mt-8">
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden border border-slate-100">
        
        <!-- Header -->
        <div class="bg-brand-600 px-8 py-10 text-center relative overflow-hidden">
            <div class="absolute inset-0 bg-brand-700 opacity-50 pattern-grid-lg"></div>
            <div class="relative z-10">
                <div class="w-16 h-16 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center mx-auto mb-4 text-white text-3xl shadow-lg">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h1 class="text-3xl font-bold text-white">Join Our Community</h1>
                <p class="text-brand-100 mt-2 text-lg">Complete the form below to book your room</p>
            </div>
        </div>

        <div class="p-8 md:p-12">

            <?php if ($success): ?>
            <div class="text-center py-10">
                <div class="w-24 h-24 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="fas fa-check text-4xl text-green-600"></i>
                </div>
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Registration Submitted!</h2>
                <p class="text-slate-600 text-lg mb-8 max-w-lg mx-auto">Your application has been received. The admin will review your details and approve your account shortly.</p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="<?php echo BASE_URL; ?>/" class="px-8 py-3 bg-brand-600 text-white rounded-xl font-bold hover:bg-brand-700 transition-colors shadow-lg shadow-brand-500/30">
                        Back to Home
                    </a>
                    <a href="<?php echo BASE_URL; ?>/login.php" class="px-8 py-3 bg-white border border-slate-200 text-slate-700 rounded-xl font-bold hover:bg-slate-50 transition-colors">
                        Go to Login
                    </a>
                </div>
            </div>
            <?php else: ?>

            <?php if (!empty($errors)): ?>
            <div class="bg-red-50 border-l-4 border-red-500 p-4 rounded-md mb-8">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <i class="fas fa-exclamation-circle text-red-500"></i>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Please fix the following errors:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc list-inside">
                            <?php foreach ($errors as $error): ?>
                            <li><?php echo htmlspecialchars($error); ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <?php endif; ?>

            <?php if (empty($availableRooms)): ?>
            <div class="text-center py-10 bg-orange-50 rounded-2xl border border-orange-100">
                <div class="text-5xl mb-4">🏠</div>
                <h2 class="text-xl font-bold text-orange-800 mb-2">No Rooms Available</h2>
                <p class="text-orange-700">All rooms are currently occupied. Please check back later.</p>
            </div>
            <?php else: ?>

            <form method="POST" class="space-y-10">
                
                <!-- Section 1: Personal Info -->
                <section>
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold text-lg">1</div>
                        <h2 class="text-xl font-bold text-slate-800">Personal Information</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-6">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Full Name</label>
                            <input type="text" name="full_name" required 
                                value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="John Doe">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Email Address</label>
                            <input type="email" name="email" required 
                                value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="name@example.com">
                        </div>
                        
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Phone Number</label>
                            <input type="tel" name="phone" required 
                                value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="08012345678">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">Emergency Contact</label>
                            <input type="tel" name="emergency_contact" 
                                value="<?php echo htmlspecialchars($_POST['emergency_contact'] ?? ''); ?>"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="Parent/Guardian Phone">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">School / Department</label>
                            <input type="text" name="school_department" 
                                value="<?php echo htmlspecialchars($_POST['school_department'] ?? ''); ?>"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="e.g. Computer Science">
                        </div>
                    </div>
                </section>

                <!-- Section 2: Room Selection -->
                <section>
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold text-lg">2</div>
                        <h2 class="text-xl font-bold text-slate-800">Select Room(s)</h2>
                    </div>
                    
                    <p class="text-slate-500 mb-4 text-sm">You can select multiple rooms if needed.</p>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <?php foreach ($availableRooms as $room): ?>
                        <label class="cursor-pointer relative group">
                            <input type="checkbox" name="rooms[]" value="<?php echo $room['id']; ?>" class="peer sr-only">
                            <div class="p-4 rounded-xl border-2 border-slate-200 bg-slate-50 hover:border-brand-400 peer-checked:border-brand-600 peer-checked:bg-brand-50 transition-all text-center h-full flex flex-col items-center justify-center">
                                <i class="fas fa-door-open text-2xl text-slate-400 peer-checked:text-brand-600 mb-2"></i>
                                <span class="font-bold text-slate-700 peer-checked:text-brand-800">Room <?php echo $room['room_number']; ?></span>
                                <div class="absolute top-2 right-2 w-5 h-5 bg-brand-600 rounded-full text-white text-xs items-center justify-center hidden peer-checked:flex shadow-sm">
                                    <i class="fas fa-check"></i>
                                </div>
                            </div>
                        </label>
                        <?php endforeach; ?>
                    </div>
                </section>

                <!-- Section 3: Payment Plan -->
                <section>
                    <div class="flex items-center gap-3 mb-6 pb-4 border-b border-slate-100">
                        <div class="w-10 h-10 rounded-full bg-brand-100 text-brand-600 flex items-center justify-center font-bold text-lg">3</div>
                        <h2 class="text-xl font-bold text-slate-800">Payment Plan</h2>
                    </div>
                    
                    <div class="grid md:grid-cols-2 gap-4">
                        <label class="cursor-pointer">
                            <input type="radio" name="payment_plan" value="monthly" checked class="peer sr-only">
                            <div class="p-6 rounded-xl border-2 border-slate-200 hover:border-brand-400 peer-checked:border-brand-600 peer-checked:bg-brand-50 transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-slate-800">Monthly Plan</span>
                                    <i class="fas fa-check-circle text-brand-600 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                </div>
                                <div class="text-2xl font-bold text-brand-700"><?php echo formatMoney($settings['monthly_rate']); ?></div>
                                <div class="text-sm text-slate-500">per room / month</div>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="payment_plan" value="weekly" class="peer sr-only">
                            <div class="p-6 rounded-xl border-2 border-slate-200 hover:border-brand-400 peer-checked:border-brand-600 peer-checked:bg-brand-50 transition-all">
                                <div class="flex items-center justify-between mb-2">
                                    <span class="font-bold text-slate-800">Weekly Plan</span>
                                    <i class="fas fa-check-circle text-brand-600 opacity-0 peer-checked:opacity-100 transition-opacity"></i>
                                </div>
                                <div class="text-2xl font-bold text-brand-700"><?php echo formatMoney($settings['weekly_rate']); ?></div>
                                <div class="text-sm text-slate-500">per room / week</div>
                            </div>
                        </label>
                    </div>
                </section>

                <!-- Section 4: Islamic Background -->
                <section class="bg-brand-50 rounded-2xl p-6 border border-brand-100">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="w-10 h-10 rounded-full bg-brand-200 text-brand-700 flex items-center justify-center font-bold text-lg">4</div>
                        <h2 class="text-xl font-bold text-brand-900">Islamic Background</h2>
                    </div>
                    
                    <div class="space-y-6">
                        <label class="flex items-center p-4 bg-white rounded-xl border border-brand-100 cursor-pointer hover:shadow-sm transition-all">
                            <input type="checkbox" name="is_muslim" value="1" class="w-5 h-5 text-brand-600 rounded focus:ring-brand-500 border-gray-300 mr-3">
                            <span class="font-bold text-brand-800">I am a Muslim</span>
                        </label>

                        <div class="grid md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2">Prayer Frequency</label>
                                <select name="prayer_frequency" class="w-full bg-white border border-brand-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-slate-700">
                                    <option value="five_daily">Five times daily</option>
                                    <option value="sometimes">Sometimes</option>
                                    <option value="rarely">Rarely</option>
                                    <option value="never">Not yet practicing</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2">Quran Reading</label>
                                <select name="quran_reading" class="w-full bg-white border border-brand-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-slate-700">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="occasionally">Occasionally</option>
                                    <option value="never">Rarely/Never</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-brand-700 mb-2">Mosque Attendance</label>
                                <select name="mosque_attendance" class="w-full bg-white border border-brand-200 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none text-slate-700">
                                    <option value="always">Always</option>
                                    <option value="fridays_only">Fridays only</option>
                                    <option value="sometimes">Sometimes</option>
                                    <option value="never">Rarely/Never</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-brand-800 mb-2">Additional Information</label>
                            <textarea name="additional_info" rows="3" 
                                class="w-full bg-white border border-brand-200 rounded-xl px-4 py-3 focus:ring-2 focus:ring-brand-500 focus:border-brand-500 outline-none transition-shadow"
                                placeholder="Tell us more about yourself..."><?php echo htmlspecialchars($_POST['additional_info'] ?? ''); ?></textarea>
                        </div>
                    </div>
                </section>

                <div class="pt-6">
                    <button type="submit" class="w-full bg-brand-600 hover:bg-brand-700 text-white font-bold py-4 rounded-xl shadow-xl shadow-brand-500/30 transition-all transform hover:-translate-y-1 text-lg">
                        Submit Registration
                    </button>
                    <p class="text-center mt-4 text-slate-500 text-sm">
                        By submitting, you agree to our hostel rules and regulations.
                    </p>
                </div>

            </form>
            <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
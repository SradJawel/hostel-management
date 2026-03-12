    </main>

    <!-- Footer -->
    <footer class="gradient-bg text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-xl font-bold mb-4"><?php echo htmlspecialchars($settings['hostel_name']); ?></h3>
                    <p class="text-gray-300">Your comfortable home away from home.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Contact</h3>
                    <p class="text-gray-300"><i class="fas fa-phone mr-2"></i><?php echo htmlspecialchars($settings['hostel_phone']); ?></p>
                    <p class="text-gray-300"><i class="fas fa-envelope mr-2"></i><?php echo htmlspecialchars($settings['hostel_email']); ?></p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Address</h3>
                    <p class="text-gray-300"><i class="fas fa-map-marker-alt mr-2"></i><?php echo htmlspecialchars($settings['hostel_address']); ?></p>
                </div>
            </div>
            <div class="border-t border-gray-600 mt-8 pt-4 text-center text-gray-400">
                &copy; <?php echo date('Y'); ?> <?php echo htmlspecialchars($settings['hostel_name']); ?>. All rights reserved.
            </div>
        </div>
    </footer>

    <script src="https://js.paystack.co/v1/inline.js"></script>
</body>
</html>

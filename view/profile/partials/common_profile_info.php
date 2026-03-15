<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h3 class="text-xl font-bold text-gray-800">Profile Information</h3>
        <!-- <button class="inline-flex items-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-xl transition-all duration-200">
            <i class="fas fa-edit"></i>
            <span>Edit Profile</span>
        </button> -->
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <?php if (!empty($profileData['patient'])): ?>
            <!-- Patient Information -->
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-user-injured"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800">Patient Details</h4>
                        <p class="text-sm text-gray-500">Personal Information</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                        <span class="text-gray-600 flex-shrink-0 mr-4">Full Name</span>
                        <span class="font-semibold text-gray-800 text-right break-words"><?= htmlspecialchars($profileData['patient']['full_name']) ?></span>
                    </div>

                    <!-- Diagnosis with proper wrapping -->
                    <div class="pb-3 border-b border-gray-100">
                        <div class="flex justify-between items-start">
                            <span class="text-gray-600 flex-shrink-0 mr-4">Diagnosis</span>
                            <div class="text-right min-w-0 flex-1">
                                <span class="font-semibold text-blue-600 break-words whitespace-pre-wrap leading-relaxed text-sm">
                                    <?= htmlspecialchars($profileData['patient']['diagnosis']) ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex justify-between items-center">
                        <span class="text-gray-600">Status</span>
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium <?= $profileData['patient']['patient_status'] === 'active' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' ?>">
                            <?= htmlspecialchars($profileData['patient']['patient_status']) ?>
                        </span>
                    </div>
                </div>
            </div>
        <?php elseif (!empty($profileData['staff'])): ?>
            <!-- Staff Information -->
            <div class="space-y-4">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-r from-teal-500 to-teal-600 rounded-xl flex items-center justify-center text-white">
                        <i class="fas fa-user-md"></i>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-800">Staff Details</h4>
                        <p class="text-sm text-gray-500">Professional Information</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                        <span class="text-gray-600 flex-shrink-0 mr-4">Full Name</span>
                        <span class="font-semibold text-gray-800 text-right break-words"><?= htmlspecialchars($profileData['staff']['full_name']) ?></span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                        <span class="text-gray-600 flex-shrink-0 mr-4">Department</span>
                        <span class="font-semibold text-blue-600 text-right break-words"><?= htmlspecialchars($profileData['staff']['department']) ?></span>
                    </div>
                    <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                        <span class="text-gray-600 flex-shrink-0 mr-4">Specialization</span>
                        <span class="font-semibold text-teal-600 text-right break-words"><?= htmlspecialchars($profileData['staff']['specialization']) ?></span>
                    </div>
                    <div class="flex justify-between items-start">
                        <span class="text-gray-600 flex-shrink-0 mr-4">Qualification</span>
                        <span class="font-semibold text-purple-600 text-right break-words"><?= htmlspecialchars($profileData['staff']['qualification']) ?></span>
                    </div>
                </div>

            </div>
        <?php endif; ?>

        <!-- User Account Information -->
        <div class="space-y-4">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-user-circle"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Account Details</h4>
                    <p class="text-sm text-gray-500">Login Information</p>
                </div>
            </div>

            <div class="space-y-3">
                <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                    <span class="text-gray-600 flex-shrink-0 mr-4">Username</span>
                    <span class="font-semibold text-gray-800 text-right break-words"><?= htmlspecialchars($profileData['user']['username']) ?></span>
                </div>
                <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                    <span class="text-gray-600 flex-shrink-0 mr-4">Email</span>
                    <span class="font-semibold text-blue-600 text-right break-all"><?= htmlspecialchars($profileData['user']['email'] ?? 'Not set') ?></span>
                </div>
                <div class="flex justify-between items-start pb-3 border-b border-gray-100">
                    <span class="text-gray-600 flex-shrink-0 mr-4">Phone</span>
                    <span class="font-semibold text-teal-600 text-right"><?= htmlspecialchars($profileData['user']['phone'] ?? 'Not set') ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-600">Member Since</span>
                    <span class="font-semibold text-gray-800"><?= date('M Y', strtotime($profileData['user']['created_at'])) ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Information for Staff -->
    <?php if (!empty($profileData['staff']) && !empty($profileData['staff']['contact'])): ?>
        <div class="pt-4 border-t border-gray-200">
            <h5 class="font-semibold text-gray-700 mb-2 flex items-center">
                <i class="fas fa-address-book text-teal-500 mr-2"></i>
                Contact Information
            </h5>
            <div class="flex items-center space-x-2 p-2 bg-gray-50 rounded-lg">
                <i class="fas fa-phone text-gray-400"></i>
                <span class="text-sm text-gray-700 font-medium"><?= htmlspecialchars($profileData['staff']['contact']) ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Additional Social Media Section (for larger displays) -->
    <?php if (!empty($profileData['staff']) && (!empty($profileData['staff']['linkedin_url']) || !empty($profileData['staff']['twitter_url']) || !empty($profileData['staff']['facebook_url']) || !empty($profileData['staff']['instagram_url']))): ?>
        <div class="pt-6 border-t border-gray-200">
            <div class="flex items-center space-x-3 mb-4">
                <div class="w-10 h-10 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center text-white">
                    <i class="fas fa-share-alt"></i>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-800">Connect Online</h4>
                    <p class="text-sm text-gray-500">Professional social media profiles</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <?php if (!empty($profileData['staff']['linkedin_url'])): ?>
                    <a href="<?= htmlspecialchars($profileData['staff']['linkedin_url']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 border border-blue-200 hover:border-blue-300 group hover-lift">
                        <div class="flex items-center space-x-3">
                            <i class="fab fa-linkedin text-blue-600 text-xl"></i>
                            <div>
                                <span class="font-semibold text-blue-700">LinkedIn</span>
                                <p class="text-xs text-blue-600">Professional</p>
                            </div>
                        </div>
                        <i class="fas fa-external-link-alt text-blue-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($profileData['staff']['twitter_url'])): ?>
                    <a href="<?= htmlspecialchars($profileData['staff']['twitter_url']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between p-4 bg-sky-50 hover:bg-sky-100 rounded-xl transition-all duration-200 border border-sky-200 hover:border-sky-300 group hover-lift">
                        <div class="flex items-center space-x-3">
                            <i class="fab fa-twitter text-sky-500 text-xl"></i>
                            <div>
                                <span class="font-semibold text-sky-700">Twitter</span>
                                <p class="text-xs text-sky-600">Updates</p>
                            </div>
                        </div>
                        <i class="fas fa-external-link-alt text-sky-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($profileData['staff']['facebook_url'])): ?>
                    <a href="<?= htmlspecialchars($profileData['staff']['facebook_url']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between p-4 bg-blue-50 hover:bg-blue-100 rounded-xl transition-all duration-200 border border-blue-200 hover:border-blue-300 group hover-lift">
                        <div class="flex items-center space-x-3">
                            <i class="fab fa-facebook text-blue-600 text-xl"></i>
                            <div>
                                <span class="font-semibold text-blue-700">Facebook</span>
                                <p class="text-xs text-blue-600">Community</p>
                            </div>
                        </div>
                        <i class="fas fa-external-link-alt text-blue-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </a>
                <?php endif; ?>

                <?php if (!empty($profileData['staff']['instagram_url'])): ?>
                    <a href="<?= htmlspecialchars($profileData['staff']['instagram_url']) ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="flex items-center justify-between p-4 bg-pink-50 hover:bg-pink-100 rounded-xl transition-all duration-200 border border-pink-200 hover:border-pink-300 group hover-lift">
                        <div class="flex items-center space-x-3">
                            <i class="fab fa-instagram text-pink-500 text-xl"></i>
                            <div>
                                <span class="font-semibold text-pink-700">Instagram</span>
                                <p class="text-xs text-pink-600">Visual</p>
                            </div>
                        </div>
                        <i class="fas fa-external-link-alt text-pink-400 group-hover:translate-x-0.5 transition-transform"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    /* Text wrapping utilities */
    .break-words {
        word-wrap: break-word;
        word-break: break-word;
        overflow-wrap: break-word;
    }

    .break-all {
        word-break: break-all;
    }

    .whitespace-pre-wrap {
        white-space: pre-wrap;
    }

    .leading-relaxed {
        line-height: 1.625;
    }

    .min-w-0 {
        min-width: 0;
    }

    .flex-shrink-0 {
        flex-shrink: 0;
    }

    /* Hover effects */
    .hover-lift:hover {
        transform: translateY(-2px);
        transition: transform 0.2s ease-in-out;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .text-right {
            text-align: left;
            margin-top: 0.25rem;
        }

        .flex.justify-between.items-start {
            flex-direction: column;
            align-items: flex-start;
        }

        .flex.justify-between.items-start .mr-4 {
            margin-right: 0;
            margin-bottom: 0.25rem;
        }

        /* Stack social media links on mobile */
        .grid.grid-cols-1.sm\:grid-cols-2.lg\:grid-cols-4 {
            grid-template-columns: 1fr;
        }
    }

    /* Animation for social links */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .social-link {
        animation: fadeInUp 0.5s ease-out;
    }
</style>
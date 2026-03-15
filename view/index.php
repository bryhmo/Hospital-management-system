<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Life Specialist Hospital | Award-Winning Psychiatric Rehabilitation</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&family=Open+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1a56db;
            --primary-dark: #1e40af;
            --secondary: #0e9f6e;
            --secondary-dark: #047857;
            --accent: #9061f9;
            --light: #f3f4f6;
            --dark: #1f2937;
            --text: #374151;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Open Sans', sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Montserrat', sans-serif;
            font-weight: 700;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #1a56db 0%, #0e9f6e 100%);
        }

        .section-padding {
            padding: 5rem 0;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .btn-primary {
            background-color: var(--primary);
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(26, 86, 219, 0.3);
        }

        .btn-secondary {
            background-color: var(--secondary);
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background-color: var(--secondary-dark);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(14, 159, 110, 0.3);
        }

        .btn-accent {
            background-color: var(--accent);
            transition: all 0.3s ease;
        }

        .btn-accent:hover {
            background-color: #7c3aed;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(144, 97, 249, 0.3);
        }

        .stat-card {
            transition: all 0.3s ease;
        }

        .stat-card:hover {
            transform: scale(1.05);
        }

        .nav-link {
            position: relative;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background-color: var(--primary);
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-bottom: 1.5rem;
        }

        .testimonial-card {
            position: relative;
        }

        .testimonial-card::before {
            content: "";
            position: absolute;
            top: -20px;
            left: 20px;
            font-size: 80px;
            color: var(--primary);
            opacity: 0.1;
            font-family: Georgia, serif;
        }

        .floating-element {
            animation: float 6s ease-in-out infinite;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        .pulse-animation {
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }

            100% {
                transform: scale(1);
            }
        }

        .form-input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            transition: all 0.3s;
        }

        .form-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.2);
            outline: none;
        }

        .gradient-text {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .glass-effect {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* Mobile header text size adjustments */
        @media (max-width: 768px) {
            .hospital-name {
                font-size: 1rem !important;
            }

            .hospital-tagline {
                font-size: 0.7rem !important;
                display: none;
            }

            .log-in_btn {
                font-size: .8em;
            }
        }

        /* Loader overlay styles */
        .loader-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            backdrop-filter: blur(5px);
        }

        .loader-content {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            max-width: 300px;
            width: 90%;
        }

        .loader-spinner {
            border: 4px solid #f3f3f3;
            border-top: 4px solid #1a56db;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% {
                transform: rotate(0deg);
            }

            100% {
                transform: rotate(360deg);
            }
        }

        /* Mobile action buttons */
        .mobile-actions {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            background: white;
            padding: 1rem;
            box-shadow: 0 -4px 20px rgba(0, 0, 0, 0.1);
            z-index: 100;
            display: none;
        }

        .mobile-actions.active {
            display: block;
        }

        .action-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0.5rem;
        }

        .action-btn {
            padding: 0.75rem;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .action-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-update {
            background: #1a56db;
            color: white;
        }

        .btn-delete {
            background: #dc2626;
            color: white;
        }

        .btn-cancel {
            background: #6b7280;
            color: white;
        }

        /* Status dropdown styles */
        .status-dropdown {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        /* Admin action buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .action-buttons button {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.875rem;
        }

        .action-buttons button:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .action-buttons {
                display: none;
            }

            .mobile-actions.active {
                display: block;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <!-- Loader Overlay -->
    <div id="loaderOverlay" class="loader-overlay" style="display: none;">
        <div class="loader-content">
            <div class="loader-spinner"></div>
            <h3 class="text-lg font-bold text-gray-800 mb-2">Processing</h3>
            <p class="text-gray-600" id="loaderMessage">Please wait while we update the status...</p>
        </div>
    </div>

    <!-- Mobile Action Buttons -->
    <div id="mobileActions" class="mobile-actions">
        <div class="action-grid">
            <button class="action-btn btn-update" id="mobileUpdateBtn">
                <i class="fas fa-sync-alt mr-2"></i>Update Status
            </button>
            <button class="action-btn btn-delete" id="mobileDeleteBtn">
                <i class="fas fa-trash mr-2"></i>Delete
            </button>
            <button class="action-btn btn-cancel col-span-2" id="mobileCancelBtn">
                <i class="fas fa-times mr-2"></i>Cancel
            </button>
        </div>
    </div>

    <!-- Header/Navigation -->
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center">
                    <div class="bg-blue-600 text-white p-3 rounded-xl mr-3 pulse-animation">
                        <i class="fas fa-heartbeat text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="hospital-name text-2xl font-bold text-gray-800">New Life Specialist Hospital</h1>
                        <p class="hospital-tagline text-sm text-gray-600 md:block">Award-Winning Psychiatric Rehabilitation Center</p>
                    </div>
                </div>

                <nav class="hidden lg:flex space-x-10">
                    <a href="#home" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">Home</a>
                    <a href="#about" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">About Us</a>
                    <a href="#services" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">Services</a>
                    <a href="#team" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">Our Team</a>
                    <a href="#testimonials" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">Success Stories</a>
                    <a href="#contact" class="nav-link text-gray-700 font-medium hover:text-blue-600 transition">Contact</a>
                </nav>

                <div class="flex items-center space-x-4">
                    <a href="auth/login.php" class="log-in_btn btn-primary text-white px-5 py-2.5 rounded-lg font-medium">Log In</a>
                    <button class="lg:hidden text-gray-700" id="mobileMenuBtn">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>

        <!-- Mobile Menu -->
        <div id="mobileMenu" class="lg:hidden bg-white border-t border-gray-200 hidden">
            <div class="container mx-auto px-4 py-4 flex flex-col space-y-4">
                <a href="#home" class="text-gray-700 font-medium py-2 border-b border-gray-100">Home</a>
                <a href="#about" class="text-gray-700 font-medium py-2 border-b border-gray-100">About Us</a>
                <a href="#services" class="text-gray-700 font-medium py-2 border-b border-gray-100">Services</a>
                <a href="#team" class="text-gray-700 font-medium py-2 border-b border-gray-100">Our Team</a>
                <a href="#testimonials" class="text-gray-700 font-medium py-2 border-b border-gray-100">Success Stories</a>
                <a href="#contact" class="text-gray-700 font-medium py-2">Contact</a>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <section id="home" class="hero-gradient text-white relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="floating-element absolute top-10 left-10 opacity-20">
            <i class="fas fa-heartbeat text-9xl"></i>
        </div>
        <div class="floating-element absolute bottom-10 right-10 opacity-20" style="animation-delay: 2s;">
            <i class="fas fa-stethoscope text-9xl"></i>
        </div>

        <div class="container mx-auto px-4 py-24 md:py-32 relative z-10">
            <div class="max-w-3xl">
                <div class="inline-block bg-white bg-opacity-20 backdrop-blur-sm rounded-full px-4 py-2 mb-6">
                    <span class="text-sm font-semibold">2025 Excellence in Mental Healthcare Award Winner</span>
                </div>
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight">Renewing Hope, <span class="text-transparent bg-clip-text bg-gradient-to-r from-yellow-300 to-green-300">Restoring Lives</span></h1>
                <p class="text-xl md:text-2xl mb-8 opacity-90 leading-relaxed">New Life Specialist Hospital provides award-winning psychiatric rehabilitation with innovative treatments, compassionate care, and exceptional recovery outcomes.</p>
                <div class="flex flex-col sm:flex-row space-y-4 sm:space-y-0 sm:space-x-4">
                    <a href="#services" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-bold text-center text-lg hover:bg-gray-100 transition duration-300 transform hover:-translate-y-1">Our Treatment Programs</a>
                    <a href="#contact" class="glass-effect border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-center text-lg hover:bg-white hover:text-blue-600 transition duration-300 transform hover:-translate-y-1">Schedule a Consultation</a>
                </div>
            </div>
        </div>

        <div class="absolute bottom-0 left-0 right-0">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1440 320">
                <path fill="#ffffff" fill-opacity="1" d="M0,96L48,112C96,128,192,160,288,186.7C384,213,480,235,576,213.3C672,192,768,128,864,128C960,128,1056,192,1152,192C1248,192,1344,128,1392,96L1440,64L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"></path>
            </svg>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="bg-white py-16">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8">
                <div class="stat-card bg-blue-50 p-8 rounded-2xl text-center border border-blue-100">
                    <div class="text-blue-600 text-4xl font-bold mb-2">5,000+</div>
                    <div class="text-gray-600 font-medium">Patients Treated</div>
                    <div class="w-16 h-1 bg-blue-500 mx-auto mt-4 rounded-full"></div>
                </div>
                <div class="stat-card bg-green-50 p-8 rounded-2xl text-center border border-green-100">
                    <div class="text-green-600 text-4xl font-bold mb-2">15+</div>
                    <div class="text-gray-600 font-medium">Years of Excellence</div>
                    <div class="w-16 h-1 bg-green-500 mx-auto mt-4 rounded-full"></div>
                </div>
                <div class="stat-card bg-purple-50 p-8 rounded-2xl text-center border border-purple-100">
                    <div class="text-purple-600 text-4xl font-bold mb-2">50+</div>
                    <div class="text-gray-600 font-medium">Specialized Professionals</div>
                    <div class="w-16 h-1 bg-purple-500 mx-auto mt-4 rounded-full"></div>
                </div>
                <div class="stat-card bg-yellow-50 p-8 rounded-2xl text-center border border-yellow-100">
                    <div class="text-yellow-600 text-4xl font-bold mb-2">96%</div>
                    <div class="text-gray-600 font-medium">Patient Satisfaction</div>
                    <div class="w-16 h-1 bg-yellow-500 mx-auto mt-4 rounded-full"></div>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="flex flex-col lg:flex-row items-center">
                <div class="lg:w-1/2 mb-12 lg:mb-0 lg:pr-10">
                    <h2 class="text-4xl font-bold text-gray-800 mb-6">Our Mission & Vision</h2>
                    <p class="text-gray-600 mb-6 text-lg leading-relaxed">At New Life Specialist Hospital, we are dedicated to providing exceptional psychiatric rehabilitation services that empower individuals to overcome mental health challenges and reclaim their lives with dignity and purpose.</p>
                    <p class="text-gray-600 mb-8 text-lg leading-relaxed">Our vision is to be the leading center for psychiatric rehabilitation, recognized globally for our innovative treatment approaches, compassionate care, and outstanding patient outcomes.</p>
                    <div class="flex space-x-4">
                        <a href="#services" class="btn-primary text-white px-8 py-3 rounded-lg font-bold text-lg">Our Services</a>
                        <a href="#contact" class="btn-secondary text-white px-8 py-3 rounded-lg font-bold text-lg">Contact Us</a>
                    </div>
                </div>
                <div class="lg:w-1/2">
                    <div class="bg-white rounded-2xl shadow-xl overflow-hidden card-hover">
                        <div class="relative">
                            <img src="https://images.unsplash.com/photo-1551601651-2a8555f1a136?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Modern hospital facility" class="w-full h-80 object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-black to-transparent opacity-50"></div>
                            <div class="absolute bottom-0 left-0 p-6 text-white">
                                <h3 class="text-2xl font-bold">State-of-the-Art Facilities</h3>
                                <p class="mt-2">Therapeutic environments designed to promote healing</p>
                            </div>
                        </div>
                        <div class="p-6">
                            <div class="flex justify-between items-center">
                                <div>
                                    <h4 class="text-xl font-bold text-gray-800 mb-2">Award-Winning Care</h4>
                                    <p class="text-gray-600">Recognized for excellence in mental healthcare innovation</p>
                                </div>
                                <div class="bg-yellow-100 text-yellow-800 px-3 py-1 rounded-full text-sm font-bold">
                                    #1 Rated
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section id="services" class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Our Comprehensive Services</h2>
                <p class="text-xl text-gray-600">We offer specialized psychiatric rehabilitation programs tailored to individual needs, utilizing evidence-based approaches for sustainable recovery.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-8">
                        <div class="feature-icon bg-blue-100 text-blue-600 mx-auto">
                            <i class="fas fa-brain text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Psychological Assessments</h3>
                        <p class="text-gray-600 mb-6 text-center">Comprehensive diagnostic evaluations using advanced assessment tools to create personalized treatment plans.</p>
                        <ul class="text-gray-600 space-y-2 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Neuropsychological testing
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Personality assessments
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Cognitive functioning evaluation
                            </li>
                        </ul>
                        <a href="#" class="block text-center btn-primary text-white py-3 rounded-lg font-medium">Learn More</a>
                    </div>
                </div>

                <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-8">
                        <div class="feature-icon bg-green-100 text-green-600 mx-auto">
                            <i class="fas fa-users text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Therapeutic Programs</h3>
                        <p class="text-gray-600 mb-6 text-center">Individual and group therapy sessions utilizing evidence-based approaches for sustainable recovery.</p>
                        <ul class="text-gray-600 space-y-2 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Cognitive Behavioral Therapy
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Dialectical Behavior Therapy
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Trauma-informed therapy
                            </li>
                        </ul>
                        <a href="#" class="block text-center btn-secondary text-white py-3 rounded-lg font-medium">Learn More</a>
                    </div>
                </div>

                <div class="card-hover bg-white rounded-2xl shadow-lg overflow-hidden border border-gray-100">
                    <div class="p-8">
                        <div class="feature-icon bg-purple-100 text-purple-600 mx-auto">
                            <i class="fas fa-home text-3xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-800 mb-4 text-center">Rehabilitation & Reintegration</h3>
                        <p class="text-gray-600 mb-6 text-center">Structured programs focused on developing life skills and facilitating successful community reintegration.</p>
                        <ul class="text-gray-600 space-y-2 mb-6">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Life skills training
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Vocational rehabilitation
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-green-500 mr-2"></i>
                                Social integration support
                            </li>
                        </ul>
                        <a href="#" class="block text-center btn-accent text-white py-3 rounded-lg font-medium">Learn More</a>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#" class="inline-flex items-center text-blue-600 font-bold text-lg">
                    View All Services <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Team Section -->
    <section id="team" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Meet Our Expert Team</h2>
                <p class="text-xl text-gray-600">Our multidisciplinary team of mental health professionals brings together diverse expertise to provide comprehensive, personalized care.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8" id="teamContainer">
                <!-- Team members will be dynamically loaded here -->
                <div class="text-center py-8">
                    <div class="loader-spinner mx-auto mb-4"></div>
                    <p class="text-gray-600">Loading our expert team...</p>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="#" class="btn-primary text-white px-8 py-3 rounded-lg font-bold text-lg">View All Team Members</a>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials" class="section-padding bg-white">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Patient Success Stories</h2>
                <p class="text-xl text-gray-600">Hear from individuals whose lives have been transformed through our comprehensive rehabilitation programs.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="testimonial-card bg-gray-50 p-8 rounded-2xl border border-gray-200">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 mr-4">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-lg">James Wilson</h4>
                            <p class="text-gray-600">Completed treatment, 2023</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic text-lg">"The compassionate care and personalized treatment plan at New Life Hospital gave me the tools I needed to rebuild my life. I'm now back with my family and pursuing my career goals with renewed confidence."</p>
                    <div class="flex mt-6">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="testimonial-card bg-gray-50 p-8 rounded-2xl border border-gray-200">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center text-green-600 mr-4">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-lg">Maria Garcia</h4>
                            <p class="text-gray-600">Completed treatment, 2024</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic text-lg">"The multidisciplinary approach made all the difference. My therapist, psychiatrist, and occupational therapist worked together seamlessly to address all aspects of my recovery. I've never felt more supported."</p>
                    <div class="flex mt-6">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>

                <div class="testimonial-card bg-gray-50 p-8 rounded-2xl border border-gray-200">
                    <div class="flex items-center mb-6">
                        <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center text-purple-600 mr-4">
                            <i class="fas fa-user text-2xl"></i>
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800 text-lg">David Thompson</h4>
                            <p class="text-gray-600">Family member of patient</p>
                        </div>
                    </div>
                    <p class="text-gray-600 italic text-lg">"As a family member, I appreciated the education and support we received. The staff helped us understand how to best support our son's recovery journey. We're forever grateful for the transformation we've witnessed."</p>
                    <div class="flex mt-6">
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                        <i class="fas fa-star text-yellow-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gradient-to-r from-blue-600 to-green-600 text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-black opacity-10"></div>
        <div class="container mx-auto px-4 text-center relative z-10">
            <h2 class="text-4xl font-bold mb-4">Ready to Begin the Journey to Recovery?</h2>
            <p class="text-xl max-w-2xl mx-auto mb-8 opacity-90">Contact us today to learn more about our award-winning programs or to schedule a confidential assessment with our specialists.</p>
            <div class="flex flex-col sm:flex-row justify-center space-y-4 sm:space-y-0 sm:space-x-4">
                <a href="tel:5551234357" class="bg-white text-blue-600 px-8 py-4 rounded-lg font-bold text-lg hover:bg-gray-100 transition duration-300 transform hover:-translate-y-1">Call Now: (555) 123-HELP</a>
                <a href="#contact" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-blue-600 transition duration-300 transform hover:-translate-y-1">Schedule a Consultation</a>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="section-padding bg-gray-50">
        <div class="container mx-auto px-4">
            <div class="text-center max-w-3xl mx-auto mb-16">
                <h2 class="text-4xl font-bold text-gray-800 mb-4">Contact Us</h2>
                <p class="text-xl text-gray-600">Get in touch with our team to learn more about our services or schedule an appointment.</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-8">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Send Us a Message</h3>
                        <!-- Updated form with action and method attributes -->
                        <form action="../app/controllers/ConsultationController.php" method="POST" id="contactForm">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <div>
                                    <label for="firstName" class="block text-gray-700 font-medium mb-2">First Name</label>
                                    <input type="text" id="firstName" name="firstName" class="form-input" required>
                                </div>
                                <div>
                                    <label for="lastName" class="block text-gray-700 font-medium mb-2">Last Name</label>
                                    <input type="text" id="lastName" name="lastName" class="form-input" required>
                                </div>
                            </div>
                            <div class="mb-6">
                                <label for="email" class="block text-gray-700 font-medium mb-2">Email Address</label>
                                <input type="email" id="email" name="email" class="form-input" required>
                            </div>
                            <div class="mb-6">
                                <label for="phone" class="block text-gray-700 font-medium mb-2">Phone Number</label>
                                <input type="tel" id="phone" name="phone" class="form-input">
                            </div>
                            <div class="mb-6">
                                <label for="service" class="block text-gray-700 font-medium mb-2">Service Interested In</label>
                                <select id="service" name="service" class="form-input" required>
                                    <option value="">Select a service</option>
                                    <option value="psychological_assessments">Psychological Assessments</option>
                                    <option value="therapeutic_programs">Therapeutic Programs</option>
                                    <option value="rehabilitation">Rehabilitation & Reintegration</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="mb-6">
                                <label for="message" class="block text-gray-700 font-medium mb-2">Message</label>
                                <textarea id="message" name="message" rows="5" class="form-input" required></textarea>
                            </div>
                            <button type="submit" id="submitBtn" class="btn-primary text-white w-full py-3 rounded-lg font-bold text-lg flex items-center justify-center">
                                <span id="submitText">Send Message</span>
                                <div id="submitSpinner" class="hidden ml-2">
                                    <svg class="animate-spin h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </div>
                            </button>
                        </form>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-2xl shadow-lg p-8 h-full">
                        <h3 class="text-2xl font-bold text-gray-800 mb-6">Get In Touch</h3>
                        <div class="space-y-6">
                            <div class="flex items-start">
                                <div class="bg-blue-100 text-blue-600 p-3 rounded-lg mr-4">
                                    <i class="fas fa-map-marker-alt text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">Our Location</h4>
                                    <p class="text-gray-600">123 Wellness Avenue, Health District, City 10001</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-green-100 text-green-600 p-3 rounded-lg mr-4">
                                    <i class="fas fa-phone text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">Phone Number</h4>
                                    <p class="text-gray-600">(555) 123-HELP (4357)</p>
                                    <p class="text-gray-500 text-sm">24/7 Crisis Line Available</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-purple-100 text-purple-600 p-3 rounded-lg mr-4">
                                    <i class="fas fa-envelope text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">Email Address</h4>
                                    <p class="text-gray-600">info@newlifehospital.com</p>
                                    <p class="text-gray-500 text-sm">We respond within 24 hours</p>
                                </div>
                            </div>

                            <div class="flex items-start">
                                <div class="bg-yellow-100 text-yellow-600 p-3 rounded-lg mr-4">
                                    <i class="fas fa-clock text-xl"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-gray-800 text-lg mb-1">Office Hours</h4>
                                    <p class="text-gray-600">Monday - Friday: 8:00 AM - 8:00 PM</p>
                                    <p class="text-gray-600">Saturday: 9:00 AM - 5:00 PM</p>
                                    <p class="text-gray-600">Sunday: Emergency Services Only</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <h4 class="font-bold text-gray-800 text-lg mb-4">Follow Us</h4>
                            <div class="flex space-x-4">
                                <a href="#" class="bg-blue-600 text-white p-3 rounded-lg hover:bg-blue-700 transition">
                                    <i class="fab fa-facebook-f"></i>
                                </a>
                                <a href="#" class="bg-blue-400 text-white p-3 rounded-lg hover:bg-blue-500 transition">
                                    <i class="fab fa-twitter"></i>
                                </a>
                                <a href="#" class="bg-blue-800 text-white p-3 rounded-lg hover:bg-blue-900 transition">
                                    <i class="fab fa-linkedin-in"></i>
                                </a>
                                <a href="#" class="bg-pink-600 text-white p-3 rounded-lg hover:bg-pink-700 transition">
                                    <i class="fab fa-instagram"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white pt-12 pb-6">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 mb-8">
                <div>
                    <div class="flex items-center mb-4">
                        <div class="bg-blue-600 text-white p-3 rounded-lg mr-3">
                            <i class="fas fa-heartbeat"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-lg">New Life Specialist Hospital</h3>
                            <p class="text-gray-400 text-sm">Award-Winning Psychiatric Rehabilitation</p>
                        </div>
                    </div>
                    <p class="text-gray-400 mb-4">Providing exceptional psychiatric rehabilitation services with compassion, expertise, and innovative treatment approaches.</p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-linkedin-in"></i></a>
                        <a href="#" class="text-gray-400 hover:text-white transition"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-gray-400 hover:text-white transition">Home</a></li>
                        <li><a href="#about" class="text-gray-400 hover:text-white transition">About Us</a></li>
                        <li><a href="#services" class="text-gray-400 hover:text-white transition">Our Services</a></li>
                        <li><a href="#team" class="text-gray-400 hover:text-white transition">Our Team</a></li>
                        <li><a href="#testimonials" class="text-gray-400 hover:text-white transition">Success Stories</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Our Services</h4>
                    <ul class="space-y-2 text-gray-400">
                        <li><a href="#" class="hover:text-white transition">Psychological Assessments</a></li>
                        <li><a href="#" class="hover:text-white transition">Therapeutic Programs</a></li>
                        <li><a href="#" class="hover:text-white transition">Rehabilitation</a></li>
                        <li><a href="#" class="hover:text-white transition">Medication Management</a></li>
                        <li><a href="#" class="hover:text-white transition">Family Support</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="font-bold text-lg mb-4">Newsletter</h4>
                    <p class="text-gray-400 mb-4">Subscribe to receive updates on mental health resources and hospital news.</p>
                    <form class="flex">
                        <input type="email" placeholder="Your email" class="bg-gray-700 text-white px-4 py-3 rounded-l-lg w-full focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button type="submit" class="bg-blue-600 text-white px-4 py-3 rounded-r-lg hover:bg-blue-700 transition">Subscribe</button>
                    </form>
                </div>
            </div>

            <div class="pt-8 border-t border-gray-700 text-center text-gray-400 text-sm">
                <p>&copy; 2025 New Life Specialist Hospital. All rights reserved. | <a href="#" class="hover:text-white transition">Privacy Policy</a> | <a href="#" class="hover:text-white transition">Terms of Service</a></p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const mobileMenu = document.getElementById('mobileMenu');

            mobileMenuBtn.addEventListener('click', function() {
                mobileMenu.classList.toggle('hidden');
            });

            // Smooth scrolling for navigation links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();

                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;

                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 80,
                            behavior: 'smooth'
                        });

                        // Close mobile menu if open
                        mobileMenu.classList.add('hidden');
                    }
                });
            });

            // Form submission handling
            const contactForm = document.getElementById('contactForm');
            const submitBtn = document.getElementById('submitBtn');
            const submitText = document.getElementById('submitText');
            const submitSpinner = document.getElementById('submitSpinner');

            if (contactForm) {
                contactForm.addEventListener('submit', function(e) {
                    // Prevent default form submission
                    e.preventDefault();

                    // Disable the submit button and show loading state
                    submitBtn.disabled = true;
                    submitText.textContent = 'Sending...';
                    submitSpinner.classList.remove('hidden');

                    // Store original button styles
                    const originalBackground = submitBtn.style.backgroundColor;
                    const originalCursor = submitBtn.style.cursor;

                    // Apply disabled styles
                    submitBtn.style.backgroundColor = '#9ca3af';
                    submitBtn.style.cursor = 'not-allowed';

                    // Create a temporary form data object
                    const formData = new FormData(contactForm);

                    // Submit the form programmatically after a short delay to show the loading state
                    setTimeout(() => {
                        // Programmatically submit the form
                        const xhr = new XMLHttpRequest();
                        xhr.open('POST', contactForm.action, true);
                        xhr.onreadystatechange = function() {
                            if (xhr.readyState === 4) {
                                if (xhr.status === 200) {
                                    // Success - form was submitted
                                    submitText.textContent = 'Message Sent!';
                                    submitBtn.style.backgroundColor = '#10b981'; // Green color

                                    // Optionally reset the form after successful submission
                                    setTimeout(() => {
                                        contactForm.reset();
                                        // Reset button to original state after 2 seconds
                                        submitBtn.disabled = false;
                                        submitText.textContent = 'Send Message';
                                        submitSpinner.classList.add('hidden');
                                        submitBtn.style.backgroundColor = originalBackground;
                                        submitBtn.style.cursor = originalCursor;
                                    }, 2000);

                                } else {
                                    // Error handling
                                    submitText.textContent = 'Error - Try Again';
                                    submitBtn.style.backgroundColor = '#ef4444'; // Red color

                                    // Reset button after 3 seconds
                                    setTimeout(() => {
                                        submitBtn.disabled = false;
                                        submitText.textContent = 'Send Message';
                                        submitSpinner.classList.add('hidden');
                                        submitBtn.style.backgroundColor = originalBackground;
                                        submitBtn.style.cursor = originalCursor;
                                    }, 3000);
                                }
                            }
                        };

                        // Send the form data
                        xhr.send(formData);

                    }, 1000); // 1 second delay to ensure user sees the loading state
                });
            }

            // Loader functions
            function showLoader(message = 'Please wait while we update the status...') {
                document.getElementById('loaderMessage').textContent = message;
                document.getElementById('loaderOverlay').style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent scrolling
            }

            function hideLoader() {
                document.getElementById('loaderOverlay').style.display = 'none';
                document.body.style.overflow = ''; // Restore scrolling
            }

            // Mobile action buttons functionality
            const mobileActions = document.getElementById('mobileActions');
            const mobileUpdateBtn = document.getElementById('mobileUpdateBtn');
            const mobileDeleteBtn = document.getElementById('mobileDeleteBtn');
            const mobileCancelBtn = document.getElementById('mobileCancelBtn');

            // Example function to show mobile actions (you'll need to integrate this with your actual admin interface)
            function showMobileActions(consultationId) {
                mobileActions.classList.add('active');

                // Set up event listeners for mobile buttons
                mobileUpdateBtn.onclick = function() {
                    updateConsultationStatus(consultationId);
                };

                mobileDeleteBtn.onclick = function() {
                    deleteConsultation(consultationId);
                };

                mobileCancelBtn.onclick = function() {
                    hideMobileActions();
                };
            }

            function hideMobileActions() {
                mobileActions.classList.remove('active');
            }

            // Example functions for consultation actions
            function updateConsultationStatus(consultationId) {
                showLoader('Updating consultation status...');

                // Disable buttons during update
                const buttons = document.querySelectorAll('.action-buttons button, .mobile-actions .action-btn');
                buttons.forEach(btn => btn.disabled = true);

                // Simulate API call - replace with your actual API call
                setTimeout(() => {
                    // Your actual update logic here
                    console.log('Updating consultation:', consultationId);

                    hideLoader();
                    hideMobileActions();

                    // Re-enable buttons
                    buttons.forEach(btn => btn.disabled = false);

                    // Show success message
                    alert('Status updated successfully!');
                }, 2000);
            }

            function deleteConsultation(consultationId) {
                if (confirm('Are you sure you want to delete this consultation?')) {
                    showLoader('Deleting consultation...');

                    // Disable buttons during deletion
                    const buttons = document.querySelectorAll('.action-buttons button, .mobile-actions .action-btn');
                    buttons.forEach(btn => btn.disabled = true);

                    // Simulate API call - replace with your actual API call
                    setTimeout(() => {
                        // Your actual delete logic here
                        console.log('Deleting consultation:', consultationId);

                        hideLoader();
                        hideMobileActions();

                        // Re-enable buttons
                        buttons.forEach(btn => btn.disabled = false);

                        // Show success message and reload or remove the item
                        alert('Consultation deleted successfully!');
                    }, 2000);
                }
            }

            // Example: Show mobile actions when a consultation is selected on mobile
            // You'll need to integrate this with your actual consultation selection logic
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    const consultationItem = e.target.closest('.consultation-item');
                    if (consultationItem) {
                        const consultationId = consultationItem.dataset.id;
                        showMobileActions(consultationId);
                    }
                }
            });

            // Hide mobile actions when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 &&
                    !e.target.closest('.consultation-item') &&
                    !e.target.closest('.mobile-actions')) {
                    hideMobileActions();
                }
            });
        });
    </script>

    <script>
        // Function to fetch and display team members
        function loadTeamMembers() {
            const teamContainer = document.getElementById('teamContainer');

            // Show loading state
            teamContainer.innerHTML = `
        <div class="text-center py-8 col-span-full">
            <div class="loader-spinner mx-auto mb-4"></div>
            <p class="text-gray-600">Loading our expert team...</p>
        </div>
    `;

            // Fetch team members from the server
            fetch('../app/controllers/TeamController.php?action=getRandomStaff')
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.json();
                })
                .then(staffMembers => {
                    // Clear the container
                    teamContainer.innerHTML = '';

                    // Display each staff member
                    staffMembers.forEach(member => {
                        const teamCard = createTeamCard(member);
                        teamContainer.appendChild(teamCard);
                    });
                })
                .catch(error => {
                    console.error('Error loading team members:', error);
                    teamContainer.innerHTML = `
                <div class="text-center py-8 col-span-full">
                    <i class="fas fa-exclamation-triangle text-yellow-500 text-4xl mb-4"></i>
                    <p class="text-gray-600">Unable to load team members. Please try again later.</p>
                    <button onclick="loadTeamMembers()" class="btn-primary text-white px-4 py-2 rounded-lg mt-4">
                        <i class="fas fa-redo mr-2"></i>Retry
                    </button>
                </div>
            `;
                });
        }

        // Function to create a team card HTML element
        function createTeamCard(member) {
            const card = document.createElement('div');
            card.className = 'bg-white rounded-2xl shadow-lg overflow-hidden text-center card-hover';

            // Determine color scheme based on department or specialization
            const colorScheme = getColorScheme(member.department);

            // Generate social media links HTML if available
            let socialLinksHtml = '';
            const hasSocialLinks = member.linkedin_url || member.twitter_url || member.facebook_url || member.instagram_url;

            if (hasSocialLinks) {
                socialLinksHtml = `
            <div class="flex justify-center space-x-4 mt-4">
                ${member.linkedin_url ? `<a href="${member.linkedin_url}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-blue-600 transition duration-200" title="LinkedIn"><i class="fab fa-linkedin-in"></i></a>` : ''}
                ${member.twitter_url ? `<a href="${member.twitter_url}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-blue-400 transition duration-200" title="Twitter"><i class="fab fa-twitter"></i></a>` : ''}
                ${member.facebook_url ? `<a href="${member.facebook_url}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-blue-800 transition duration-200" title="Facebook"><i class="fab fa-facebook-f"></i></a>` : ''}
                ${member.instagram_url ? `<a href="${member.instagram_url}" target="_blank" rel="noopener noreferrer" class="text-gray-400 hover:text-pink-600 transition duration-200" title="Instagram"><i class="fab fa-instagram"></i></a>` : ''}
            </div>
        `;
            }

            card.innerHTML = `
        <div class="h-64 bg-gradient-to-br ${colorScheme.gradient} flex items-center justify-center relative overflow-hidden">
            <i class="${getStaffIcon(member.department)} text-8xl text-white opacity-80"></i>
            <div class="absolute bottom-0 left-0 right-0 h-16 bg-gradient-to-t ${colorScheme.dark} to-transparent"></div>
        </div>
        <div class="p-6">
            <h3 class="text-xl font-bold text-gray-800 mb-1">${escapeHtml(member.full_name)}</h3>
            <p class="${colorScheme.text} font-medium mb-3">${escapeHtml(member.specialization)}</p>
            <p class="text-gray-600 text-sm mb-4">${escapeHtml(member.qualification)}</p>
            ${socialLinksHtml}
        </div>
    `;

            return card;
        }

        // Helper function to determine color scheme based on department
        function getColorScheme(department) {
            const departmentLower = department ? department.toLowerCase() : '';

            if (departmentLower.includes('psychiatry') || departmentLower.includes('doctor')) {
                return {
                    gradient: 'from-blue-400 to-blue-600',
                    dark: 'from-blue-600',
                    text: 'text-blue-600',
                    hover: 'text-blue-500'
                };
            } else if (departmentLower.includes('nursing') || departmentLower.includes('nurse')) {
                return {
                    gradient: 'from-green-400 to-green-600',
                    dark: 'from-green-600',
                    text: 'text-green-600',
                    hover: 'text-green-500'
                };
            } else if (departmentLower.includes('therapy') || departmentLower.includes('therapist')) {
                return {
                    gradient: 'from-purple-400 to-purple-600',
                    dark: 'from-purple-600',
                    text: 'text-purple-600',
                    hover: 'text-purple-500'
                };
            } else {
                return {
                    gradient: 'from-yellow-400 to-yellow-600',
                    dark: 'from-yellow-600',
                    text: 'text-yellow-600',
                    hover: 'text-yellow-500'
                };
            }
        }

        // Helper function to get appropriate icon based on department
        function getStaffIcon(department) {
            const departmentLower = department ? department.toLowerCase() : '';

            if (departmentLower.includes('psychiatry') || departmentLower.includes('doctor')) {
                return 'fas fa-user-md';
            } else if (departmentLower.includes('nursing') || departmentLower.includes('nurse')) {
                return 'fas fa-user-nurse';
            } else if (departmentLower.includes('therapy') || departmentLower.includes('therapist')) {
                return 'fas fa-hands-helping';
            } else if (departmentLower.includes('pharmacy')) {
                return 'fas fa-pills';
            } else if (departmentLower.includes('laboratory') || departmentLower.includes('lab')) {
                return 'fas fa-microscope';
            } else if (departmentLower.includes('finance') || departmentLower.includes('accounting')) {
                return 'fas fa-calculator';
            } else {
                return 'fas fa-user-tie';
            }
        }

        // Helper function to escape HTML to prevent XSS
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }

        // Load team members when the page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadTeamMembers();
        });
    </script>

</body>

</html>
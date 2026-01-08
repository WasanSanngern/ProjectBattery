<!DOCTYPE html>
<html lang="th">

<head>

    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leo Battery</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@400;500;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    

</head>

<body class="bg-gray-100">

    <div
        x-data="{ isLoginOpen: true, isRegisterOpen: false }"
        @keydown.escape.window="isLoginOpen = false; isRegisterOpen = false"
        class="carbon-bg text-white">
        <div class="container mx-auto px-4">

            <nav>
                <div class="flex justify-between items-center h-24">
                    <div class="logo-text">
                        <a href="{{ route('home') }}">
                            <span class="font-bold text-2xl">LEO BATTERY</span>
                            <span class="block text-xs tracking-widest">SERVICE</span>
                        </a>
                    </div>
                    <div class="flex items-center space-x-2 md:space-x-6">
                        <a href="#" class="active-nav-link">Home</a>
                        <a href="#" class="nav-link">All Product</a>
                        <button @click="isLoginOpen = true" class="nav-link">Login</button>
                        <button @click="isRegisterOpen = true" class="nav-link">Register</button>
                    </div>
                </div>
            </nav>

            <main class="py-20">
                <div class="flex flex-col lg:flex-row items-center">
                    <div class="w-full lg:w-1/2 text-center lg:text-left">
                        <h1 class="text-6xl md:text-7xl font-extrabold uppercase">
                            <span class="text-yellow-400">Leo</span> Battery
                        </h1>
                        <h2 class="text-6xl md:text-7xl font-extrabold uppercase">Service</h2>
                        <p class="mt-6 max-w-md mx-auto lg:mx-0 text-gray-300">
                            The shop has specialists on hand to advise and help customers choose the right battery for their vehicle and usage patterns.
                        </p>
                        <div class="mt-8">
                            <a href="#" class="btn-view-more">
                                View More
                            </a>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 mt-12 lg:mt-0">
                        <img src="{{ asset('images/Battery13-removebg-preview.png') }}" alt="Car Battery" class="w-full h-auto">
                    </div>
                </div>
            </main>

        </div>
        <div x-show="isLoginOpen" x-transition @click.self="isLoginOpen = false" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4" style="display: none;">
            <div class="bg-white text-gray-800 rounded-lg shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold">เข้าสู่ระบบ</h3>
                    <button @click="isLoginOpen = false" class="text-gray-500 hover:text-gray-800 text-3xl">&times;</button>
                </div>
                @include('auth.partials._login-form')
            </div>
        </div>

        <div x-show="isRegisterOpen" x-transition @click.self="isRegisterOpen = false" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4" style="display: none;">
            <div class="bg-white text-gray-800 rounded-lg shadow-xl w-full max-w-md p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-2xl font-bold">ลงทะเบียน</h3>
                    <button @click="isRegisterOpen = false" class="text-gray-500 hover:text-gray-800 text-3xl">&times;</button>
                </div>
                @include('auth.partials._register-form')
            </div>
        </div>

    </div>

    <section class="bg-white text-gray-800 py-16">
        <div class="container mx-auto px-4">

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-24">
                <div class="relative h-64 rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/Wet-Cell-Battery.jpg') }}" alt="All Season Tires" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h2 class="text-white text-3xl font-bold uppercase tracking-wider">Wet Cell Battery</h2>
                    </div>
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/Semi-Sealed-Battery.jpeg') }}" alt="Summer Tires" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h2 class="text-white text-3xl font-bold uppercase tracking-wider">Semi-Sealed Battery</h2>
                    </div>
                </div>
                <div class="relative h-64 rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/Maintenance-Free-Battery.jpeg') }}" alt="Performance Tires" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                    <div class="absolute inset-0 bg-black bg-opacity-50"></div>
                    <div class="absolute inset-0 flex items-center justify-center">
                        <h2 class="text-white text-3xl font-bold uppercase tracking-wider">Maintenance-Free Battery</h2>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-gray-900 py-16">
        <div class="container mx-auto px-4">
            <h2 class="text-center text-3xl font-bold uppercase tracking-wider mb-12 text-white">
                Our Products
            </h2>

            {{-- Grid แสดงรายการสินค้า (ใส่ข้อมูลโดยตรง) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/GS BAGS LN3-DIN75-DURA.png') }}" alt="GS BAGS LN3-DIN75-DURA" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">GS BAGS LN3-DIN75-DURA</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 75 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿1,950.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/GS-DURA-LN3.png') }}" alt="GS DURA-LN3" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">GS DURA-LN3</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 75 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿3,400.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/PUMA-130D31R (PB210R)-MF-100.png') }}" alt="PUMA-130D31R (PB210R)" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">PUMA-130D31R (PB210R)</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 100 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿5,290.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/PUMA-130D31R (PB210R)-MF-100.png') }}" alt="PUMA-105D31L-MF(PG195L)" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">PUMA-105D31L-MF(PG195L)</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 87 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿4,410.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/FB-GOLD-80D26L-SMF.png') }}" alt="FB-GOLD-80D26L-SMF" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">FB-GOLD-80D26L-SMF</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 75 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿2,800.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/FB-GOLD-DIN75.png') }}" alt="FB-GOLD-DIN75" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">FB-GOLD-DIN75</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 75 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿3,100.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/AMARON-115D31R.png') }}" alt="AMARON-115D31RX" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">AMARON-115D31R</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 90 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿3,600.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

                <div class="bg-gray-800 rounded-lg overflow-hidden shadow-lg group text-white">
                    <a href="#">
                        <div class="h-56 overflow-hidden">
                            <img src="{{ asset('images/Panasonic-1.png') }}" alt="Panasonic 70B24R" class="w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-500">
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 truncate">Panasonic 70B24R</h3>
                            <p class="text-gray-400 text-sm mb-4">ความจุ: 52 Ah</p>
                            <div class="flex justify-between items-center">
                                <span class="text-2xl font-bold text-yellow-400">฿1,950.00</span>
                                <button class="bg-yellow-400 text-gray-900 font-bold py-2 px-4 rounded-lg hover:bg-yellow-300 transition">Add to Cart</button>
                            </div>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>

    <section class="bg-white text-gray-800 py-16">
        <div class="container mx-auto px-4">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-16">

                <div class="relative h-80 rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/Battery-service-and-repair.jpg') }}" alt="Battery Repair" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center p-8">
                        <h2 class="text-white text-3xl font-bold uppercase mb-4">Battery service and repair</h2>
                        <p class="text-gray-300 mb-6">
                            A service designed to help car users who are inconvenienced or do not have the knowledge to replace a car battery themselves.
                        </p>
                        <a href="#" class="border-2 border-white text-white font-bold py-2 px-6 rounded-lg hover:bg-white hover:text-black transition">
                            View More
                        </a>
                    </div>
                </div>

                <div class="relative h-80 rounded-lg overflow-hidden shadow-lg group">
                    <img src="{{ asset('images/Car Inspection Service.jpg') }}" alt="Car Inspection" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-60 flex flex-col justify-center items-center text-center p-8">
                        <h2 class="text-white text-3xl font-bold uppercase mb-4">Car Inspection Service</h2>
                        <p class="text-gray-300 mb-6">
                            Our car inspection service offers thorough and comprehensive inspections to ensure the safety and reliability of your vehicle.
                        </p>
                        <a href="#" class="border-2 border-white text-white font-bold py-2 px-6 rounded-lg hover:bg-white hover:text-black transition">
                            View More
                        </a>
                    </div>
                </div>

            </div>

            <div>
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3867.3094369108626!2d100.03787987486533!3d14.235162686208968!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30e251de8638555d%3A0x297da4ab1495955a!2z4Lil4Li14LmC4Lit4LmB4Lia4LiV4LmA4LiV4Lit4Lij4Li14LmI!5e0!3m2!1sen!2sth!4v1758016533425!5m2!1sen!2sth" width="1500" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade
                    height="450"
                    style="border:0;"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>

        </div>
    </section>

    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 5000)"
        x-show="show"
        x-transition
        class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative my-4"
        role="alert">
        <strong class="font-bold">สำเร็จ!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>

    <footer class="bg-gray-800 text-gray-400">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-5 gap-8">

                <div class="lg:col-span-1">
                    <h3 class="font-bold text-white uppercase mb-4">About</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">About us</a></li>
                        <li><a href="#" class="hover:text-white transition">Review</a></li>
                        <li><a href="#" class="hover:text-white transition">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-1">
                    <h3 class="font-bold text-white uppercase mb-4">Support</h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-white transition">How to Order</a></li>
                        <li><a href="#" class="hover:text-white transition">How to Payment</a></li>
                        <li><a href="#" class="hover:text-white transition">Order Tracking</a></li>
                    </ul>
                </div>

                <div class="lg:col-span-1">
                    <h3 class="font-bold text-white uppercase mb-4">Payment</h3>
                    <div class="flex space-x-2 mb-6">
                        {{-- Payment icons can be added here as images --}}
                        <div class="w-12 h-8 bg-white rounded flex items-center justify-center text-xs text-black">VISA</div>
                        <div class="w-12 h-8 bg-white rounded flex items-center justify-center text-xs text-black">MC</div>
                    </div>
                    <h3 class="font-bold text-white uppercase mb-4">Shipping</h3>
                    <div class="flex space-x-2">
                        {{-- Shipping icons can be added here as images --}}
                        <div class="w-12 h-8 bg-white rounded flex items-center justify-center text-xs text-black">Kerry</div>
                        <div class="w-12 h-8 bg-white rounded flex items-center justify-center text-xs text-black">EMS</div>
                    </div>
                </div>

                <div class="lg:col-span-2">
                    <h3 class="font-bold text-white uppercase mb-4">Subscribe</h3>
                    <p class="text-sm mb-4">Enter your email address to receive news and promotions.</p>
                    <form action="#" class="flex">
                        <input type="email" placeholder="Your Email Address" class="w-full px-4 py-2 text-gray-800 rounded-l-md focus:outline-none">
                        <button type="submit" class="bg-yellow-500 text-black font-bold px-6 py-2 rounded-r-md hover:bg-yellow-400 transition">
                            Subscribe
                        </button>
                    </form>
                    <div class="flex space-x-4 mt-4">
                        {{-- Social Icons --}}
                        <a href="#" aria-label="Facebook" class="hover:opacity-75 transition">
                            <img src="{{ asset('images/facebook-icon.png') }}" alt="Facebook" class="w-6 h-6">
                        </a>
                        <a href="#" aria-label="Line" class="hover:opacity-75 transition">
                            <img src="{{ asset('images/line-icon.png') }}" alt="Line" class="w-6 h-6">
                        </a>
                    </div>
                </div>

            </div>
        </div>

        <div class="bg-yellow-500 text-black">
            <div class="container mx-auto px-4 py-3 text-sm flex justify-between items-center">
                <span>Leo Battery | 2025</span>
                <span class="hidden md:inline">ProjectBattery</span>
            </div>
        </div>
    </footer>

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

</body>

</html>
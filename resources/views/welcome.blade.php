<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CoffeeTalk - Premium Coffee & Pastries</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@300;400;600&display=swap');
        
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .hero-title {
            font-family: 'Playfair Display', serif;
        }
        
        .coffee-gradient {
            background: linear-gradient(135deg, #6B4423 0%, #3E2723 100%);
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }
        
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body class="bg-amber-50">
    
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <span class="text-3xl">☕</span>
                <span class="text-2xl font-bold text-amber-900">CoffeeTalk</span>
            </div>
            <div class="hidden md:flex space-x-8">
                <a href="#home" class="text-gray-700 hover:text-amber-700 transition">Home</a>
                <a href="#products" class="text-gray-700 hover:text-amber-700 transition">Products</a>
                <a href="#about" class="text-gray-700 hover:text-amber-700 transition">About</a>
                <a href="#contact" class="text-gray-700 hover:text-amber-700 transition">Contact</a>
            </div>
            <div class="flex space-x-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="bg-amber-900 text-white px-6 py-2 rounded-full hover:bg-amber-800 transition">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="text-amber-900 hover:text-amber-700 transition">Log in</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="bg-amber-900 text-white px-6 py-2 rounded-full hover:bg-amber-800 transition">Register</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="home" class="coffee-gradient text-white py-32 fade-in">
        <div class="container mx-auto px-6 text-center">
            <h1 class="hero-title text-6xl md:text-7xl font-bold mb-6">
                Welcome to CoffeeTalk
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-amber-100 max-w-2xl mx-auto">
                Premium coffee and freshly baked pastries delivered to your doorstep
            </p>
            <div class="flex justify-center space-x-4">
                <a href="{{ route('register') }}" class="bg-amber-500 text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-amber-600 transition shadow-lg">
                    Get Started
                </a>
                <a href="#products" class="bg-white text-amber-900 px-8 py-4 rounded-full text-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                    Explore Menu
                </a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-3 gap-12">
                <div class="text-center hover-lift bg-amber-50 p-8 rounded-2xl">
                    <div class="text-6xl mb-4">☕</div>
                    <h3 class="text-2xl font-bold text-amber-900 mb-3">Premium Coffee</h3>
                    <p class="text-gray-600">Hand-selected beans from around the world, freshly roasted daily</p>
                </div>
                <div class="text-center hover-lift bg-amber-50 p-8 rounded-2xl">
                    <div class="text-6xl mb-4">🥐</div>
                    <h3 class="text-2xl font-bold text-amber-900 mb-3">Fresh Pastries</h3>
                    <p class="text-gray-600">Baked fresh every morning using traditional recipes</p>
                </div>
                <div class="text-center hover-lift bg-amber-50 p-8 rounded-2xl">
                    <div class="text-6xl mb-4">🚚</div>
                    <h3 class="text-2xl font-bold text-amber-900 mb-3">Fast Delivery</h3>
                    <p class="text-gray-600">Quick and reliable delivery right to your door</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="products" class="py-20 bg-amber-50">
        <div class="container mx-auto px-6">
            <div class="text-center mb-16">
                <h2 class="hero-title text-5xl font-bold text-amber-900 mb-4">Featured Products</h2>
                <p class="text-xl text-gray-600">Discover our most popular items</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <!-- Product 1 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <div class="h-64 bg-gradient-to-br from-amber-200 to-amber-300 flex items-center justify-center">
                        <span class="text-8xl">☕</span>
                    </div>
                    <div class="p-6">
                        <span class="bg-amber-200 text-amber-900 px-3 py-1 rounded-full text-sm font-semibold">Coffee</span>
                        <h3 class="text-2xl font-bold text-amber-900 mt-3 mb-2">Espresso Blend</h3>
                        <p class="text-gray-600 mb-4">Rich and bold espresso blend with notes of chocolate</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-amber-900">$12.99</span>
                            <button class="bg-amber-900 text-white px-6 py-2 rounded-full hover:bg-amber-800 transition">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 2 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <div class="h-64 bg-gradient-to-br from-pink-200 to-pink-300 flex items-center justify-center">
                        <span class="text-8xl">🥐</span>
                    </div>
                    <div class="p-6">
                        <span class="bg-pink-200 text-pink-900 px-3 py-1 rounded-full text-sm font-semibold">Pastry</span>
                        <h3 class="text-2xl font-bold text-amber-900 mt-3 mb-2">Butter Croissant</h3>
                        <p class="text-gray-600 mb-4">Flaky, buttery croissant baked fresh daily</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-amber-900">$4.99</span>
                            <button class="bg-amber-900 text-white px-6 py-2 rounded-full hover:bg-amber-800 transition">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Product 3 -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover-lift">
                    <div class="h-64 bg-gradient-to-br from-blue-200 to-purple-300 flex items-center justify-center">
                        <span class="text-8xl">🧁</span>
                    </div>
                    <div class="p-6">
                        <span class="bg-purple-200 text-purple-900 px-3 py-1 rounded-full text-sm font-semibold">Pastry</span>
                        <h3 class="text-2xl font-bold text-amber-900 mt-3 mb-2">Blueberry Danish</h3>
                        <p class="text-gray-600 mb-4">Sweet danish pastry with blueberry filling</p>
                        <div class="flex justify-between items-center">
                            <span class="text-2xl font-bold text-amber-900">$5.49</span>
                            <button class="bg-amber-900 text-white px-6 py-2 rounded-full hover:bg-amber-800 transition">
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-center mt-12">
                <a href="/products" class="inline-block bg-amber-900 text-white px-8 py-4 rounded-full text-lg font-semibold hover:bg-amber-800 transition shadow-lg">
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-white">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="hero-title text-5xl font-bold text-amber-900 mb-6">Our Story</h2>
                    <p class="text-lg text-gray-600 mb-4">
                        At CoffeeTalk, we believe that every cup of coffee tells a story. Since our founding, we've been committed to sourcing the finest coffee beans and crafting the most delicious pastries.
                    </p>
                    <p class="text-lg text-gray-600 mb-6">
                        Our passionate team of baristas and bakers work tirelessly to bring you an exceptional experience with every order. From bean to cup, from oven to table, quality is our promise.
                    </p>
                    <button class="bg-amber-900 text-white px-8 py-3 rounded-full hover:bg-amber-800 transition">
                        Learn More
                    </button>
                </div>
                <div class="bg-gradient-to-br from-amber-300 to-amber-500 rounded-2xl h-96 flex items-center justify-center shadow-2xl">
                    <span class="text-9xl">☕</span>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="coffee-gradient text-white py-20">
        <div class="container mx-auto px-6 text-center">
            <h2 class="hero-title text-5xl font-bold mb-6">Ready to Experience CoffeeTalk?</h2>
            <p class="text-xl mb-8 text-amber-100">Join thousands of satisfied customers today</p>
            <a href="{{ route('register') }}" class="inline-block bg-amber-500 text-white px-12 py-4 rounded-full text-lg font-semibold hover:bg-amber-600 transition shadow-lg">
                Sign Up Now
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-amber-900 text-white py-12">
        <div class="container mx-auto px-6">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4">CoffeeTalk</h3>
                    <p class="text-amber-200">Premium coffee and pastries delivered fresh</p>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Quick Links</h4>
                    <ul class="space-y-2">
                        <li><a href="#home" class="text-amber-200 hover:text-white transition">Home</a></li>
                        <li><a href="#products" class="text-amber-200 hover:text-white transition">Products</a></li>
                        <li><a href="#about" class="text-amber-200 hover:text-white transition">About</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Support</h4>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-amber-200 hover:text-white transition">FAQ</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition">Shipping</a></li>
                        <li><a href="#" class="text-amber-200 hover:text-white transition">Returns</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-lg font-semibold mb-4">Contact</h4>
                    <p class="text-amber-200">Email: hello@coffeetalk.com</p>
                    <p class="text-amber-200">Phone: (555) 123-4567</p>
                </div>
            </div>
            <div class="border-t border-amber-800 mt-8 pt-8 text-center text-amber-200">
                <p>&copy; 2025 CoffeeTalk. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>
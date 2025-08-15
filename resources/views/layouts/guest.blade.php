<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'RAHIM STEEL') }} - Dashboard</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen lg:h-screen lg:overflow-hidden flex flex-col lg:flex-row">
            <!-- Left Side - Company Information -->
            <div class="hidden lg:flex lg:w-1/2 bg-gradient-to-br from-red-600 to-red-800 text-white p-8 flex-col justify-center">
                <div class="max-w-lg">
                    <!-- Company Logo -->
                    <div class="mb-6">
                        <img class="w-24 h-auto mb-4" src="{{ asset('images/rs-logo-small.jpg') }}" alt="RAHIM STEEL Logo">
                    </div>
                    
                    <!-- Company Name -->
                    <h1 class="text-3xl font-bold mb-4">RAHIM STEEL</h1>
                    
                    <!-- Company Description -->
                    <div class="space-y-3 text-base leading-relaxed mb-6">
                        <p class="text-red-100">
                            Leading manufacturer and supplier of high-quality steel products, serving industries worldwide with excellence and reliability.
                        </p>
                        
                        <p class="text-red-100">
                            With decades of experience in the steel industry, we provide innovative solutions and superior products that meet the highest standards of quality and safety.
                        </p>
                    </div>
                    
                    <!-- Company Stats -->
                    <div class="grid grid-cols-3 gap-4 mb-6 pt-4 border-t border-red-500">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">25+</div>
                            <div class="text-red-200 text-xs">Years Experience</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">50+</div>
                            <div class="text-red-200 text-xs">Countries Served</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-white">1000+</div>
                            <div class="text-red-200 text-xs">Happy Clients</div>
                        </div>
                    </div>
                    
                    <!-- Contact Info -->
                    <div class="pt-4 border-t border-red-500">
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 mr-2 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span class="text-red-200 text-sm">123 Steel Avenue, Industrial District</span>
                        </div>
                        <div class="flex items-center mb-2">
                            <svg class="w-4 h-4 mr-2 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            <span class="text-red-200 text-sm">+1 (555) 123-4567</span>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2 text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            <span class="text-red-200 text-sm">info@rahimsteel.com</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Right Side - Form Content -->
            <div class="w-full lg:w-1/2 flex items-center justify-center p-6 lg:p-8 bg-gray-50">
                <div class="w-full max-w-sm">
                    <!-- Mobile Logo (visible only on small screens) -->
                    <div class="lg:hidden text-center mb-6">
                        <img class="w-20 h-auto mx-auto mb-3" src="{{ asset('images/rs-logo-small.jpg') }}" alt="RAHIM STEEL Logo">
                        <h2 class="text-xl font-bold text-gray-900">RAHIM STEEL</h2>
                    </div>
                    
                    <!-- Form Content -->
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>

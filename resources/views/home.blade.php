@extends('layouts.app')

@section('title', 'NM Water Testing Laboratory - Professional Water Testing Services')
@section('description', 'Professional water testing laboratory in Johannesburg. Fast, reliable, and affordable water testing services for municipalities, industries, and individuals.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-royal-blue to-water-blue text-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h1 class="text-4xl md:text-5xl font-bold mb-6">
                    Water Quality Assured - Professional Testing You Can Trust
                </h1>
                <p class="text-xl mb-8 text-blue-100">
                    Modern analytical facility ensuring safe, sustainable, and compliant water solutions across South Africa
                </p>
                <div class="space-y-4 mb-8">
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-success-green mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Fast turnaround times</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-success-green mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>SANAS accreditation in progress</span>
                    </div>
                    <div class="flex items-center">
                        <svg class="w-6 h-6 text-success-green mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span>Advanced testing equipment and methods</span>
                    </div>
                </div>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('contact') }}" class="btn-primary bg-white text-royal-blue hover:bg-gray-100">
                        Get Your Water Tested
                    </a>
                    <a href="{{ route('services') }}" class="btn-outline border-white text-white hover:bg-white hover:text-royal-blue">
                        View Our Services
                    </a>
                </div>
            </div>
            <div class="flex justify-center">
                <div class="w-full max-w-md h-80 bg-white/10 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <svg class="w-24 h-24 mx-auto mb-4 text-white/60" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-white/60">Hero Image/Video Placeholder</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Services Overview Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-charcoal-black mb-4">
                Comprehensive Water Testing for All Your Needs
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                From drinking water safety to industrial compliance, we provide reliable testing across multiple water matrices with internationally benchmarked methods.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Service Card 1 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-royal-blue rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Drinking Water Analysis</h3>
                <p class="text-gray-600 mb-4">Comprehensive testing for tap water quality, compliance with SANS 241 standards, and microbiological safety.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
            
            <!-- Service Card 2 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-water-blue rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Industrial & Municipal Testing</h3>
                <p class="text-gray-600 mb-4">Specialized testing for industrial facilities, municipal water systems, and regulatory compliance requirements.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
            
            <!-- Service Card 3 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-success-green rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Agricultural Water Testing</h3>
                <p class="text-gray-600 mb-4">Borehole water quality assessment, mineral content analysis, and contamination detection for agricultural use.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
            
            <!-- Service Card 4 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-light-blue rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Recreational Water Testing</h3>
                <p class="text-gray-600 mb-4">Swimming pool water analysis, spa and hot tub testing, and public recreation facility compliance.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
            
            <!-- Service Card 5 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-royal-blue rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Environmental Monitoring</h3>
                <p class="text-gray-600 mb-4">Rivers and dams water quality assessment, environmental impact evaluation, and seasonal monitoring programs.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
            
            <!-- Service Card 6 -->
            <div class="bg-white rounded-lg shadow-lg p-6 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-water-blue rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-3">Packaged Water Analysis</h3>
                <p class="text-gray-600 mb-4">Bottled water quality verification, reverse osmosis system testing, and product quality assurance.</p>
                <a href="{{ route('services') }}" class="text-royal-blue hover:text-blue-700 font-semibold">Learn More →</a>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose NM Water Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-charcoal-black mb-4">
                Your Trusted Water Testing Partner
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We combine advanced technology with professional expertise to deliver accurate results you can trust.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-royal-blue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Fast Results</h3>
                <p class="text-gray-600">Quick turnaround times for urgent testing needs</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-water-blue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Advanced Equipment</h3>
                <p class="text-gray-600">ICP-OES, UV Spectrophotometer, modern filtration systems</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-success-green rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Experienced Team</h3>
                <p class="text-gray-600">Professional and competent analysts</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-light-blue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Transparent Reporting</h3>
                <p class="text-gray-600">Clear, easy-to-understand results</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-royal-blue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Affordable Pricing</h3>
                <p class="text-gray-600">Flexible service plans for all budgets</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-water-blue rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-charcoal-black mb-2">Quality Assured</h3>
                <p class="text-gray-600">Working toward SANAS accreditation</p>
            </div>
        </div>
    </div>
</section>

<!-- Client Types Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-charcoal-black mb-4">
                Serving Diverse Water Testing Needs
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                From individual homeowners to large industrial facilities, we provide comprehensive water testing solutions for every client type.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-royal-blue rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Municipalities & Water Boards</h3>
                <p class="text-gray-600">Compliance testing and regulatory monitoring for public water systems</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-water-blue rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Industrial Facilities</h3>
                <p class="text-gray-600">Process water optimization and effluent compliance testing</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-success-green rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Agricultural Operations</h3>
                <p class="text-gray-600">Borehole water quality assessment for farming and irrigation</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-light-blue rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Private Homeowners</h3>
                <p class="text-gray-600">Drinking water safety testing for residential properties</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-royal-blue rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Schools & Hospitals</h3>
                <p class="text-gray-600">Water safety compliance for educational and healthcare facilities</p>
            </div>
            
            <div class="bg-white rounded-lg p-6 text-center shadow-lg">
                <div class="w-16 h-16 bg-water-blue rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-charcoal-black mb-2">Environmental Consultants</h3>
                <p class="text-gray-600">Environmental impact assessment and monitoring services</p>
            </div>
        </div>
    </div>
</section>

<!-- Contact CTA Section -->
<section class="py-16 bg-gradient-to-r from-royal-blue to-water-blue text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">
                Ready to Test Your Water?
            </h2>
            <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
                Contact us today for fast, reliable, and affordable water testing services. Multiple ways to reach us.
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('contact') }}" class="btn-primary bg-white text-royal-blue hover:bg-gray-100">
                    Get Your Quote
                </a>
                <a href="tel:+27609462930" class="btn-outline border-white text-white hover:bg-white hover:text-royal-blue">
                    Call Now: +27 60 946 2930
                </a>
                <a href="https://wa.me/27609462930" class="btn-outline border-white text-white hover:bg-white hover:text-royal-blue">
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

@extends('layouts.app')

@section('title', 'Our Services - NM Water Testing Laboratory')
@section('description', 'Comprehensive water testing services including drinking water analysis, industrial testing, agricultural water testing, and environmental monitoring.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Comprehensive Water Testing & Analysis Services
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                From drinking water safety to industrial compliance, we provide reliable testing across multiple water matrices with internationally benchmarked methods.
            </p>
        </div>
    </div>
</section>

<!-- Water Matrices Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Water Matrices We Test
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our comprehensive testing services cover all types of water sources and applications.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Drinking Water Testing -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Drinking Water Testing</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Tap water quality analysis</li>
                    <li>• Compliance with SANS 241 standards</li>
                    <li>• Microbiological and chemical safety testing</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Homeowners, businesses, municipalities</p>
            </div>
            
            <!-- Groundwater Analysis -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Groundwater Analysis</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Borehole water quality assessment</li>
                    <li>• Mineral content analysis</li>
                    <li>• Contamination detection</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Private wells, agricultural use, industrial extraction</p>
            </div>
            
            <!-- Surface Water Monitoring -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Surface Water Monitoring</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Rivers and dams water quality</li>
                    <li>• Environmental impact assessment</li>
                    <li>• Seasonal monitoring programs</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Environmental consultants, municipalities, researchers</p>
            </div>
            
            <!-- Industrial Effluent Testing -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Industrial Effluent Testing</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Wastewater discharge compliance</li>
                    <li>• Environmental regulation adherence</li>
                    <li>• Process water optimization</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Manufacturing facilities, treatment plants</p>
            </div>
            
            <!-- Recreational Water Safety -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Recreational Water Safety</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Swimming pool water analysis</li>
                    <li>• Spa and hot tub testing</li>
                    <li>• Public recreation facility compliance</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Hotels, gyms, public pools, residential pools</p>
            </div>
            
            <!-- Packaged Water Analysis -->
            <div class="bg-white rounded-lg shadow-lg p-6 border border-gray-200 hover:shadow-xl transition-shadow duration-300">
                <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-3">Packaged Water Analysis</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Bottled water quality verification</li>
                    <li>• Reverse osmosis system testing</li>
                    <li>• Product quality assurance</li>
                </ul>
                <p class="text-sm font-semibold text-blue-600">Ideal for: Water bottling companies, RO system owners</p>
            </div>
        </div>
    </div>
</section>

<!-- Parameters We Analyze Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Parameters We Analyze
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                Our comprehensive testing covers all essential water quality parameters using advanced analytical methods.
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Microbiological Testing -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="w-16 h-16 bg-red-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Microbiological Testing</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Total Coliforms</li>
                    <li>• Escherichia coli (E. coli)</li>
                    <li>• Faecal Coliforms</li>
                    <li>• Heterotrophic Plate Count</li>
                </ul>
                <p class="text-sm text-gray-500">
                    <strong>Why it matters:</strong> Detects harmful bacteria that can cause waterborne diseases
                </p>
            </div>
            
            <!-- Chemical Analysis -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="w-16 h-16 bg-yellow-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Chemical Analysis</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• <strong>Basic Chemistry:</strong> pH, Conductivity, TDS</li>
                    <li>• <strong>Organic Compounds:</strong> COD, BOD, TOC</li>
                    <li>• <strong>Nutrients:</strong> Nitrates, Ammonia, Fluoride</li>
                    <li>• <strong>Minerals:</strong> Hardness, Alkalinity, Chloride</li>
                    <li>• <strong>Trace Metals:</strong> Lead, Cadmium, Chromium, Arsenic</li>
                </ul>
                <p class="text-sm text-gray-500">
                    <strong>Why it matters:</strong> Ensures water meets health standards and identifies contamination
                </p>
            </div>
            
            <!-- Physical Testing -->
            <div class="bg-white rounded-lg shadow-lg p-6">
                <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-4">Physical Testing</h3>
                <ul class="text-gray-600 space-y-2 mb-4">
                    <li>• Turbidity (water clarity)</li>
                    <li>• Conductivity (dissolved minerals)</li>
                    <li>• Total Dissolved Solids (TDS)</li>
                    <li>• Odour assessment</li>
                </ul>
                <p class="text-sm text-gray-500">
                    <strong>Why it matters:</strong> Affects taste, appearance, and usability of water
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Testing Methods & Equipment Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Advanced Technology for Accurate Results
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We use state-of-the-art equipment and internationally recognized methods to ensure the highest accuracy in our testing.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">ICP-OES</h3>
                <p class="text-gray-600">Inductively Coupled Plasma - Precise trace metal analysis</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">UV Spectrophotometer</h3>
                <p class="text-gray-600">Chemical compound identification and analysis</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Membrane Filtration</h3>
                <p class="text-gray-600">Advanced microbiological testing systems</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Titration Methods</h3>
                <p class="text-gray-600">Traditional wet chemistry analysis</p>
            </div>
            
            <div class="text-center">
                <div class="w-20 h-20 bg-blue-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Advanced Filtration</h3>
                <p class="text-gray-600">Sample preparation and analysis systems</p>
            </div>
        </div>
    </div>
</section>

<!-- Pricing & Turnaround Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-4">
                Flexible Service Plans & Turnaround Times
            </h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We offer flexible testing options to meet your specific needs and timeline requirements.
            </p>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Service Plans -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-2xl font-semibold text-gray-800 mb-6">Service Plans</h3>
                <ul class="space-y-4">
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Individual Parameter Testing</h4>
                            <p class="text-gray-600">Test specific parameters as needed</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Comprehensive Water Quality Packages</h4>
                            <p class="text-gray-600">Complete analysis for all major parameters</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Regular Monitoring Contracts</h4>
                            <p class="text-gray-600">Ongoing testing for continuous compliance</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <svg class="w-6 h-6 text-green-500 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <div>
                            <h4 class="font-semibold text-gray-800">Emergency/Rush Testing</h4>
                            <p class="text-gray-600">Fast turnaround for urgent situations</p>
                        </div>
                    </li>
                </ul>
            </div>
            
            <!-- Turnaround Times -->
            <div class="bg-white rounded-lg shadow-lg p-8">
                <h3 class="text-2xl font-semibold text-gray-800 mb-6">Turnaround Times</h3>
                <div class="space-y-6">
                    <div class="border-l-4 border-blue-600 pl-4">
                        <h4 class="font-semibold text-gray-800">Standard Testing</h4>
                        <p class="text-gray-600">3-5 business days</p>
                    </div>
                    <div class="border-l-4 border-yellow-500 pl-4">
                        <h4 class="font-semibold text-gray-800">Rush Service</h4>
                        <p class="text-gray-600">24-48 hours (additional fee)</p>
                    </div>
                    <div class="border-l-4 border-red-500 pl-4">
                        <h4 class="font-semibold text-gray-800">Complex Analysis</h4>
                        <p class="text-gray-600">5-7 business days</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-gradient-to-r from-blue-600 to-blue-500 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Ready to Get Your Water Tested?
        </h2>
        <p class="text-xl mb-8 text-blue-100 max-w-3xl mx-auto">
            Contact us today for a customized quote based on your specific testing requirements.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('contact') }}" class="btn-primary bg-white text-blue-600 hover:bg-gray-100">
                Get Your Quote
            </a>
            <a href="{{ route('sample-collection') }}" class="btn-outline border-white text-white hover:bg-white hover:text-blue-600">
                Sample Collection Guide
            </a>
        </div>
    </div>
</section>
@endsection

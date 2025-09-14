@extends('layouts.app')

@section('title', 'Contact Us - NM Water Testing Laboratory')
@section('description', 'Get in touch with NM Water Testing Laboratory for fast, reliable water testing services. Located in Ferndale, Johannesburg. Call +27 60 946 2930.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Ready to Test Your Water? Contact Us Today
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Fast, reliable, and affordable water testing services. Multiple ways to reach us.
            </p>
        </div>
    </div>
</section>

<!-- Contact Information & Form -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            <!-- Contact Information -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Get In Touch</h2>
                
                <!-- Laboratory Address -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Laboratory Address</h3>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <p class="text-gray-700">
                            <strong>NM Water Testing Laboratory</strong><br>
                            Unit 10, French Park<br>
                            90 Oxford Street, Ferndale<br>
                            Randburg, 2194<br>
                            South Africa
                        </p>
                    </div>
                </div>
                
                <!-- Phone & WhatsApp -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Phone & WhatsApp</h3>
                    <div class="space-y-3">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                            <a href="tel:+27609462930" class="text-blue-600 hover:text-blue-700 font-semibold">+27 60 946 2930</a>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-green-500 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                            <a href="https://wa.me/27609462930" class="text-green-500 hover:text-green-600 font-semibold">WhatsApp: +27 60 946 2930</a>
                        </div>
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z"></path>
                            </svg>
                            <span class="text-gray-700">Alternative: +27 82 880 8912</span>
                        </div>
                    </div>
                </div>
                
                <!-- Email -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Email</h3>
                    <div class="space-y-2">
                        <div class="flex items-center">
                            <svg class="w-6 h-6 text-blue-600 mr-3" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z"></path>
                                <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                            </svg>
                            <a href="mailto:info@nmwatertesting.co.za" class="text-blue-600 hover:text-blue-700">info@nmwatertesting.co.za</a>
                        </div>
                        <p class="text-sm text-gray-600 ml-9">General inquiries, sample results, quotes & pricing</p>
                    </div>
                </div>
                
                <!-- Business Hours -->
                <div class="mb-8">
                    <h3 class="text-xl font-semibold text-gray-800 mb-4">Business Hours</h3>
                    <div class="bg-gray-50 p-6 rounded-lg">
                        <div class="space-y-2">
                            <div class="flex justify-between">
                                <span class="text-gray-700">Monday - Friday:</span>
                                <span class="font-semibold text-gray-800">8:00 AM - 5:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Saturday:</span>
                                <span class="font-semibold text-gray-800">8:00 AM - 1:00 PM</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-gray-700">Sunday:</span>
                                <span class="font-semibold text-gray-800">Closed</span>
                            </div>
                        </div>
                        <p class="text-sm text-gray-600 mt-3">
                            <strong>Emergency Testing:</strong> Contact via WhatsApp for urgent arrangements
                        </p>
                    </div>
                </div>
            </div>
            
            <!-- Contact Form -->
            <div>
                <h2 class="text-3xl font-bold text-gray-800 mb-8">Quick Quote Form</h2>
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <form class="space-y-6" action="{{ route('contact.store') }}" method="POST">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                            <input type="text" id="full_name" name="full_name" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address *</label>
                            <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                    </div>
                    
                    <div>
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number *</label>
                        <input type="tel" id="phone" name="phone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label for="water_source" class="block text-sm font-medium text-gray-700 mb-2">Water Source</label>
                        <select id="water_source" name="water_source" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Select water source</option>
                            <option value="tap">Tap Water</option>
                            <option value="borehole">Borehole/Well</option>
                            <option value="surface">Surface Water</option>
                            <option value="pool">Pool/Spa</option>
                            <option value="industrial">Industrial</option>
                            <option value="other">Other</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Testing Required</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" name="testing[]" value="microbiological" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Microbiological</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="testing[]" value="chemical" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Chemical</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="testing[]" value="physical" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Physical</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" name="testing[]" value="full_analysis" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Full Analysis</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Urgent Testing Required</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="radio" name="urgent" value="yes" class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">Yes</span>
                            </label>
                            <label class="flex items-center">
                                <input type="radio" name="urgent" value="no" class="border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="ml-2 text-gray-700">No</span>
                            </label>
                        </div>
                    </div>
                    
                    <div>
                        <label for="additional_info" class="block text-sm font-medium text-gray-700 mb-2">Additional Information</label>
                        <textarea id="additional_info" name="additional_info" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500" placeholder="Please provide any additional details about your testing requirements..."></textarea>
                    </div>
                    
                    <div>
                        <label for="contact_method" class="block text-sm font-medium text-gray-700 mb-2">Preferred Contact Method</label>
                        <select id="contact_method" name="contact_method" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="email">Email</option>
                            <option value="phone">Phone</option>
                            <option value="whatsapp">WhatsApp</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full btn-primary">
                        Send Quote Request
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Service Areas -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Service Areas</h2>
            <p class="text-xl text-gray-600 max-w-3xl mx-auto">
                We serve clients throughout South Africa with convenient sample collection and delivery options.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-600 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Johannesburg Metro</h3>
                <p class="text-gray-600">Full service area coverage</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Gauteng Province</h3>
                <p class="text-gray-600">Extended regional coverage</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-green-500 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Nationwide Courier</h3>
                <p class="text-gray-600">Sample collection services</p>
            </div>
            
            <div class="text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-white" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-lg font-semibold text-gray-800 mb-2">Large Volume Clients</h3>
                <p class="text-gray-600">Dedicated collection services</p>
            </div>
        </div>
    </div>
</section>

<!-- Emergency Contact -->
<section class="py-16 bg-red-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-4">Emergency Contact</h2>
        <p class="text-xl text-gray-600 mb-8 max-w-3xl mx-auto">
            For urgent water safety concerns, we provide same-day testing and after-hours consultation.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="https://wa.me/27609462930" class="btn-primary bg-green-500 hover:bg-green-600">
                WhatsApp Emergency: +27 60 946 2930
            </a>
            <a href="tel:+27609462930" class="btn-outline border-red-500 text-red-500 hover:bg-red-500 hover:text-white">
                Call Emergency Line
            </a>
        </div>
    </div>
</section>
@endsection

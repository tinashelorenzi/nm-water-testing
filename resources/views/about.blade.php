@extends('layouts.app')

@section('title', 'About Us - NM Water Testing Laboratory')
@section('description', 'Learn about NM Water Testing Laboratory - our mission, team, equipment, and commitment to water safety across South Africa.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Dedicated to Water Safety Across South Africa
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Learn about our mission, team, and commitment to providing reliable water testing services.
            </p>
        </div>
    </div>
</section>

<!-- Coming Soon Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">About NM Water Testing Laboratory</h2>
            <p class="text-xl text-gray-600 mb-8">
                This page is currently under development. We're working on comprehensive information about our company and team.
            </p>
            <div class="bg-blue-50 p-8 rounded-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">What's Coming:</h3>
                <ul class="text-left text-gray-700 space-y-2">
                    <li>• Our story and mission</li>
                    <li>• Core values and vision</li>
                    <li>• State-of-the-art equipment</li>
                    <li>• Quality assurance processes</li>
                    <li>• Professional team profiles</li>
                    <li>• SANAS accreditation progress</li>
                </ul>
            </div>
            <div class="mt-8">
                <a href="{{ route('contact') }}" class="btn-primary">
                    Contact Us to Learn More
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

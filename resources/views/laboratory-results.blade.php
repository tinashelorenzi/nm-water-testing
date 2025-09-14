@extends('layouts.app')

@section('title', 'Understanding Laboratory Results - NM Water Testing Laboratory')
@section('description', 'Learn how to read and understand your water test results. Comprehensive guide to interpreting laboratory reports.')

@section('content')
<!-- Page Header -->
<section class="bg-gradient-to-r from-blue-600 to-blue-500 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-4">
                Understanding Your Water Test Report
            </h1>
            <p class="text-xl text-blue-100 max-w-3xl mx-auto">
                Learn how to read and interpret your water testing results with our comprehensive guide.
            </p>
        </div>
    </div>
</section>

<!-- Coming Soon Content -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <div class="max-w-2xl mx-auto">
            <h2 class="text-3xl font-bold text-gray-800 mb-4">Laboratory Results Guide</h2>
            <p class="text-xl text-gray-600 mb-8">
                This page is currently under development. We're creating detailed guides to help you understand your test results.
            </p>
            <div class="bg-blue-50 p-8 rounded-lg">
                <h3 class="text-xl font-semibold text-gray-800 mb-4">What's Coming:</h3>
                <ul class="text-left text-gray-700 space-y-2">
                    <li>• How to read your test report</li>
                    <li>• Understanding compliance standards</li>
                    <li>• Interpreting microbiological results</li>
                    <li>• Chemical analysis explanations</li>
                    <li>• Physical parameter meanings</li>
                    <li>• Next steps after testing</li>
                </ul>
            </div>
            <div class="mt-8">
                <a href="{{ route('contact') }}" class="btn-primary">
                    Contact Us for Results Interpretation
                </a>
            </div>
        </div>
    </div>
</section>
@endsection

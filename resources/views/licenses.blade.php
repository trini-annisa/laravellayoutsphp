@extends('layouts.app')

@section('title', 'Licenses & Certifications - Portfolio')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">Licenses & <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Certifications</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Professional credentials and certifications that validate my expertise</p>
        </div>
    </div>
</section>

<!-- Certifications Grid -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Certificate 1 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Web Development Bootcamp</h3>
                    <p class="text-indigo-400 text-sm font-semibold mb-3">Udemy | 2024</p>
                    <p class="text-gray-400 text-sm mb-4">Comprehensive full-stack web development program.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: UC-12345678</span>
                    </div>
                </div>
            </div>

            <!-- Certificate 2 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-blue-600 to-cyan-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">JavaScript Algorithms</h3>
                    <p class="text-blue-400 text-sm font-semibold mb-3">freeCodeCamp | 2023</p>
                    <p class="text-gray-400 text-sm mb-4">Mastered data structures and algorithms in JavaScript.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: FCC-23456789</span>
                    </div>
                </div>
            </div>

            <!-- Certificate 3 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-green-600 to-teal-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Laravel for Beginners</h3>
                    <p class="text-green-400 text-sm font-semibold mb-3">Dicoding | 2025</p>
                    <p class="text-gray-400 text-sm mb-4">Learned Laravel fundamentals and modern MVC structure.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: DC-34567890</span>
                    </div>
                </div>
            </div>

            <!-- Certificate 4 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-cyan-600 to-blue-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">Git & GitHub Mastery</h3>
                    <p class="text-cyan-400 text-sm font-semibold mb-3">Udemy | 2023</p>
                    <p class="text-gray-400 text-sm mb-4">Version control and collaborative development workflows.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: UC-78901234</span>
                    </div>
                </div>
            </div>

            <!-- Certificate 5 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-teal-600 to-green-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">SQL Database Design</h3>
                    <p class="text-teal-400 text-sm font-semibold mb-3">LinkedIn Learning | 2023</p>
                    <p class="text-gray-400 text-sm mb-4">Database architecture, optimization, and best practices.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: LI-89012345</span>
                    </div>
                </div>
            </div>

            <!-- Certificate 6 -->
            <div class="bg-gray-800 rounded-xl overflow-hidden border border-gray-700 hover:border-indigo-600 transition duration-300 group">
                <div class="h-40 bg-gradient-to-br from-indigo-600 to-blue-600 flex items-center justify-center relative overflow-hidden">
                    <div class="absolute inset-0 bg-black opacity-20 group-hover:opacity-0 transition duration-300"></div>
                    <div class="relative z-10 text-center">
                        <svg class="w-16 h-16 mx-auto mb-2" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                        <p class="text-sm font-semibold">Certified</p>
                    </div>
                </div>
                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">UI/UX Design Fundamentals</h3>
                    <p class="text-indigo-400 text-sm font-semibold mb-3">Google UX Design | 2024</p>
                    <p class="text-gray-400 text-sm mb-4">User-centered design and prototyping principles.</p>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500">Credential ID: GG-90123456</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-2xl p-12 text-center">
            <h2 class="text-4xl font-bold mb-6">Continuous Professional Development</h2>
            <p class="text-xl text-gray-300 mb-12 max-w-3xl mx-auto">
                Committed to staying current with industry trends and best practices through ongoing education
            </p>
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-5xl font-bold text-indigo-400 mb-2">6+</div>
                    <p class="text-gray-300">Certifications Earned</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-purple-400 mb-2">5+</div>
                    <p class="text-gray-300">Courses Completed</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-pink-400 mb-2">37+</div>
                    <p class="text-gray-300">Learning Hours</p>
                </div>
                <div>
                    <div class="text-5xl font-bold text-blue-400 mb-2">3+</div>
                    <p class="text-gray-300">Technologies Mastered</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
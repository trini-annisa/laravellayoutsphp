@extends('layouts.app')

@section('title', 'Education - Portfolio')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center">
            <h1 class="text-5xl font-bold mb-4">My <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Education</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">A journey of continuous learning and academic excellence</p>
        </div>
    </div>
</section>

<!-- Education Timeline -->
<section class="py-20 bg-gray-900">
    <div class="max-w-5xl mx-auto px-6">
        <div class="space-y-12">
            <!-- Education Item 1 -->
            <div class="relative">
                <div class="flex items-start space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Bachelor of Computer Science</h3>
                                <p class="text-indigo-400 font-semibold">Universitas Halu Oleo</p>
                            </div>
                            <span class="bg-indigo-600 text-white px-4 py-2 rounded-full text-sm font-semibold">2018 - 2022</span>
                        </div>
                        <p class="text-gray-400 mb-4">
                            Graduated with honors, specializing in Software Engineering and Data Science. Completed numerous projects in web development, machine learning, and database management.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">GPA: 3.85/4.00</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Dean's List: 6 semesters</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Thesis: Machine Learning for Predictive Analytics</span>
                            </div>
                        </div>
                        <div class="mt-6 flex flex-wrap gap-2">
                            <span class="bg-gray-900 text-indigo-400 px-3 py-1 rounded-full text-sm">Data Structures</span>
                            <span class="bg-gray-900 text-purple-400 px-3 py-1 rounded-full text-sm">Algorithms</span>
                            <span class="bg-gray-900 text-pink-400 px-3 py-1 rounded-full text-sm">Web Development</span>
                            <span class="bg-gray-900 text-blue-400 px-3 py-1 rounded-full text-sm">Database Systems</span>
                            <span class="bg-gray-900 text-green-400 px-3 py-1 rounded-full text-sm">Machine Learning</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Education Item 2 -->
            <div class="relative">
                <div class="flex items-start space-x-6">
                    <div class="flex-shrink-0">
                        <div class="w-16 h-16 bg-gradient-to-br from-pink-600 to-red-600 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"/>
                            </svg>
                        </div>
                    </div>
                    <div class="flex-1 bg-gray-800 rounded-xl p-8 border border-gray-700 hover:border-indigo-600 transition duration-300">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="text-2xl font-bold mb-2">Senior High School - Science Major</h3>
                                <p class="text-pink-400 font-semibold">SMAN 1 Kendari</p>
                            </div>
                            <span class="bg-pink-600 text-white px-4 py-2 rounded-full text-sm font-semibold">2015 - 2018</span>
                        </div>
                        <p class="text-gray-400 mb-4">
                            Focused on mathematics, physics, and computer science. Participated in various science competitions and coding olympiads. Developed early interest in programming and technology.
                        </p>
                        <div class="space-y-3">
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Top 5% of graduating class</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Regional Coding Competition - 2nd Place</span>
                            </div>
                            <div class="flex items-center space-x-3">
                                <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                </svg>
                                <span class="text-gray-300">Computer Club President</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Courses & Training -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Additional <span class="text-indigo-400">Training</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Continuous professional development through courses and workshops</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-indigo-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">🚀</span>
                    </div>
                    <div>
                        <h3 class="font-bold">Advanced Laravel Development</h3>
                        <p class="text-sm text-gray-400">Laracasts</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">Mastered advanced Laravel concepts including queues, events, testing, and package development.</p>
                <span class="text-xs text-indigo-400 font-semibold">2023</span>
            </div>
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-pink-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">📊</span>
                    </div>
                    <div>
                        <h3 class="font-bold">Data Science Specialization</h3>
                        <p class="text-sm text-gray-400">Coursera</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">Comprehensive training in statistical analysis, machine learning, and data visualization techniques.</p>
                <span class="text-xs text-pink-400 font-semibold">2022</span>
            </div>
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-purple-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">⚛️</span>
                    </div>
                    <div>
                        <h3 class="font-bold">React & Redux Masterclass</h3>
                        <p class="text-sm text-gray-400">Udemy</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">Built modern SPAs with React, Redux, and related ecosystem tools and best practices.</p>
                <span class="text-xs text-purple-400 font-semibold">2023</span>
            </div>
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">☁️</span>
                    </div>
                    <div>
                        <h3 class="font-bold">AWS Cloud Practitioner</h3>
                        <p class="text-sm text-gray-400">AWS Training</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">Learned cloud computing fundamentals and AWS services for scalable application deployment.</p>
                <span class="text-xs text-blue-400 font-semibold">2023</span>
            </div>
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-green-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">🎨</span>
                    </div>
                    <div>
                        <h3 class="font-bold">UI/UX Design Principles</h3>
                        <p class="text-sm text-gray-400">Google UX Design</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">User-centered design methodology, wireframing, prototyping, and usability testing.</p>
                <span class="text-xs text-green-400 font-semibold">2022</span>
            </div>
            <div class="bg-gray-900 rounded-xl p-6 border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="flex items-center space-x-4 mb-4">
                    <div class="w-12 h-12 bg-yellow-600 rounded-lg flex items-center justify-center flex-shrink-0">
                        <span class="text-2xl">🔒</span>
                    </div>
                    <div>
                        <h3 class="font-bold">Web Security Fundamentals</h3>
                        <p class="text-sm text-gray-400">OWASP</p>
                    </div>
                </div>
                <p class="text-gray-400 text-sm mb-3">Security best practices, common vulnerabilities, and secure coding techniques.</p>
                <span class="text-xs text-yellow-400 font-semibold">2023</span>
            </div>
        </div>
    </div>
</section>

<!-- Skills Development -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="bg-gradient-to-br from-indigo-900 to-purple-900 rounded-2xl p-12 text-center">
            <h2 class="text-4xl font-bold mb-6">Committed to Lifelong Learning</h2>
            <p class="text-xl text-gray-300 mb-8 max-w-3xl mx-auto">
                Education doesn't stop after graduation. I continuously invest in learning new technologies, methodologies, and best practices to stay at the forefront of the industry.
            </p>
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="text-4xl font-bold text-indigo-400 mb-2">500+</div>
                    <p class="text-gray-300">Hours of Learning</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-purple-400 mb-2">15+</div>
                    <p class="text-gray-300">Online Courses</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-pink-400 mb-2">8+</div>
                    <p class="text-gray-300">Certifications</p>
                </div>
                <div>
                    <div class="text-4xl font-bold text-blue-400 mb-2">20+</div>
                    <p class="text-gray-300">Tech Books Read</p>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
@extends('layouts.app')

@section('title', 'About - Portfolio')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-br from-gray-900 via-indigo-900 to-gray-900 py-20">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-12">
            <h1 class="text-5xl font-bold mb-4">About <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 to-purple-400">Me</span></h1>
            <p class="text-xl text-gray-300 max-w-3xl mx-auto">Video Editor & Designer | Passionate about Environmental Awareness Campaigns | Software Engineering Student</p>
        </div>
    </div>
</section>

<!-- Main About Section -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid md:grid-cols-2 gap-16 items-center">
            <div>
                <div class="relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl blur-3xl opacity-20"></div>
                    <div class="relative bg-gray-800 rounded-2xl p-8 border border-gray-700">
                    <img src="{{ asset('images/fotoku.JPG') }}" alt="Antrivia Studio" class="w-full h-full object-contain">
                    </div>
                </div>
            </div>
            <div class="space-y-6">
                <h2 class="text-4xl font-bold">Hello! I'm <span class="text-indigo-400">Trini Annisa Pratiwi</span></h2>
                <p class="text-gray-300 text-lg leading-relaxed">
                I am an Electrical Engineering student specializing in Software Engineering at Universitas Negeri Makassar, with a strong interest in technology, design, and web-based system development.
                Throughout my studies, I have worked on various projects on GitHub — from building simple websites using HTML, CSS, and JavaScript to experimenting with interactive user interfaces.
                </p>
                <p class="text-gray-400 leading-relaxed">
                Beyond software development, I also have experience in video editing and visual content production, including working as a Video Editor at the Environmental Office of South Sulawesi Province, where I helped produce documentation videos and contributed to award-winning projects at the provincial level.
                </p>
                <p class="text-gray-400 leading-relaxed">
                I enjoy learning new things, especially those that combine logical problem-solving with creative visual expression, and I am open to opportunities for collaboration, projects, or internships in web development, UI/UX design, or creative media production.
                </p>
                <div class="grid grid-cols-2 gap-6 pt-6">
                    <div class="space-y-2">
                        <p class="text-gray-500 text-sm uppercase tracking-wider">Name</p>
                        <p class="text-white font-semibold">Trini Annisa Pratiwi</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-gray-500 text-sm uppercase tracking-wider">Email</p>
                        <p class="text-white font-semibold">triniannisapratiwi@gmail.com</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-gray-500 text-sm uppercase tracking-wider">Location</p>
                        <p class="text-white font-semibold">Makassar, Indonesia</p>
                    </div>
                    <div class="space-y-2">
                        <p class="text-gray-500 text-sm uppercase tracking-wider">Experience</p>
                        <p class="text-white font-semibold">3+ Years</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- What I Do Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">What <span class="text-indigo-400">I Do</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">My expertise spans across multiple domains of technology</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-gray-900 p-8 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M3 5a2 2 0 012-2h10a2 2 0 012 2v8a2 2 0 01-2 2h-2.22l.123.489.804.804A1 1 0 0113 18H7a1 1 0 01-.707-1.707l.804-.804L7.22 15H5a2 2 0 01-2-2V5zm5.771 7H5V5h10v7H8.771z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Web Development</h3>
                <p class="text-gray-400">Building responsive and scalable web applications using modern frameworks like Laravel, React, and Vue.js. Focused on clean code and best practices.</p>
            </div>
            <div class="bg-gray-900 p-8 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-pink-600 to-red-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M2 11a1 1 0 011-1h2a1 1 0 011 1v5a1 1 0 01-1 1H3a1 1 0 01-1-1v-5zM8 7a1 1 0 011-1h2a1 1 0 011 1v9a1 1 0 01-1 1H9a1 1 0 01-1-1V7zM14 4a1 1 0 011-1h2a1 1 0 011 1v12a1 1 0 01-1 1h-2a1 1 0 01-1-1V4z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">Data Analysis</h3>
                <p class="text-gray-400">Extracting insights from complex datasets using Python, SQL, and visualization tools. Specializing in statistical analysis and predictive modeling.</p>
            </div>
            <div class="bg-gray-900 p-8 rounded-xl border border-gray-700 hover:border-indigo-600 transition duration-300">
                <div class="w-16 h-16 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-lg flex items-center justify-center mb-6">
                    <svg class="w-8 h-8" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <h3 class="text-xl font-bold mb-3">UI/UX Design</h3>
                <p class="text-gray-400">Creating intuitive and beautiful user interfaces with attention to detail. Proficient in Tailwind CSS, design systems, and user-centered design principles.</p>
            </div>
        </div>
    </div>
</section>

<!-- Skills & Tools -->
<section class="py-20 bg-gray-900">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">Skills & <span class="text-indigo-400">Technologies</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">Technologies and tools I work with regularly</p>
        </div>
        <div class="grid md:grid-cols-4 gap-6">
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">🚀</div>
                <h4 class="font-bold mb-2">Laravel</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="bg-indigo-600 h-2 rounded-full" style="width: 70%"></div>
                </div>
                <span class="text-sm text-gray-400">Advanced</span>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">⚛️</div>
                <h4 class="font-bold mb-2">C#</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="bg-blue-600 h-2 rounded-full" style="width: 80%"></div>
                </div>
                <span class="text-sm text-gray-400">Advanced</span>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">🐍</div>
                <h4 class="font-bold mb-2">Python</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="bg-green-600 h-2 rounded-full" style="width: 30%"></div>
                </div>
                <span class="text-sm text-gray-400">Advanced</span>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">💾</div>
                <h4 class="font-bold mb-2">MySQL</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="bg-orange-600 h-2 rounded-full" style="width: 75%"></div>
                </div>
                <span class="text-sm text-gray-400">Expert</span>
            </div>
            <div class="bg-gray-800 p-6 rounded-xl border border-gray-700 text-center hover:border-indigo-600 transition duration-300">
                <div class="text-3xl mb-3">🎨</div>
                <h4 class="font-bold mb-2">Tailwind CSS</h4>
                <div class="w-full bg-gray-700 rounded-full h-2 mb-2">
                    <div class="bg-cyan-600 h-2 rounded-full" style="width: 80%"></div>
                </div>
                <span class="text-sm text-gray-400">Expert</span>
            </div>
                <span class="text-sm text-gray-400">Expert</span>
            </div>
                <span class="text-sm text-gray-400">Intermediate</span>
            </div>
        </div>
    </div>
</section>

<!-- Values Section -->
<section class="py-20 bg-gray-800">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold mb-4">My <span class="text-indigo-400">Values</span></h2>
            <p class="text-gray-400 max-w-2xl mx-auto">The principles that guide my work and decisions</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-indigo-600 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">💡</span>
                </div>
                <h3 class="text-xl font-bold mb-2">Innovation</h3>
                <p class="text-gray-400">Constantly exploring new ideas and technologies to create better solutions</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-pink-600 to-red-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">✨</span>
                </div>
                <h3 class="text-xl font-bold mb-2">Quality</h3>
                <p class="text-gray-400">Delivering high-quality work with attention to detail and best practices</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-blue-600 to-cyan-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">🤝</span>
                </div>
                <h3 class="text-xl font-bold mb-2">Collaboration</h3>
                <p class="text-gray-400">Working together with teams to achieve common goals and share knowledge</p>
            </div>
            <div class="text-center">
                <div class="w-20 h-20 bg-gradient-to-br from-green-600 to-teal-600 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl">📚</span>
                </div>
                <h3 class="text-xl font-bold mb-2">Learning</h3>
                <p class="text-gray-400">Committed to continuous learning and staying updated with industry trends</p>
            </div>
        </div>
    </div>
</section>
@endsection
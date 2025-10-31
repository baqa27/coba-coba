@extends('layouts.app')

@section('content')
    <!-- Navigation -->
    <header class="fixed top-0 w-full z-50 glass">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <a href="#hero" class="font-orbitron text-xl font-bold gradient-text">
                    MSB
                </a>
                <div class="hidden md:flex space-x-8">
                    <a href="#about" class="hover:text-nebula-cyan transition-colors duration-300">About</a>
                    <a href="#tools" class="hover:text-nebula-cyan transition-colors duration-300">Tools & Tech</a>
                    <a href="#projects" class="hover:text-nebula-cyan transition-colors duration-300">Projects</a>
                    <a href="#contact" class="hover:text-nebula-cyan transition-colors duration-300">Contact</a>
                </div>
            </div>
        </nav>
    </header>

    <!-- Hero Section -->
    <section id="hero" class="min-h-screen flex items-center justify-center relative overflow-hidden">
        <div class="container mx-auto px-6 text-center z-10">
            <div class="animate-float">
                <h1 class="font-orbitron text-5xl md:text-7xl font-bold mb-6 gradient-text">
                    Muhammad Sultan Baqa
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-white-glow/80">
                    Exploring the Galaxy of Code
                </p>
                <div class="hover-glow">
                    <a href="#projects"
                       class="inline-block bg-linear-to-r from-cosmic-purple to-nebula-cyan text-white font-semibold px-8 py-4 rounded-full transform transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                        View My Work
                    </a>
                </div>
            </div>
        </div>
    </section>

    <<!-- About Section -->
<section id="about" class="py-20 scroll-animate">
    <div class="container mx-auto px-6">
        <div class="glass rounded-3xl p-8 md:p-12 max-w-6xl mx-auto">
            <h2 class="font-orbitron text-3xl md:text-4xl font-bold mb-8 text-center gradient-text">
                About Me
            </h2>

            <div class="grid md:grid-cols-3 gap-8 items-center">
                <!-- Foto Profile -->
                <div class="flex justify-center md:justify-start">
                    <div class="relative group">
                        <!-- Frame Foto dengan Efek Galaxy -->
                        <div class="absolute -inset-4 bg-linear-to-br from-cosmic-purple to-nebula-cyan rounded-3xl opacity-75 group-hover:opacity-100 transition-all duration-500 blur-xl group-hover:blur-2xl"></div>

                        <!-- Foto Utama -->
                        <div class="relative">
                            <div class="w-64 h-64 rounded-2xl overflow-hidden border-4 border-white-glow/20 shadow-2xl transform transition-all duration-500 group-hover:scale-105 group-hover:border-nebula-cyan">
                                <img
                                    src="{{ asset('images/profile.jpg') }}"
                                    alt="Muhammad Sultan Baqa"
                                    class="w-full h-full object-cover"
                                    onerror="this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMjU2IiBoZWlnaHQ9IjI1NiIgdmlld0JveD0iMCAwIDI1NiAyNTYiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+CjxyZWN0IHdpZHRoPSIyNTYiIGhlaWdodD0iMjU2IiBmaWxsPSJ1cmwoI2dyYWRpZW50MCkiLz4KPGRlZnM+CjxsaW5lYXJHcmFkaWVudCBpZD0iZ3JhZGllbnQwIiB4MT0iMTI4IiB5MT0iMCIgeDI9IjEyOCIgeTI9IjI1NiIgZ3JhZGllbnRVbml0cz0idXNlclNwYWNlT25Vc2UiPgo8c3RvcCBzdG9wLWNvbG9yPSIjOGI1Y2Y2Ii8+CjxzdG9wIG9mZnNldD0iMSIgc3RvcC1jb2xvcj0iIzA2YjZkNCIvPgo8L2xpbmVhckdyYWRpZW50Pgo8L2RlZnM+Cjx0ZXh0IHg9IjUwJSIgeT0iNTAlIiBkb21pbmFudC1iYXNlbGluZT0ibWlkZGxlIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBmaWxsPSJ3aGl0ZSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjI0IiBmb250LXdlaWdodD0iYm9sZCI+TVNCPC90ZXh0Pgo8L3N2Zz4K'"
                                >
                            </div>

                            <!-- Efek Glow pada Hover -->
                            <div class="absolute inset-0 rounded-2xl border-2 border-transparent group-hover:border-nebula-cyan group-hover:animate-glow transition-all duration-500"></div>
                        </div>

                        <!-- Decorative Elements -->
                        <div class="absolute -top-2 -right-2 w-6 h-6 bg-nebula-cyan rounded-full opacity-0 group-hover:opacity-100 transition-all duration-500 delay-200"></div>
                        <div class="absolute -bottom-2 -left-2 w-4 h-4 bg-cosmic-purple rounded-full opacity-0 group-hover:opacity-100 transition-all duration-500 delay-300"></div>
                    </div>
                </div>

                <!-- Deskripsi -->
                <div class="md:col-span-2">
                    <div class="space-y-6">
                        <div>
                            <h3 class="font-orbitron text-2xl font-bold mb-4 text-nebula-cyan">
                                Hello, I'm Sultan! 👋
                            </h3>
                            <p class="text-lg leading-relaxed text-white-glow/90">
                                Passionate <span class="text-cosmic-purple font-semibold">Full-Stack Developer</span>
                                dengan keahlian dalam pengembangan web, aplikasi mobile, dan artificial intelligence.
                                Saya berfokus pada transformasi ide kompleks menjadi solusi elegan dan user-friendly
                                yang mendorong batas teknologi.
                            </p>
                        </div>

                        <div>
                            <p class="text-lg leading-relaxed text-white-glow/90 mb-6">
                                Perjalanan saya dalam teknologi adalah eksplorasi tanpa akhir—seperti menjelajahi
                                luasnya kosmos, terus menemukan frontier baru dalam kode dan inovasi. Setiap proyek
                                adalah petualangan baru dalam menciptakan solusi digital yang impactful.
                            </p>
                        </div>

                        <!-- Quick Stats -->
                        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 py-4">
                            <div class="text-center">
                                <div class="text-2xl font-orbitron font-bold text-nebula-cyan">10+</div>
                                <div class="text-sm text-white-glow/70">Projects Done</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-orbitron font-bold text-cosmic-purple">5+</div>
                                <div class="text-sm text-white-glow/70">Tech Stacks</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-orbitron font-bold text-nebula-cyan">2+</div>
                                <div class="text-sm text-white-glow/70">Years Experience</div>
                            </div>
                        </div>

                        <!-- Call to Action -->
                        <div class="flex flex-col sm:flex-row gap-4 pt-4">
                            <a href="{{ asset('cv.pdf') }}"
                               target="_blank"
                               class="inline-flex items-center justify-center gap-2 bg-linear-to-r from-cosmic-purple to-nebula-cyan text-white font-semibold px-6 py-3 rounded-full transition-all duration-300 hover:scale-105 hover:shadow-2xl">
                                <span>Download CV</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </a>
                            <a href="#contact"
                               class="inline-flex items-center justify-center gap-2 border-2 border-nebula-cyan text-nebula-cyan font-semibold px-6 py-3 rounded-full transition-all duration-300 hover:bg-nebula-cyan hover:text-space-blue">
                                <span>Get In Touch</span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

  <!-- Tools & Technologies Section -->
<section id="tools" class="py-20 scroll-animate">
    <div class="container mx-auto px-6">
        <h2 class="font-orbitron text-3xl md:text-4xl font-bold mb-4 text-center gradient-text">
            Tools & Technologies
        </h2>
        <p class="text-xl text-white-glow/80 mb-12 text-center">
            My Professional Skills
        </p>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-6 max-w-7xl mx-auto">
            <!-- Visual Studio Code -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-blue-500 to-purple-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                        VS
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">VS Code</h3>
                    <p class="text-white-glow/60 text-sm">Code Editor</p>
                </div>
            </div>

            <!-- React JS -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-cyan-400 to-blue-600 rounded-2xl flex items-center justify-center text-white text-2xl">
                        ⚛️
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">React JS</h3>
                    <p class="text-white-glow/60 text-sm">Framework</p>
                </div>
            </div>

            <!-- Next JS -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-gray-800 to-black rounded-2xl flex items-center justify-center text-white text-2xl">
                        ▲
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Next JS</h3>
                    <p class="text-white-glow/60 text-sm">Framework</p>
                </div>
            </div>

            <!-- Tailwind CSS -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-cyan-400 to-blue-500 rounded-2xl flex items-center justify-center text-white text-2xl">
                        🌊
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Tailwind CSS</h3>
                    <p class="text-white-glow/60 text-sm">Framework</p>
                </div>
            </div>

            <!-- Bootstrap -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-purple-500 to-pink-600 rounded-2xl flex items-center justify-center text-white text-2xl">
                        B
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Bootstrap</h3>
                    <p class="text-white-glow/60 text-sm">Framework</p>
                </div>
            </div>

            <!-- JavaScript -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-yellow-400 to-orange-500 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                        JS
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">JavaScript</h3>
                    <p class="text-white-glow/60 text-sm">Language</p>
                </div>
            </div>

            <!-- Node JS -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-green-500 to-green-700 rounded-2xl flex items-center justify-center text-white text-2xl">
                        ⚡
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Node JS</h3>
                    <p class="text-white-glow/60 text-sm">JavaScript Runtime</p>
                </div>
            </div>

            <!-- GitHub -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-gray-700 to-black rounded-2xl flex items-center justify-center text-white text-2xl">
                        📁
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">GitHub</h3>
                    <p class="text-white-glow/60 text-sm">Repository</p>
                </div>
            </div>

            <!-- Adobe Illustrator -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-orange-500 to-red-600 rounded-2xl flex items-center justify-center text-white text-2xl">
                        Ai
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Adobe Illustrator</h3>
                    <p class="text-white-glow/60 text-sm">Design App</p>
                </div>
            </div>

            <!-- Canva -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-blue-400 to-cyan-500 rounded-2xl flex items-center justify-center text-white text-2xl">
                        🎨
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Canva</h3>
                    <p class="text-white-glow/60 text-sm">Design App</p>
                </div>
            </div>

            <!-- Figma -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-purple-600 to-pink-600 rounded-2xl flex items-center justify-center text-white text-2xl">
                        F
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Figma</h3>
                    <p class="text-white-glow/60 text-sm">Design App</p>
                </div>
            </div>

            <!-- Kotlin -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-purple-700 to-indigo-800 rounded-2xl flex items-center justify-center text-white text-2xl">
                        K
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Kotlin</h3>
                    <p class="text-white-glow/60 text-sm">Language</p>
                </div>
            </div>

            <!-- Firebase -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-yellow-500 to-orange-600 rounded-2xl flex items-center justify-center text-white text-2xl">
                        🔥
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">Firebase</h3>
                    <p class="text-white-glow/60 text-sm">Framework</p>
                </div>
            </div>

            <!-- HTML -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-brrom-orange-500 to-red-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                        H
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">HTML</h3>
                    <p class="text-white-glow/60 text-sm">Language</p>
                </div>
            </div>

            <!-- CSS -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                        C
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">CSS</h3>
                    <p class="text-white-glow/60 text-sm">Language</p>
                </div>
            </div>

            <!-- TypeScript -->
            <div class="group relative">
                <div class="glass rounded-2xl p-6 text-center transform transition-all duration-500 hover:scale-110 hover-glow">
                    <div class="w-16 h-16 mx-auto mb-4 bg-linear-to-br from-blue-600 to-blue-800 rounded-2xl flex items-center justify-center text-white text-2xl font-bold">
                        TS
                    </div>
                    <h3 class="font-orbitron font-semibold mb-2">TypeScript</h3>
                    <p class="text-white-glow/60 text-sm">Language</p>
                </div>
            </div>
        </div>

        <!-- Additional Info -->
        <div class="mt-12 text-center">
            <div class="glass rounded-2xl p-8 max-w-2xl mx-auto">
                <h3 class="font-orbitron text-xl font-bold mb-4 text-nebula-cyan">
                    My Development Arsenal
                </h3>
                <p class="text-white-glow/80 leading-relaxed">
                    Saya menggunakan kombinasi tools dan technologies terbaik untuk menciptakan
                    pengalaman digital yang exceptional. Dari code editor hingga design tools,
                    setiap alat dipilih untuk memastikan efisiensi dan kualitas hasil yang optimal.
                </p>
            </div>
        </div>
    </div>
</section>

    <!-- Projects Section -->
    <section id="projects" class="py-20 scroll-animate">
        <div class="container mx-auto px-6">
            <h2 class="font-orbitron text-3xl md:text-4xl font-bold mb-12 text-center gradient-text">
                Featured Projects
            </h2>

            <div class="grid grid-cols-1 lg:grid-cols-2 xl:grid-cols-3 gap-8">
                @foreach($projects as $project)
                    <div class="project-card glass rounded-2xl overflow-hidden transform transition-all duration-500 group">
                        <div class="h-48 bg-linear-to-br from-cosmic-purple/20 to-nebula-cyan/20 relative overflow-hidden">
                            <div class="absolute inset-0 bg-black/40 group-hover:bg-transparent transition-all duration-300"></div>
                        </div>

                        <div class="p-6">
                            <h3 class="font-orbitron text-xl font-bold mb-3">{{ $project['title'] }}</h3>
                            <p class="text-white-glow/80 mb-4 leading-relaxed">{{ $project['description'] }}</p>

                            <div class="flex flex-wrap gap-2 mb-4">
                                @foreach($project['technologies'] as $tech)
                                    <span class="px-3 py-1 bg-cosmic-purple/20 text-cosmic-purple rounded-full text-sm">
                                        {{ $tech }}
                                    </span>
                                @endforeach
                            </div>

                            <div class="flex gap-4">
                                <a href="{{ $project['github_url'] }}"
                                   class="flex-1 text-center border border-nebula-cyan text-nebula-cyan py-2 rounded-lg transition-all duration-300 hover:bg-nebula-cyan hover:text-space-blue">
                                    GitHub
                                </a>
                                <a href="{{ $project['demo_url'] }}"
                                   class="flex-1 text-center bg-linear-to-r from-cosmic-purple to-nebula-cyan text-white py-2 rounded-lg transition-all duration-300 hover:shadow-2xl">
                                    Live Demo
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section id="contact" class="py-20 scroll-animate">
        <div class="container mx-auto px-6">
            <div class="max-w-2xl mx-auto text-center">
                <h2 class="font-orbitron text-3xl md:text-4xl font-bold mb-8 gradient-text">
                    Get In Touch
                </h2>

                <p class="text-xl text-white-glow/80 mb-12">
                    Ready to collaborate on your next cosmic project?
                </p>

                <div class="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                    <a href="https://github.com/baqa27" class="glass rounded-2xl p-6 transform transition-all duration-300 hover:scale-110 hover-glow">
                        <div class="text-3xl mb-2">💼</div>
                        <span class="text-sm">GitHub</span>
                    </a>

                    <a href="https://www.linkedin.com/in/muhammad-sultan-baqa-72692a292/" class="glass rounded-2xl p-6 transform transition-all duration-300 hover:scale-110 hover-glow">
                        <div class="text-3xl mb-2">🔗</div>
                        <span class="text-sm">LinkedIn</span>
                    </a>

                    <a href="mailto:sultanbaqa@example.com" class="glass rounded-2xl p-6 transform transition-all duration-300 hover:scale-110 hover-glow">
                        <div class="text-3xl mb-2">✉️</div>
                        <span class="text-sm">Email</span>
                    </a>

                    <a href="https://instagram.com/sultanbaqa" class="glass rounded-2xl p-6 transform transition-all duration-300 hover:scale-110 hover-glow">
                        <div class="text-3xl mb-2">📱</div>
                        <span class="text-sm">Instagram</span>
                    </a>
                </div>

                <div class="glass rounded-2xl p-8">
                    <form class="space-y-6" id="contact-form">
                        @csrf
                        <div class="grid md:grid-cols-2 gap-6">
                            <input type="text" name="name" placeholder="Your Name" required
                                   class="w-full bg-space-blue/50 border border-white-glow/20 rounded-lg px-4 py-3 focus:outline-none focus:border-nebula-cyan transition-colors">
                            <input type="email" name="email" placeholder="Your Email" required
                                   class="w-full bg-space-blue/50 border border-white-glow/20 rounded-lg px-4 py-3 focus:outline-none focus:border-nebula-cyan transition-colors">
                        </div>
                        <textarea name="message" placeholder="Your Message" rows="5" required
                                  class="w-full bg-space-blue/50 border border-white-glow/20 rounded-lg px-4 py-3 focus:outline-none focus:border-nebula-cyan transition-colors resize-none"></textarea>
                        <button type="submit"
                                class="w-full bg-linear-to-r from-cosmic-purple to-nebula-cyan text-white font-semibold py-4 rounded-lg transition-all duration-300 hover:shadow-2xl transform hover:scale-105">
                            Send Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="py-8 border-t border-white-glow/10">
        <div class="container mx-auto px-6 text-center">
            <p class="text-white-glow/60 font-orbitron">
                © 2025 Muhammad Sultan Baqa — Built with Laravel 12 & TailwindCSS v4
            </p>
        </div>
    </footer>

    <script>
        // 3D Tilt Effect untuk project cards
        function initTiltEffect() {
            document.querySelectorAll('.project-card').forEach(card => {
                card.addEventListener('mousemove', (e) => {
                    const rect = card.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const y = e.clientY - rect.top;

                    const centerX = rect.width / 2;
                    const centerY = rect.height / 2;

                    const rotateY = (x - centerX) / 25;
                    const rotateX = (centerY - y) / 25;

                    card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) scale3d(1.05, 1.05, 1.05)`;
                });

                card.addEventListener('mouseleave', () => {
                    card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) scale3d(1, 1, 1)';
                });
            });
        }

        // Contact form handling
        document.getElementById('contact-form')?.addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Pesan terkirim! Saya akan menghubungi Anda segera.');
            this.reset();
        });

        // Initialize effects
        document.addEventListener('DOMContentLoaded', function() {
            initTiltEffect();
        });
    </script>
@endsection

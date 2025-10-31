<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galaxy Portfolio - Muhammad Sultan Baqa</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;700;900&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS v4 -->
    @vite('resources/css/app.css')
</head>
<body class="font-inter bg-space-blue text-white-glow">
    <!-- Galaxy Background -->
    <div class="galaxy-bg fixed inset-0 -z-10">
        <div class="stars" id="stars"></div>
    </div>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- JavaScript -->
    <script>
        // Create Stars Background
        function createStars() {
            const starsContainer = document.getElementById('stars');
            const starsCount = 150;

            for (let i = 0; i < starsCount; i++) {
                const star = document.createElement('div');
                star.className = 'star';

                const size = Math.random() * 3;
                const duration = 2 + Math.random() * 3;

                star.style.width = `${size}px`;
                star.style.height = `${size}px`;
                star.style.left = `${Math.random() * 100}%`;
                star.style.top = `${Math.random() * 100}%`;
                star.style.animationDuration = `${duration}s`;

                starsContainer.appendChild(star);
            }
        }

        // Scroll Animation
        function initScrollAnimation() {
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate-fade-in');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.scroll-animate').forEach(el => {
                observer.observe(el);
            });
        }

        // Initialize when page loads
        document.addEventListener('DOMContentLoaded', function() {
            createStars();
            initScrollAnimation();
        });
    </script>

    @vite('resources/js/app.js')
</body>
</html>

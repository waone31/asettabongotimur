<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website Desa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bs-primary-rgb: 59, 130, 246;
            --bs-secondary-rgb: 147, 51, 234;
            --bs-body-font-family: 'Poppins', sans-serif;
            --bs-body-bg: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            --gradient-primary: linear-gradient(135deg, rgba(59, 130, 246, 1) 0%, rgba(147, 51, 234, 1) 100%);
            --gradient-secondary: linear-gradient(135deg, rgba(59, 130, 246, 0.1) 0%, rgba(147, 51, 234, 0.1) 100%);
            --shadow-soft: 0 4px 6px rgba(0, 0, 0, 0.05), 0 10px 15px rgba(0, 0, 0, 0.1);
            --shadow-hover: 0 20px 25px rgba(0, 0, 0, 0.15), 0 10px 10px rgba(0, 0, 0, 0.1);
            --border-radius: 16px;
            --border-radius-sm: 12px;
        }
        body { background: var(--bs-body-bg); min-height: 100vh; }
        .navbar { transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); backdrop-filter: blur(20px); background: rgba(255, 255, 255, 0.1); border-bottom: 1px solid rgba(255, 255, 255, 0.2); }
        .navbar-scrolled { background: rgba(255, 255, 255, 0.95) !important; backdrop-filter: blur(20px); box-shadow: var(--shadow-soft); border-bottom: 1px solid rgba(255, 255, 255, 0.3); }
        .hero-section { background-size: cover; background-position: center; position: relative; color: white; min-height: 100vh; }
        .hero-section::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: linear-gradient(135deg, rgb(59 82 246 / 85%) 0%, rgb(181 51 234 / 25%) 100%); backdrop-filter: blur(1px); }
        .hero-content h1 { font-weight: 700; text-shadow: 0 4px 12px rgba(0,0,0,0.4); letter-spacing: -0.025em; line-height: 1.1; }
        .hero-content p { font-weight: 400; text-shadow: 0 2px 8px rgba(0,0,0,0.3); opacity: 0.95; line-height: 1.6; }
        #summaryCarousel .carousel-item { min-height: 320px; }
        /* Modern Summary Cards */
        .modern-carousel { position: relative; }
        .modern-indicators { bottom: -50px; }
        .modern-indicators button { width: 12px; height: 12px; border-radius: 50%; background-color: rgba(255, 255, 255, 0.5); border: none; margin: 0 4px; transition: all 0.3s ease; }
        .modern-indicators button.active { background: var(--gradient-primary); transform: scale(1.2); }
        .modern-summary-card { background: linear-gradient(135deg, rgba(255, 255, 255, 0.15) 0%, rgba(255, 255, 255, 0.05) 100%); backdrop-filter: blur(20px); border: 1px solid rgba(255, 255, 255, 0.3); transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1); height: 100%; min-height: 320px; position: relative; overflow: hidden; }
        .modern-summary-card::before { content: ''; position: absolute; top: 0; left: -100%; width: 100%; height: 100%; background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.1), transparent); transition: left 0.5s; }
        .modern-summary-card:hover::before { left: 100%; }
        .modern-summary-card:hover { transform: translateY(-8px) scale(1.02); box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 20px rgba(255, 255, 255, 0.1); border-color: rgba(255, 255, 255, 0.5); }
        .icon-wrapper { position: relative; display: inline-block; }
        .icon-wrapper::after { content: ''; position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px; background: var(--gradient-primary); border-radius: 50%; opacity: 0; transform: scale(0.8); transition: all 0.3s ease; z-index: -1; }
        .modern-summary-card:hover .icon-wrapper::after { opacity: 0.3; transform: scale(1); }
        .card-1 .icon-wrapper::after { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-2 .icon-wrapper::after { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .card-3 .icon-wrapper::after { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .metric-value { text-shadow: 0 2px 4px rgba(0, 0, 0, 0.3); background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .metric-trend { opacity: 0.9; transition: opacity 0.3s ease; }
        .modern-summary-card:hover .metric-trend { opacity: 1; }
        .modern-control { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.3); width: 50px; height: 50px; border-radius: 50%; top: 50%; transform: translateY(-50%); transition: all 0.3s ease; }
        .modern-control:hover { background: rgba(255, 255, 255, 0.2); border-color: rgba(255, 255, 255, 0.5); transform: translateY(-50%) scale(1.1); }
        .btn-cta { padding: 1rem 2.5rem; font-weight: 600; border-radius: 50px; position: relative; overflow: hidden; z-index: 1; transition: all 0.4s ease; border: none; background: var(--gradient-primary); color: white; box-shadow: var(--shadow-soft); }
        .btn-cta::before { content: ''; position: absolute; z-index: -1; background: rgba(255, 255, 255, 0.2); height: 150px; width: 250px; border-radius: 50%; top: 100%; left: 100%; transition: all 0.7s; }
        .btn-cta:hover { transform: translateY(-2px); box-shadow: var(--shadow-hover); color: white; }
        .btn-cta:hover::before { top: -30px; left: -30px; }
        .section-title { font-weight: 700; margin-bottom: 2.5rem; position: relative; display: inline-block; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; }
        .section-title::after { content: ''; position: absolute; bottom: -10px; left: 50%; transform: translateX(-50%); width: 60px; height: 4px; background: var(--gradient-primary); border-radius: 2px; }
        .asset-card { transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border-radius: var(--border-radius); background: white; box-shadow: var(--shadow-soft); border: 1px solid rgba(255, 255, 255, 0.8); }
        .asset-card:hover { transform: translateY(-8px); box-shadow: var(--shadow-hover); border-color: rgba(var(--bs-primary-rgb), 0.3); }
        .asset-card img { border-radius: var(--border-radius-sm) var(--border-radius-sm) 0 0; transition: transform 0.3s ease; }
        .asset-card:hover img { transform: scale(1.05); }
        .news-card { transition: all 0.3s ease; border-radius: var(--border-radius); background: white; box-shadow: var(--shadow-soft); }
        .news-card:hover { transform: translateY(-4px); box-shadow: var(--shadow-hover); }
        .news-card img { transition: transform 0.3s ease; border-radius: var(--border-radius-sm) var(--border-radius-sm) 0 0; }
        .news-card:hover img { transform: scale(1.05); }
        .fade-in-section { opacity: 0; transform: translateY(30px); transition: opacity 0.8s ease-out, transform 0.8s ease-out; }
        .fade-in-section.is-visible { opacity: 1; transform: translateY(0); }
        footer { background: var(--gradient-primary); color: white; border-radius: var(--border-radius) var(--border-radius) 0 0; margin-top: 4rem; }
        @keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }

        /* Modern Carousel Styles */
        .crew-carousel-section { overflow: hidden; padding: 4rem 0; }
        .crew-carousel { width: 100%; max-width: 1200px; height: 500px; position: relative; perspective: 1200px; margin: 0 auto; }
        .crew-track { width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; position: relative; transform-style: preserve-3d; transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1); }
        .crew-card { position: absolute; width: 300px; height: 400px; border-radius: var(--border-radius); overflow: hidden; background: white; box-shadow: var(--shadow-soft); transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer; border: 2px solid transparent; }
        .crew-card img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }
        .crew-card:hover img { transform: scale(1.05); }
        .crew-card.center { z-index: 10; transform: scale(1.15); box-shadow: var(--shadow-hover); border-color: rgba(var(--bs-primary-rgb), 0.5); }
        .crew-card.left-1 { transform: translateX(-220px) scale(0.95); opacity: 0.9; filter: grayscale(20%); }
        .crew-card.left-2 { transform: translateX(-440px) scale(0.85); opacity: 0.7; filter: grayscale(50%); }
        .crew-card.right-1 { transform: translateX(220px) scale(0.95); opacity: 0.9; filter: grayscale(20%); }
        .crew-card.right-2 { transform: translateX(440px) scale(0.85); opacity: 0.7; filter: grayscale(50%); }
        .crew-card.hidden { opacity: 0; pointer-events: none; }
        .crew-info { text-align: center; margin-top: 3rem; transition: opacity 0.3s ease; }
        .crew-name { font-size: 2.8rem; font-weight: 700; background: var(--gradient-primary); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-bottom: 0.5rem; }
        .crew-role { font-size: 1.1rem; text-transform: uppercase; color: #6c757d; letter-spacing: 0.15em; font-weight: 600; }
        .crew-dots { display: flex; justify-content: center; gap: 12px; margin-top: 3rem; }
        .crew-dot { width: 14px; height: 14px; border-radius: 50%; background: #e9ecef; cursor: pointer; transition: all 0.3s ease; }
        .crew-dot.active { background: var(--gradient-primary); transform: scale(1.2); }
        .crew-arrow { position: absolute; top: 50%; transform: translateY(-50%); background: var(--gradient-primary); color: white; width: 60px; height: 60px; border-radius: 50%; border: none; font-size: 1.8rem; cursor: pointer; z-index: 20; transition: all 0.3s ease; box-shadow: var(--shadow-soft); }
        .crew-arrow:hover { transform: translateY(-50%) scale(1.1); box-shadow: var(--shadow-hover); }
        .crew-left { left: 30px; }
        .crew-right { right: 30px; }

        /* Professional Statistics Cards */
        .stat-card {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: var(--border-radius);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            color: white;
            box-shadow: var(--shadow-soft);
        }
        .stat-card:hover {
            transform: translateY(-4px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3), 0 0 20px rgba(255, 255, 255, 0.1);
            border-color: rgba(255, 255, 255, 0.5);
            background: rgba(255, 255, 255, 0.2);
        }
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }
        .stat-value {
            font-size: 1.8rem;
            line-height: 1.2;
        }
        .stat-label {
            color: rgba(255, 255, 255, 0.8) !important;
            font-weight: 500;
        }
    </style>
</head>
<body>

    <?php echo $__env->make('public.partials.navbar', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <?php echo $__env->make('public.partials.hero', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <main class="container my-5 py-5">
        <?php echo $__env->make('public.partials.barang-terbaru', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('public.partials.pengumuman', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php echo $__env->make('public.partials.aparat-desa-carousel', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    </main>

    <?php echo $__env->make('public.partials.footer', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Navbar scroll effect
            const navbar = document.querySelector('.navbar');
            if(navbar) {
                window.addEventListener('scroll', () => {
                    if (window.scrollY > 50) {
                        navbar.classList.add('navbar-scrolled');
                        navbar.classList.remove('navbar-dark');
                        navbar.classList.add('navbar-light');
                    } else {
                        navbar.classList.remove('navbar-scrolled');
                        navbar.classList.remove('navbar-light');
                        navbar.classList.add('navbar-dark');
                    }
                });
            }

            // Fade in sections on scroll
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.fade-in-section').forEach(section => {
                observer.observe(section);
            });



            // New Crew Carousel Logic
            const crewCarousel = document.querySelector('.crew-carousel');
            if(crewCarousel) {
                const crewMembers = <?php echo json_encode($officials->map(fn($o) => ['name' => $o->name, 'role' => $o->position]), 512) ?>;
                const crewCards = document.querySelectorAll(".crew-card");
                const crewDots = document.querySelectorAll(".crew-dot");
                const crewName = document.querySelector(".crew-name");
                const crewRole = document.querySelector(".crew-role");
                const leftBtn = document.querySelector(".crew-left");
                const rightBtn = document.querySelector(".crew-right");

                let crewIndex = 0;
                let crewAnimating = false;

                function updateCrewCarousel(newIndex) {
                    if (crewAnimating || crewMembers.length === 0) return;
                    crewAnimating = true;

                    crewIndex = (newIndex + crewCards.length) % crewCards.length;
                    
                    const numCards = crewCards.length;

                    crewCards.forEach((card, i) => {
                        card.classList.remove("center", "left-1", "left-2", "right-1", "right-2", "hidden");

                        let offset = i - crewIndex;
                        if (offset > numCards / 2) offset -= numCards;
                        if (offset < -numCards / 2) offset += numCards;

                        if (offset === 0) {
                            card.classList.add("center");
                        } else if (offset === 1) {
                            card.classList.add("right-1");
                        } else if (offset === 2) {
                            card.classList.add("right-2");
                        } else if (offset === -1) {
                            card.classList.add("left-1");
                        } else if (offset === -2) {
                            card.classList.add("left-2");
                        } else {
                            card.classList.add("hidden");
                        }
                    });
                    
                    crewDots.forEach((dot, i) => dot.classList.toggle("active", i === crewIndex));
                    
                    crewName.style.opacity = "0";
                    crewRole.style.opacity = "0";

                    setTimeout(() => {
                        crewName.textContent = crewMembers[crewIndex].name;
                        crewRole.textContent = crewMembers[crewIndex].role;
                        crewName.style.opacity = "1";
                        crewRole.style.opacity = "1";
                    }, 300);

                    setTimeout(() => { crewAnimating = false; }, 800);
                }

                leftBtn.addEventListener("click", () => updateCrewCarousel(crewIndex - 1));
                rightBtn.addEventListener("click", () => updateCrewCarousel(crewIndex + 1));
                crewDots.forEach((dot, i) => dot.addEventListener("click", () => updateCrewCarousel(i)));
                crewCards.forEach((card, i) => card.addEventListener("click", () => updateCrewCarousel(i)));
                
                if (crewMembers.length > 0) {
                    updateCrewCarousel(0);
                }
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\laragon\www\desapp\resources\views/public/index.blade.php ENDPATH**/ ?>
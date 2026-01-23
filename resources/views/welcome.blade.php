<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Arpon Framework</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4f46e5;
            --secondary-color: #818cf8;
            --bg-dark: #0f172a;
        }
        body {
            background-color: var(--bg-dark);
            color: #f8fafc;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            overflow-x: hidden;
        }
        .hero-section {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            background: radial-gradient(circle at top right, rgba(79, 70, 229, 0.15), transparent),
                        radial-gradient(circle at bottom left, rgba(129, 140, 248, 0.1), transparent);
        }
        .hero-content {
            text-align: center;
            z-index: 10;
        }
        .framework-logo {
            font-size: 5rem;
            font-weight: 800;
            background: linear-gradient(to right, #818cf8, #c084fc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            animation: fadeInDown 1s ease-out;
        }
        .lead-text {
            font-size: 1.5rem;
            color: #94a3b8;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease-out 0.5s both;
        }
        .btn-custom {
            padding: 0.8rem 2.5rem;
            font-weight: 600;
            border-radius: 50px;
            transition: all 0.3s ease;
            animation: fadeInUp 1s ease-out 1s both;
        }
        .btn-primary-custom {
            background-color: var(--primary-color);
            border: none;
            color: white;
        }
        .btn-primary-custom:hover {
            background-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.3);
            color: white;
        }
        .features {
            padding: 5rem 0;
            background-color: rgba(30, 41, 59, 0.5);
        }
        .feature-card {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 2rem;
            border-radius: 20px;
            height: 100%;
            transition: transform 0.3s ease;
        }
        .feature-card:hover {
            transform: translateY(-10px);
            background: rgba(255, 255, 255, 0.05);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 1.5rem;
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .floating-circles {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 1;
        }
        .circle {
            position: absolute;
            border-radius: 50%;
            background: rgba(79, 70, 229, 0.1);
            animation: float 20s infinite linear;
        }
        @keyframes float {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; border-radius: 50%; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; border-radius: 20%; }
        }
    </style>
</head>
<body>

    <section class="hero-section">
        <div class="floating-circles">
            <div class="circle" style="width: 80px; height: 80px; left: 10%; bottom: -100px; animation-duration: 25s;"></div>
            <div class="circle" style="width: 120px; height: 120px; left: 20%; bottom: -120px; animation-duration: 18s; animation-delay: 2s;"></div>
            <div class="circle" style="width: 50px; height: 50px; left: 70%; bottom: -50px; animation-duration: 15s; animation-delay: 5s;"></div>
            <div class="circle" style="width: 150px; height: 150px; left: 85%; bottom: -150px; animation-duration: 30s;"></div>
        </div>

        <div class="container hero-content">
            <h1 class="framework-logo">Arpon Framework</h1>
            <p class="lead-text">A Powerful, Elegant MVC Framework for PHP Developers</p>
            <div class="d-flex justify-content-center gap-3">
                <a href="https://github.com/arponascension1/arpon-framework" class="btn btn-custom btn-primary-custom" target="_blank">
                    <i class="fab fa-github me-2"></i> Get Started
                </a>
                <a href="#" class="btn btn-custom btn-outline-light">
                    Documentation
                </a>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-rocket feature-icon"></i>
                        <h3>Lightning Fast</h3>
                        <p class="text-secondary">Engineered for performance, providing a minimal overhead while maintaining high flexibility.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-shield-alt feature-icon"></i>
                        <h3>Secure by Default</h3>
                        <p class="text-secondary">Built-in protections against common web vulnerabilities, keeping your applications safe.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <i class="fas fa-code feature-icon"></i>
                        <h3>Elegant Syntax</h3>
                        <p class="text-secondary">Inspired by the best, Arpon provides a clean and expressive API for faster development.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="py-4 text-center border-top border-secondary border-opacity-25">
        <p class="text-secondary mb-0">&copy; {{ date('Y') }} Arpon Framework. Built with passion for developers.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

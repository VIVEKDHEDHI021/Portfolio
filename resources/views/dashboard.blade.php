<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<style>
    
</style>
<body>

    @include('layouts.nav')

<div class="container py-5">

    <!-- Hero Section -->
    <div class="text-center text-white mb-5">
        <h1 class="display-4 fw-bold">
            👋 Hello, I'm Vivek Dhedhi
        </h1>

        <p class="lead">
            Computer Science Engineering Student |
            Laravel Developer |
            React Learner |
            Python Enthusiast
        </p>

        <a href="/project" class="btn btn-light me-2">
            View Projects
        </a>

        <a href="/profile" class="btn btn-outline-light">
            Contact Me
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">

        <div class="col-md-3">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h1>📂</h1>
                    <h4>5+</h4>
                    <p>Projects</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h1>💻</h1>
                    <h4>10+</h4>
                    <p>Technologies</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h1>🏆</h1>
                    <h4>3+</h4>
                    <p>Certificates</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow border-0 text-center">
                <div class="card-body">
                    <h1>🚀</h1>
                    <h4>Student</h4>
                    <p>Developer</p>
                </div>
            </div>
        </div>

    </div>

    <!-- About Me -->
    <div class="card shadow border-0 mb-5">
        <div class="card-body">
            <h2>🙋 About Me</h2>

            <p>
                I am a Computer Science Engineering student passionate about
                Web Development, Laravel, React and Python.

                Currently learning Full Stack Development and building
                real-world projects to improve my skills.
            </p>
        </div>
    </div>

    <!-- Skills -->
    <div class="card shadow border-0 mb-5">
        <div class="card-body">

            <h2>🛠 Skills</h2>

            <span class="badge bg-primary p-2 m-1">HTML</span>
            <span class="badge bg-success p-2 m-1">CSS</span>
            <span class="badge bg-info p-2 m-1">Bootstrap</span>
            <span class="badge bg-warning p-2 m-1">JavaScript</span>
            <span class="badge bg-danger p-2 m-1">PHP</span>
            <span class="badge bg-dark p-2 m-1">Laravel</span>
            <span class="badge bg-secondary p-2 m-1">MySQL</span>
            <span class="badge bg-primary p-2 m-1">React</span>
            <span class="badge bg-success p-2 m-1">Python</span>

        </div>
    </div>

    <!-- Projects -->
    <div class="card shadow border-0 mb-5">
        <div class="card-body">

            <h2>📂 Featured Projects</h2>

            <div class="row g-4 mt-2">

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4>🏏 CricketHub</h4>

                            <p>
                                Cricket Scoring and Management Web Application
                                built with Laravel, React and MySQL.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4>📄 Document Vault</h4>

                            <p>
                                AI-powered document management system for
                                organizing and searching documents.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4>🔐 Login System</h4>

                            <p>
                                User Registration and Login System using
                                Laravel Authentication.
                            </p>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <!-- Learning Journey -->
    <div class="card shadow border-0 mb-5">
        <div class="card-body">

            <h2>📚 Learning Journey</h2>

            <ul>
                <li>✔ HTML & CSS</li>
                <li>✔ Bootstrap</li>
                <li>✔ JavaScript</li>
                <li>✔ PHP</li>
                <li>✔ Laravel Basics</li>
                <li>⏳ React</li>
                <li>⏳ API Development</li>
                <li>⏳ Full Stack Development</li>
            </ul>

        </div>
    </div>

    <!-- Contact -->
    <div class="card shadow border-0">
        <div class="card-body">

            <h2>📞 Contact Me</h2>

            <p>📧 Email: yourmail@example.com</p>
            <p>🐙 GitHub: github.com/yourusername</p>
            <p>💼 LinkedIn: linkedin.com/in/yourprofile</p>

        </div>
    </div>

</div>



    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
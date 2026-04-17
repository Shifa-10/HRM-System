<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Human Resource Management System</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

<style>

html {
    scroll-behavior: smooth;
}

body {
    background: linear-gradient(135deg, #e0f2fe, #f8fafc);
    color: #1e293b;
}

/* Navbar */
.navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}

.navbar-brand {
    font-weight: bold;
    color: #2563eb !important;
    font-size: 22px;
}

.nav-link {
    color: #334155 !important;
    font-weight: 500;
    position: relative;
}

.nav-link.active {
    color: #2563eb !important;
}

.nav-link.active::after {
    content: "";
    position: absolute;
    width: 100%;
    height: 2px;
    background: #2563eb;
    bottom: -5px;
    left: 0;
}

/* Hero */
.hero-section {
    padding: 120px 20px 80px 20px;
    text-align: center;
}

.card-custom {
    background: white;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    opacity: 0;
    transform: translateY(30px);
    transition: 0.8s;
}

.card-custom.show {
    opacity: 1;
    transform: translateY(0);
}

.employee-btn {
    background: linear-gradient(135deg,#3b82f6,#2563eb);
    color: white;
    padding: 12px 30px;
    border-radius: 6px;
    text-decoration: none;
    font-size: 18px;
}

.employee-btn:hover {
    opacity: 0.9;
}

/* Sections */
.section {
    padding: 80px 20px;
}

.section h2 {
    margin-bottom: 40px;
    font-weight: bold;
}

/* Benefits */
#benefits {
    background: white;
}

.benefit-box {
    background: #f8fafc;
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 5px 20px rgba(0,0,0,0.05);
    transition: 0.4s;
    opacity: 0;
    transform: translateY(30px);
}

.benefit-box.show {
    opacity: 1;
    transform: translateY(0);
}

.benefit-box:hover {
    transform: translateY(-8px);
}

.benefit-box i {
    font-size: 30px;
    color: #2563eb;
    margin-bottom: 15px;
}

/* About */
#about {
    background: #f1f5f9;
}

/* Footer */
footer {
    background: #0f172a;
    color: white;
    padding: 20px;
    text-align: center;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="#">TechNova Solution</a>

<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
<span class="navbar-toggler-icon"></span>
</button>

<div class="collapse navbar-collapse justify-content-end" id="navbarNav">
<ul class="navbar-nav align-items-center">

<li class="nav-item">
<a class="nav-link active" href="#">Home</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#benefits">Benefits</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#about">About Us</a>
</li>

<li class="nav-item">
<a class="nav-link" href="#apply">Apply for Job</a>
</li>

<li class="nav-item">
<a href="HR/hr_login.php" class="btn btn-outline-warning ms-3" style="color:#000;">HR Panel</a>
</li>

<li class="nav-item">
<a href="admin/login.php" class="btn btn-outline-success ms-2" style="color:#000;">Admin Panel</a>
</li>

</ul>
</div>
</div>
</nav>


<!-- HERO -->
<section class="hero-section" id="home">
<div class="container">
<div class="card-custom">
<h1 class="mb-3">Human Resource Management System</h1>
<p class="mb-4">Welcome to HUMAN RESOURCE MANAGEMENT SYSTEM</p>
<a href="login.php" class="employee-btn">Employee Login</a>
<!-- <p class="mt-4"> Developed by: <b>GROUP-51 </b></p> -->
</div>
</div>
</section>


<!-- BENEFITS -->
<section id="benefits" class="section text-center">
<div class="container">
<h2>Benefits of HRM System</h2>

<div class="row g-4">

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-users"></i>
<h5>Employee Management</h5>
<p>Manage employee records and departments easily.</p>
</div>
</div>

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-clock"></i>
<h5>Attendance Tracking</h5>
<p>Monitor login, logout and working hours automatically.</p>
</div>
</div>

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-list-check"></i>
<h5>Task Management</h5>
<p>Assign and track employee tasks efficiently.</p>
</div>
</div>

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-shield-halved"></i>
<h5>Secure System</h5>
<p>Role-based authentication for Admin, HR and Employees.</p>
</div>
</div>

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-chart-line"></i>
<h5>Performance Monitoring</h5>
<p>Track productivity and generate reports easily.</p>
</div>
</div>

<div class="col-md-4">
<div class="benefit-box">
<i class="fa-solid fa-database"></i>
<h5>Centralized Database</h5>
<p>All HR operations managed from one system.</p>
</div>
</div>

</div>
</div>
</section>


<!-- ABOUT -->
<section id="about" class="section text-center">
<div class="container">
<h2>About Us</h2>
<p style="max-width:800px;margin:auto;">
TechNova Solution is an innovative IT company focused on building smart digital management systems.
Our HRM platform helps companies streamline employee management, attendance tracking,
and task monitoring with a secure and user-friendly interface. 
</p>
</div>
</section>


<!-- APPLY FOR JOB -->
<section id="apply" class="section text-center" style="background:white;">
<div class="container">
<h2>Apply for Job</h2>
<p style="max-width:700px;margin:auto;margin-bottom:30px;">
Join our team! We are looking for talented individuals to work with us.
Submit your application and our HR team will review it.
</p>
<a href="apply_job.php" class="btn btn-primary btn-lg" style="background:linear-gradient(135deg,#3b82f6,#2563eb);border:none;padding:12px 40px;">
<i class="fa-solid fa-paper-plane"></i> Apply Now
</a>
</div>
</section>


<!-- FOOTER -->
<footer>
© 2026 TechNova Solution | All Rights Reserved
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>

/* Scroll Animation */
const observer = new IntersectionObserver(entries => {
entries.forEach(entry => {
if(entry.isIntersecting){
entry.target.classList.add("show");
}
});
},{threshold:0.2});

document.querySelectorAll('.benefit-box, .card-custom').forEach(el => {
observer.observe(el);
});


/* Active Navbar on Scroll */
const sections = document.querySelectorAll("section");
const navLinks = document.querySelectorAll(".nav-link");

window.addEventListener("scroll", () => {
let current = "home";
sections.forEach(section => {
const sectionTop = section.offsetTop - 200;
if(window.scrollY >= sectionTop){
current = section.getAttribute("id");
}
});

navLinks.forEach(link => {
link.classList.remove("active");
const href = link.getAttribute("href");
if(href === "#" + current || (current === "home" && href === "#")){
link.classList.add("active");
}
});
});

</script>

</body>
</html>
<?php
include "config/db.php";

if(isset($_POST['submit_application'])){
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $city = mysqli_real_escape_string($conn, $_POST['city']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $qualification = mysqli_real_escape_string($conn, $_POST['qualification']);
    $position = mysqli_real_escape_string($conn, $_POST['position']);
    
    // Validate age
    $birthDate = new DateTime($dob);
    $today = new DateTime();
    $age = $today->diff($birthDate)->y;
    
    if($age < 18){
        echo "<script>alert('You must be 18 years or older to apply'); window.history.back();</script>";
        exit;
    }
    
    // Handle resume upload
    $resume = $_FILES['resume']['name'];
    $resume_tmp = $_FILES['resume']['tmp_name'];
    $resume_ext = strtolower(pathinfo($resume, PATHINFO_EXTENSION));
    $allowed = ['pdf', 'doc', 'docx'];
    
    if(!in_array($resume_ext, $allowed)){
        echo "<script>alert('Only PDF, DOC, DOCX files allowed'); window.history.back();</script>";
        exit;
    }
    
    $resume_new = time() . '_' . $resume;
    move_uploaded_file($resume_tmp, "uploads/" . $resume_new);
    
    $sql = "INSERT INTO job_applications (full_name, email, phone, city, dob, qualification, position, resume) 
            VALUES ('$full_name', '$email', '$phone', '$city', '$dob', '$qualification', '$position', '$resume_new')";
    
    if(mysqli_query($conn, $sql)){
        echo "<script>alert('Application submitted successfully!'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Apply for Job - HRMS</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
<style>
body {
    background: linear-gradient(135deg, #e0f2fe, #f8fafc);
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
.navbar {
    background: white;
    box-shadow: 0 2px 10px rgba(0,0,0,0.05);
}
.navbar-brand {
    font-weight: bold;
    color: #2563eb !important;
    font-size: 22px;
}
.form-container {
    max-width: 600px;
    margin: 100px auto 50px;
    background: white;
    padding: 40px;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.1);
}
.form-container h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 30px;
}
.form-label {
    font-weight: 600;
    color: #334155;
}
.btn-submit {
    background: linear-gradient(135deg,#3b82f6,#2563eb);
    color: white;
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 6px;
    font-size: 16px;
}
.btn-submit:hover {
    opacity: 0.9;
}
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top">
<div class="container">
<a class="navbar-brand" href="index.php">TechNova Solution</a>
<a href="index.php" class="btn btn-outline-primary">Back to Home</a>
</div>
</nav>

<div class="form-container">
<h2><i class="fa-solid fa-briefcase"></i> Apply for Job</h2>
<form method="POST" enctype="multipart/form-data">
    <div class="mb-3">
        <label class="form-label">Full Name</label>
        <input type="text" name="full_name" class="form-control" pattern="[A-Za-z ]+" title="Only letters and spaces allowed" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" pattern="[A-Za-z][A-Za-z0-9._-]*@[A-Za-z0-9.-]+[.][A-Za-z]{2,}" title="Email must start with a letter" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Phone Number</label>
        <input type="text" name="phone" class="form-control" pattern="[0-9]{10}" title="Phone number must be exactly 10 digits" required>
    </div>
    <div class="mb-3">
        <label class="form-label">City</label>
        <input type="text" name="city" class="form-control" pattern="[A-Za-z ]+" title="Only letters and spaces allowed" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Date of Birth</label>
        <input type="date" name="dob" id="dob" class="form-control" required onchange="calculateAge()">
        <small id="ageDisplay" class="text-muted"></small>
        <small id="ageError" class="text-danger" style="display:none;">You must be 18+ to apply</small>
    </div>
    <div class="mb-3">
        <label class="form-label">Qualification</label>
        <input type="text" name="qualification" class="form-control" pattern="[A-Za-z.]+" title="Only letters and dots allowed" placeholder="e.g., B.Tech, MCA, MBA" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Applying Position</label>
        <select name="position" class="form-control" required>
            <option value="">Select Position</option>
            <option>Software Developer</option>
            <option>Tester</option>
            <option>UI/UX Designer</option>
            <option>HR</option>
            <option>Business Analyst</option>
            <option>Project Manager</option>
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Resume Upload (PDF, DOC, DOCX)</label>
        <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx" required>
    </div>
    <button type="submit" name="submit_application" class="btn-submit" id="submitBtn">Submit Application</button>
</form>
</div>

<script>
function calculateAge(){
    const dob = document.getElementById('dob').value;
    if(!dob) return;
    
    const birthDate = new Date(dob);
    const today = new Date();
    let age = today.getFullYear() - birthDate.getFullYear();
    const monthDiff = today.getMonth() - birthDate.getMonth();
    
    if(monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())){
        age--;
    }
    
    const ageDisplay = document.getElementById('ageDisplay');
    const ageError = document.getElementById('ageError');
    const submitBtn = document.getElementById('submitBtn');
    
    ageDisplay.textContent = 'Age: ' + age + ' years';
    
    if(age < 18){
        ageError.style.display = 'block';
        ageDisplay.style.color = 'red';
        submitBtn.disabled = true;
        submitBtn.style.opacity = '0.5';
        submitBtn.style.cursor = 'not-allowed';
    } else {
        ageError.style.display = 'none';
        ageDisplay.style.color = 'green';
        submitBtn.disabled = false;
        submitBtn.style.opacity = '1';
        submitBtn.style.cursor = 'pointer';
    }
}
</script>

</body>
</html>

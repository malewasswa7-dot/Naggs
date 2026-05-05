<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>About Us - Naggalama Islamic Institute</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial, sans-serif;
    background:white;
    color:#111;
}

.site-header{
    background:white;
    padding:20px 60px;
    border-top:6px solid #087a34;
}

.header-inner{
    display:grid;
    grid-template-columns:1fr auto 1fr;
    align-items:center;
    gap:30px;
}

.header-left{
    text-align:left;
}

.header-left h1{
    color:#087a34;
    font-size:38px;
}

.header-left p{
    color:#087a34;
    margin-top:6px;
    font-size:15px;
}

.header-center{
    text-align:center;
}

.header-center img{
    width:120px;
    height:120px;
    object-fit:contain;
}

.header-right{
    text-align:right;
}

.arabic-name{
    color:#087a34;
    font-size:50px;
    direction:rtl;
    font-family:"Traditional Arabic","Amiri",serif;
    line-height:1.4;
}

.header-right p{
    color:#111;
    margin-top:6px;
    font-size:15px;
}

@media(max-width:768px){
    .site-header{
        padding:20px;
    }

    .header-inner{
        grid-template-columns:1fr;
        text-align:center;
    }

    .header-left,
    .header-right{
        text-align:center;
    }

    .header-left h1{
        font-size:26px;
    }

    .arabic-name{
        font-size:28px;
    }

    .header-center img{
        width:90px;
        height:90px;
    }
}

nav{
    background:#087a34;
    display:flex;
    justify-content:center;
    gap:35px;
    padding:18px;
}

nav a{
    color:white;
    text-decoration:none;
    font-weight:bold;
    font-size:17px;
}

nav a:hover{
    color:#111;
}

.page-banner{
    background:
        linear-gradient(rgba(0,0,0,0.45), rgba(0,0,0,0.45)),
        url("images/banner.jpg") center center/cover no-repeat;
    padding:120px 30px;
    text-align:center;
    color:white;
}

.page-banner h2{
    font-size:48px;
    margin-bottom:15px;
}

.page-banner p{
    font-size:20px;
}

.about-section{
    padding:70px 60px;
}

.about-container{
    max-width:1100px;
    margin:auto;
    display:grid;
    grid-template-columns:1.2fr 0.8fr;
    gap:40px;
    align-items:center;
}

.about-text h3{
    color:#087a34;
    font-size:34px;
    margin-bottom:20px;
}

.about-text p{
    line-height:1.8;
    margin-bottom:15px;
    font-size:17px;
}

.about-image{
    background:#087a34;
    min-height:320px;
    border-radius:14px;
    display:flex;
    align-items:center;
    justify-content:center;
    color:white;
    font-weight:bold;
}

.values-section{
    background:#087a34;
    padding:70px 60px;
    color:white;
}

.values-section h2{
    text-align:center;
    font-size:36px;
    margin-bottom:40px;
}

.values-grid{
    max-width:1100px;
    margin:auto;
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(230px,1fr));
    gap:25px;
}

.value-card{
    background:white;
    color:#111;
    padding:30px;
    border-radius:12px;
}

.value-card h3{
    color:#087a34;
    margin-bottom:12px;
}

.form-section{
    padding:70px 60px;
    background:white;
}

.form-container{
    max-width:1000px;
    margin:auto;
    display:grid;
    grid-template-columns:0.9fr 1.1fr;
    gap:40px;
    align-items:start;
}

.form-info h2{
    color:#087a34;
    font-size:34px;
    margin-bottom:20px;
}

.form-info p{
    line-height:1.8;
    margin-bottom:15px;
}

form{
    background:#f7f7f7;
    padding:35px;
    border-radius:14px;
    border-top:6px solid #087a34;
}

.form-row{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:15px;
}

label{
    display:block;
    font-weight:bold;
    margin-bottom:8px;
}

input, select, textarea{
    width:100%;
    padding:13px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:6px;
    font-size:15px;
}

textarea{
    height:130px;
    resize:none;
}

button{
    background:#087a34;
    color:white;
    border:none;
    padding:15px 35px;
    border-radius:6px;
    font-size:16px;
    font-weight:bold;
    cursor:pointer;
}

button:hover{
    background:#111;
}

footer{
    background:#087a34;
    color:white;
    padding:50px 60px;
}

.footer-grid{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:30px;
}

footer h3{
    margin-bottom:15px;
}

footer p{
    line-height:1.8;
}

.copyright{
    text-align:center;
    margin-top:30px;
    padding-top:20px;
    border-top:1px solid white;
}

@media(max-width:768px){


    nav{
        flex-wrap:wrap;
        gap:18px;
    }

    .about-container,
    .form-container,
    .form-row{
        grid-template-columns:1fr;
    }

    .page-banner h2{
        font-size:36px;
    }

    .about-section,
    .values-section,
    .form-section,
    footer{
        padding:45px 25px;
    }
}
</style>
</head>

<body>

<header class="site-header">
    <div class="header-inner">

        <!-- English name on the left -->
        <div class="header-left">
            <h1>Naggalama Islamic Institute</h1>
            <p>"Education is the key to succeess"</p>
           
        </div>

        <!-- Logo in the center -->
        <div class="header-center">
            <img src="images/logo.jpg" alt="School Logo">
        </div>

        <!-- Arabic name on the right -->
        <div class="header-right">
            <h2 class="arabic-name">معهد نغلاما الإسلامي</h2>
           
        </div>

    </div>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="curriculum.php">Curriculum</a>
    <a href="admissions.php">Admissions</a>
    <a href="news.php">News</a>
    <a href="gallery.php">Gallery</a>
    <a href="contact.php">Contact Us</a>
</nav>

<section class="page-banner">
    <h2>About Us</h2>
    <p>Building knowledge, discipline, faith, and future leaders.</p>
</section>

<section class="about-section">
    <div class="about-container">
        <div class="about-text">
            <h3>Who We Are</h3>
            <p>
                Naggalama Islamic Institute is a learning institution committed to providing
                quality education guided by Islamic values, discipline, and academic excellence.
            </p>
            <p>
                We aim to support every learner academically, morally, spiritually, and socially,
                preparing them to become responsible citizens and future leaders.
            </p>
            <p>
                Our school creates a supportive environment where students are encouraged to
                discover their potential, respect others, and work hard towards success.
            </p>
        </div>

        <div class="about-image">
            School Image / About Photo
        </div>
    </div>
</section>

<section class="values-section">
    <h2>Our Core Values</h2>

    <div class="values-grid">
        <div class="value-card">
            <h3>Faith</h3>
            <p>We promote Islamic values and spiritual growth.</p>
        </div>

        <div class="value-card">
            <h3>Discipline</h3>
            <p>We nurture responsible, respectful, and focused learners.</p>
        </div>

        <div class="value-card">
            <h3>Excellence</h3>
            <p>We encourage high academic performance and hard work.</p>
        </div>

        <div class="value-card">
            <h3>Leadership</h3>
            <p>We prepare students to serve and lead with integrity.</p>
        </div>
    </div>
</section>

<section class="form-section">
    <div class="form-container">
        <div class="form-info">
            <h2>Make an Inquiry</h2>
            <p>
                Would you like to know more about Naggalama Islamic Institute?
                Fill in this form and our team will get back to you.
            </p>
            <p>
                You may ask about admissions, fees, curriculum, boarding facilities,
                or general school information.
            </p>
        </div>

        <form action="about_inquiry.php" method="POST">
            <div class="form-row">
                <div>
                    <label>Full Name</label>
                    <input type="text" name="fullname" required>
                </div>

                <div>
                    <label>Phone Number</label>
                    <input type="text" name="phone" required>
                </div>
            </div>

            <label>Email Address</label>
            <input type="email" name="email">

            <label>Inquiry Type</label>
            <select name="inquiry_type" required>
                <option value="">Select inquiry type</option>
                <option value="Admissions">Admissions</option>
                <option value="Fees">Fees</option>
                <option value="Curriculum">Curriculum</option>
                <option value="Boarding">Boarding</option>
                <option value="General">General</option>
            </select>

            <label>Message</label>
            <textarea name="message" required></textarea>

            <button type="submit">Submit Inquiry</button>
        </form>
    </div>
</section>

<footer>
    <div class="footer-grid">
        <div>
            <h3>Naggalama Islamic Institute</h3>
            <p>Education is the key to success.</p>
        </div>

        <div>
            <h3>Contact Information</h3>
            <p>P.O. Box 22024, Naggalama (Uganda)</p>
            <p>Tel: +256 (0) 414 663617</p>
            <p>Email: admission@naggalamaislamic.com</p>
            <p>Email: info@naggalamaislamic.com</p>
        </div>

        <div>
            <h3>Admissions</h3>
            <p>Applications are open for the new term.</p>
            <p>Students can apply online through the admissions page.</p>
        </div>
    </div>

    <div class="copyright">
        &copy; <?php echo date("Y"); ?> Naggalama Islamic Institute. All rights reserved.
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>
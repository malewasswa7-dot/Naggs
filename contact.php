<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Contact Us - Naggalama Islamic Institute</title>

<style>
*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    font-family:Arial,sans-serif;
    background:white;
    color:#111;
}

.site-header{
    background:white;
    padding:20px 60px;
    border-top:9px solid #087a34;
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
}

.header-center img{
    width:150px;
    height:150px;
    object-fit:contain;
}

.header-right{
    text-align:right;
}

.arabic-name{
    color:#087a34;
    font-size:60px;
    direction:rtl;
    font-family:"Traditional Arabic","Amiri",serif;
}

.main-nav{
    background:#087a34;
    display:flex;
    justify-content:center;
    gap:30px;
    padding:18px;
}

.main-nav a{
    color:white;
    text-decoration:none;
    font-weight:bold;
}

.banner{
    background:
    linear-gradient(rgba(0,0,0,0.4),rgba(0,0,0,0.4)),
    url("images/banner.jpg") center center/cover no-repeat;
    padding:120px 30px;
    text-align:center;
    color:white;
}

.banner h2{
    font-size:48px;
}

.contact-main{
    padding:70px 60px;
}

.contact-container{
    max-width:1200px;
    margin:auto;
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:40px;
}

.contact-details h2,
.contact-form-box h2{
    color:#087a34;
    margin-bottom:25px;
    font-size:34px;
}

.contact-details p{
    margin-bottom:15px;
    line-height:1.8;
}

.directions-box{
    margin-top:30px;
    background:#f7f7f7;
    padding:25px;
    border-left:5px solid #087a34;
    border-radius:8px;
}

.direction-btn{
    display:inline-block;
    margin-top:15px;
    padding:12px 25px;
    background:#087a34;
    color:white;
    text-decoration:none;
    border-radius:6px;
}

.contact-form-box{
    background:#f7f7f7;
    padding:35px;
    border-radius:12px;
}

label{
    display:block;
    margin-bottom:8px;
    font-weight:bold;
}

input,textarea{
    width:100%;
    padding:13px;
    margin-bottom:18px;
    border:1px solid #ccc;
    border-radius:6px;
}

textarea{
    height:150px;
}

button{
    background:#087a34;
    color:white;
    border:none;
    padding:14px 30px;
    border-radius:6px;
    cursor:pointer;
}

.map-section{
    padding:60px;
}

.map-section h2{
    text-align:center;
    color:#087a34;
    margin-bottom:25px;
}

.map-section iframe{
    width:100%;
    height:450px;
    border:none;
    border-radius:12px;
}

footer{
    background:#087a34;
    color:white;
    width:100%;
    padding:50px 60px;
    margin:0;
}

.footer-grid{
    width:100%;
    max-width:1200px;
    margin:auto;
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
    .header-inner{
        grid-template-columns:1fr;
        text-align:center;
    }

    .header-left,
    .header-right{
        text-align:center;
    }

    .contact-container{
        grid-template-columns:1fr;
    }

    .contact-main,
    .map-section,
    footer{
        padding:40px 20px;
    }
}
</style>
</head>
<body>

<header class="site-header">
    <div class="header-inner">

        <div class="header-left">
            <h1>Naggalama Islamic Institute</h1>
            <p > Education is the key to success</p>
        </div>

        <div class="header-center">
            <img src="images/logo.jpg" alt="School Logo">
        </div>

        <div class="header-right">
            <h2 class="arabic-name">معهد نغلاما الإسلامي</h2>
        
        </div>

    </div>
</header>

<nav class="main-nav">
    <a href="index.php">Home</a>
    <a href="about.php">About Us</a>
    <a href="curriculum.php">Curriculum</a>
    <a href="admissions.php">Admissions</a>
    <a href="news.php">News</a>
    <a href="gallery.php">Gallery</a>
    <a href="contact.php">Contact Us</a>
</nav>

<section class="banner">
    <h2>Contact Us</h2>
</section>

<section class="contact-main">

    <div class="contact-container">

        <div class="contact-details">
            <h2>Get In Touch</h2>

            <p><strong>P.O. Box:</strong> 22024, Naggalama (Uganda)</p>
            <p><strong>Tel:</strong> +256 (0) 414 663617</p>
            <p><strong>Email:</strong> admission@naggalamaislamic.com</p>
            <p><strong>Email:</strong> info@naggalamaislamic.com</p>

            <div class="directions-box">
                <h3>How to Find Us</h3>

                <p>
                    Located in Naggalama Town, Mukono District, Uganda.
                </p>

                <p>
                    From Kampala, use Kampala–Jinja Road and branch toward Naggalama.
                </p>

                <a href="https://maps.google.com" target="_blank" class="direction-btn">
                    Get Directions
                </a>
            </div>
        </div>

        <div class="contact-form-box">
            <h2>Send Us a Message</h2>

            <form action="contact_process.php" method="POST">

                <label>Full Name</label>
                <input type="text" name="fullname" required>

                <label>Email Address</label>
                <input type="email" name="email" required>

                <label>Phone Number</label>
                <input type="text" name="phone" required>

                <label>Subject</label>
                <input type="text" name="subject" required>

                <label>Message</label>
                <textarea name="message" required></textarea>

                <button type="submit">Send Message</button>

            </form>
        </div>

    </div>

</section>

<section class="map-section">
    <h2>School Location</h2>

    <iframe
        src="https://www.google.com/maps/embed?pb=https://maps.app.goo.gl/RGnvhe7gorX6k5y77"
        loading="lazy"
        allowfullscreen="">
    </iframe>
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
            <p>Applications are open for the new intake.</p>
        </div>

    </div>

    <div class="copyright">
        &copy; <?php echo date("Y"); ?> Naggalama Islamic Institute
    </div>
</footer>

</body>
</html>
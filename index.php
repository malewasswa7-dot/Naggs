<?php include "db.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Naggalama Islamic Institute</title>
<style>
*{margin:0;padding:0;box-sizing:border-box} body{font-family:Arial,sans-serif;background:white;color:#111}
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
 
 nav{background:#087a34;display:flex;justify-content:center;gap:35px;padding:18px;flex-wrap:wrap}nav a{color:white;text-decoration:none;font-weight:bold;font-size:17px}nav a:hover{color:#111}.hero{background:linear-gradient(rgba(0,0,0,.35),rgba(0,0,0,.35)),url("images/banner.jpg") center/cover no-repeat;min-height:85vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:40px}.hero-content{color:white;max-width:900px}.hero-content h2{font-size:55px;margin-bottom:20px}.hero-content p{font-size:22px;margin-bottom:30px}.btn{display:inline-block;background:#087a34;color:white;padding:15px 35px;border-radius:6px;text-decoration:none;font-weight:bold}.btn:hover{background:white;color:#087a34}.section{padding:70px 60px;background:white}.principal{max-width:1100px;margin:auto;display:flex;align-items:center;gap:40px}.principal img{width:320px;height:350px;object-fit:cover;border-radius:10px}.principal-text h3{color:#087a34;font-size:32px;margin-bottom:20px}.principal-text p{line-height:1.8;margin-bottom:15px;font-size:17px}.news-section{background:#087a34;padding:70px 60px}.section-title{text-align:center;font-size:35px;margin-bottom:40px;color:white}.news-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(270px,1fr));gap:25px;max-width:1100px;margin:auto}.news-card{background:white;border-radius:10px;overflow:hidden}.news-card img{width:100%;height:200px;object-fit:cover}.news-card-content{padding:20px}.news-card-content h3{color:#087a34;margin-bottom:10px}.news-card-content p{color:#111;line-height:1.6}.quick-links{padding:70px 60px;background:white}.quick-links .section-title{color:#087a34}.links-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:25px;max-width:1000px;margin:auto}.link-box{background:#087a34;color:white;text-align:center;text-decoration:none;padding:30px;border-radius:10px;font-weight:bold}.link-box:hover{background:#111}footer{background:#087a34;color:white;padding:50px 60px}.footer-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(250px,1fr));gap:30px}footer h3{color:white;margin-bottom:15px}footer p{line-height:1.8}.copyright{text-align:center;margin-top:30px;padding-top:20px;border-top:1px solid white}@media(max-width:768px){header{padding:20px}.logo-section{flex-direction:column;text-align:center}nav{gap:18px}.hero-content h2{font-size:36px}.hero-content p{font-size:18px}.principal{flex-direction:column;text-align:center}.section,.news-section,.quick-links,footer{padding:45px 25px}}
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


<nav><a href="index.php">Home</a><a href="about.php">About Us</a><a href="curriculum.php">Curriculum</a><a href="admissions.php">Admissions</a><a href="news.php">News</a><a href="gallery.php">Gallery</a><a href="contact.php">Contact Us</a></nav>
<section class="hero"><div class="hero-content"><h2>Welcome to Naggalama Islamic Institute</h2><p>A center of academic excellence, discipline, and Islamic values.</p><a href="admissions.php" class="btn">Apply for Admission</a></div></section>
<section class="section"><div class="principal"><img src="images/principal.png" alt="Principal"><div class="principal-text"><h3>A Word from the Principal</h3><p>
It is my great privilege as the Principal of Naggalama Islamic Institute to welcome you to our website. I trust that you will gain insight into the school and the wonderful education it offers.</p><p>Naggalama Islamic Institute students are not only enabled to achieve highly academically but also are encouraged to take part in Arabic Language Competitions and many extracurricular drama, music, business enterprise, public speaking activities, trips and sporting events that are offered. The school’s continuing excellence in all these areas is testament to the enthusiasm and dedication of both students and staff.</p> 

<p>
The quality of learning and teaching is at the centre of any school’s success and both teachers and support staff work together to ensure that all students at the school have an appropriately challenging curriculum, matched to their ability, expertly delivered. Students are encouraged to think independently while being guided to achieve excellence in external examinations, participate fully in the life of the school and decide wisely on their future pathways.</p>
<strong> Principal</strong></div></div></section>
<section class="news-section"><h2 class="section-title">Latest News & Updates</h2><div class="news-grid">
<?php $news=mysqli_query($conn,"SELECT * FROM news ORDER BY created_at DESC LIMIT 3"); if($news && mysqli_num_rows($news)>0){while($row=mysqli_fetch_assoc($news)){ ?>
<div class="news-card"><img src="<?php echo !empty($row['image'])?'uploads/images/'.htmlspecialchars($row['image']):'images/news-placeholder.jpg'; ?>" alt="News Image"><div class="news-card-content"><h3><?php echo htmlspecialchars($row['title']); ?></h3><p><?php echo htmlspecialchars(substr($row['content'],0,120)); ?>...</p></div></div>
<?php }}else{echo "<p style='color:white;text-align:center;'>No news available yet.</p>";} ?>
</div></section>
<section class="quick-links"><h2 class="section-title">Quick Links</h2><div class="links-grid"><a href="admissions.php" class="link-box">Apply for Admission</a><a href="news.php" class="link-box">School News</a><a href="gallery.php" class="link-box">View Gallery</a><a href="contact.php" class="link-box">Contact Us</a></div></section>
<footer><div class="footer-grid"><div><h3>Naggalama Islamic Institute</h3><p>Education is the key to success.</p><p>Academic excellence, discipline, and Islamic values.</p></div><div><h3>Contact Information</h3><p>P.O. Box 22024, Naggalama (Uganda)</p><p>Tel: +256 (0) 414 663617</p><p>Email: admission@naggalamaislamic.com</p><p>Email: info@naggalamaislamic.com</p></div><div><h3>Admissions</h3><p>Applications are open for the new intake.</p><p>Students can apply online through the admissions page.</p></div></div><div class="copyright">&copy; <?php echo date("Y"); ?> Naggalama Islamic Institute. All rights reserved.</div></footer>
<script src="js/script.js"></script>
</body>
</html>

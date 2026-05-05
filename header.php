<style>.site-header{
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
    font-size:40px;
}

.header-left p{
    color:#111;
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
    font-size:55px;
    direction:rtl;
    font-family:"Traditional Arabic","Amiri",serif;
    line-height:1.8;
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
}</style>
<header>
<header class="site-header">
    <div class="header-inner">

        <!-- English name on the left -->
        <div class="header-left">
            <h1>Naggalama Islamic Institute</h1>
            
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

    </div>
</header>
<nav><a href="index.php">Home</a><a href="about.php">About Us</a><a href="curriculum.php">Curriculum</a><a href="admissions.php">Admissions</a><a href="news.php">News</a><a href="gallery.php">Gallery</a><a href="contact.php">Contact Us</a></nav>

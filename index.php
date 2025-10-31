<!DOCTYPE php>
<php lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Galaxy | Home</title>
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Poppins:wght@300;400;600;700&display=swap');

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: url('../ty_book_shop_project/imgs/home.jpg') center/cover no-repeat;
      background: linear-gradient(135deg, #faf8ff, #eef2ff, #fff8f5);
      font-family: 'Poppins', sans-serif;
      color: #2c2c2c;
      overflow-x: hidden;

    }

    /* HEADER */
    header {
      background: linear-gradient(135deg, #a18cd1, #fbc2eb);
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
      border-bottom: 1px solid rgba(255, 255, 255, 0.4);
    }

    header h1 {
      color: #060606;
      font-size: 2.4rem;
      font-family: 'Playfair Display', serif;
      letter-spacing: 1px;
      text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.4);
    }

    nav ul {
      list-style: none;
      display: flex;
      gap: 30px;
      align-items: center;
    }

    nav ul li a {
      color: #0e0d0d;
      text-decoration: none;
      font-size: 1rem;
      font-weight: 600;
      transition: color 0.3s;
    }

    nav ul li a:hover {
      color: #141114;
    }

    /* BUTTON STYLE */
    .nav-btn {
      padding: 8px 18px;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      color: #000;
      font-weight: 600;
      border: none;
      border-radius: 20px;
      cursor: pointer;
      text-decoration: none;
      transition: transform 0.3s, background 0.3s;
    }

    .nav-btn:hover {
      background: linear-gradient(135deg, #66a6ff, #89f7fe);
      transform: scale(1.05);
    }

    /* HERO */
    .hero {
      height: 100vh;
      background: url('./imgs/home.jpg') center/cover no-repeat;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
      color: rgb(6, 5, 5);
      position: relative;
    }

    .hero::after {
      content: "";
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      background: rgba(161, 140, 209, 0.55);
    }

    .hero-content {
      position: relative;
      z-index: 1;
      max-width: 700px;
      padding: 20px;
    }

    .hero-content h2 {
      font-size: 3rem;
      margin-bottom: 15px;
      font-family: 'Playfair Display', serif;
      color: #0c0c0c;
      text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.6);
    }

    .hero-content p {
      font-size: 1.2rem;
      color: #0b090b;
    }

    .cta-btn {
      margin-top: 20px;
      padding: 12px 25px;
      font-size: 1rem;
      font-weight: 600;
      background: linear-gradient(135deg, #89f7fe, #66a6ff);
      color: #0e0c0c;
      border: none;
      border-radius: 30px;
      cursor: pointer;
      transition: transform 0.3s, background 0.3s;
      text-decoration: none;
      display: inline-block;
    }

    .cta-btn:hover {
      background: linear-gradient(135deg, #66a6ff, #89f7fe);
      transform: scale(1.05);
    }

    /* FOOTER */
   footer {
  background: linear-gradient(135deg, #89f7fe, #66a6ff);
  color: black;
  text-align: center;
  padding: 6px 0px;
  font-family: 'Segoe UI', sans-serif;
  position: relative;
  bottom: 0;
  width: 100%;
  box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
}

.footer-container span {
  color: rgba(255, 0, 21, 1);
  font-weight: 600;
  text-shadow: 1px 1px 2px #000;
}

.footer-icons {
  margin-top: 10px;
}

.footer-icons a {
  color: blue;
  margin: 0 12px;
  font-size: 20px;
  transition: transform 0.3s, color 0.3s;
}

.footer-icons a:hover {
  color: #ffd700;
  transform: scale(1.3);
}

footer p {
  margin: 0;
  font-size: 16px;
  letter-spacing: 0.5px;
}
/* Navbar Base */
.navbar {
  list-style: none;
  display: flex;
  gap: 20px;
  background: #007bff;  /* Blue background */
  padding: 12px;
}

.navbar li {
  position: relative;
}

.navbar a {
  color: white;
  text-decoration: none;
  padding: 10px 14px;
  display: block;
  font-weight: 500;
  border-radius: 6px;
  transition: background 0.3s ease;
}

.navbar a:hover {
  background: #0056b3;
}
/* Dropdown menu hidden by default */
.dropdown-menu {
  display: block;
  position: absolute;
  top: 120%;              /* थोडा gap ठेवला */
  right: 0;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-10px);
  list-style: none;
  background: white;
  padding: 10px 0;
  min-width: 180px;
  border-radius: 10px;
  box-shadow: 0px 4px 10px rgba(0,0,0,0.15);
  z-index: 1000;
  transition: all 0.3s ease;
}

/* Dropdown item style */
.dropdown-menu li a {
  color: #333;
  padding: 10px 16px;
  display: block;
  font-size: 15px;
  border-radius: 6px;
  transition: all 0.3s ease;
}

.dropdown-menu li a:hover {
  background: #f2f2f2;
  color: #007bff;
}

/* On hover → show dropdown with animation */
.dropdown:hover .dropdown-menu {
  opacity: 1;
  visibility: visible;
  transform: translateY(0);
  top: 100%;
}

.nav-item .nav-link {
  color: #121111ff !important;
  font-weight: bold;
  padding: 6px 18px;
  border-radius: 12px;
  background: rgba(255, 255, 255, 0.08); /* glass effect */
  backdrop-filter: blur(8px);
  position: relative;
  transition: all 0.3s ease-in-out;
}

/* underline effect */
.nav-item .nav-link::after {
  content: '';
  position: absolute;
  left: 0;
  bottom: -4px;
  width: 0%;
  height: 3px;
  background: linear-gradient(90deg, #e91e63, #9c27b0);
  transition: width 0.3s;
  border-radius: 2px;
}

/* hover effect */
.nav-item .nav-link:hover {
  background: rgba(255, 255, 255, 0.25); /* glass hover */
  color: #ffeb3b !important; /* yellowish glow text */
  text-shadow: 0 0 8px #e91e63, 0 0 15px #9c27b0; /* neon glow */
  transform: scale(1.08);
}

/* underline animate */
.nav-item .nav-link:hover::after {
  width: 100%;
}


  </style>
</head>
<body>
  <!-- HEADER -->
  <header>
    <h1>Book Galaxy</h1>
    <nav>
      <ul>
        <li><a href="#">Home</a></li>
        <li><a href="./pages/categories.php">Categories</a></li>
        <li><a href="./pages/about.php">About</a></li>
        <li><a href="./pages/contact.php">Contact</a></li>
        <li><a href="./pages/feedback.php">Feedback</a></li>
         <li><a href="./pages/faq.php">FAQ's</a></li>
      
  <li class="dropdown">
  <a href="#"><i class="fas fa-user-tie"></i>
 My Account</a>
  <ul class="dropdown-menu">
    <li><a href="pages/edit_profile.php">👤 Edit Profile</a></li>
    <li><a href="pages/my_orders.php">📚 My Orders</a></li>
   
  </ul>
</li>


        <!-- <li><a href="../admin_pages/dashboard.php">Admin</a></li> -->
        <li><a href="./pages/login.php" class="nav-btn">Login</a></li> <!-- LOGIN BUTTON -->
        
        <li class="nav-item">
  <a class="nav-link" href="admin_pages/admin_login.php">
    <i class="fas fa-user-shield"></i>
  </a>
</li>

      </ul>
    </nav>
  </header>

  <!-- HERO -->
  <section class="hero">
    <div class="hero-content">
      <h2>Welcome to Book Galaxy</h2>
      <p>Discover amazing books in a colorful world of stories.</p>
      <a href="./pages/registration.php" class="cta-btn">Explore Now</a>
    </div>
  </section>

  <!-- FOOTER -->
  <!-- Include Font Awesome CDN in <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- Include Font Awesome CDN in <head> -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<footer>
  <div class="footer-container">
       

   
       <h3> <i class="fas fa-map-marker-alt"></i> Book Galaxy, Ahilyanagar, India. 7020558732</h3>
      </div>
      
      
    <!-- <p>&copy; Developed by <span>Vaishnavi Bhambare</span> & <span>Namrata Chavan</span> ✨✌</p> -->
    <div class="footer-icons">
    
        <h3><i class="fas fa-share-alt"></i> Follow Us <a href="https://wa.me/919999999999" target="_blank"><i class="fab fa-whatsapp"></i></a>
      <a href="https://github.com/vaishnavibhambare" target="_blank"><i class="fab fa-github"></i></a>
      <a href="https://www.instagram.com/vaishnavi" target="_blank"><i class="fab fa-instagram"></i></a>
      <a href="mailto:vaishnavi@example.com"><i class="fas fa-envelope"></i></a>
    </div>
  </div>
</footer>


</body>
</php>

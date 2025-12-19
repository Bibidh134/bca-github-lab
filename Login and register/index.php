<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Note Harmoney</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css" rel="stylesheet">
   

</head>

<body>
<section class="header">
    <nav>
        

        <div class="link" id="navlink">
            <i class="fa fa-window-close" onclick="hidemenu()"></i>

            <ul>
                <li><a href="#features">Features</a></li>
               
                <li><a href="#aboutus">About Us</a></li>
                <li><a href="Adminlogin.php">Admin</a></li>

            </ul>
        </div>
        <i class="fa fa-bars" onclick="showmenu()"></i>
    </nav>

    <div class="textbox">
        <h1>Welcome to Note Harmoney</h1>
        <p>Complete E-Learning Portal, A new wave of e-learning has begun</p><br><br>

        <a href="register.php" class="register-btn">Register Here!</a>
    </div>
</section>

<!-- Feature section -->
<section id="features" class="feature">
    <h2>Features</h2>
    <p>The Services we offer</p>
    <div class="row">
       
        </div>
        <div class="col">
            <h2>E-notes</h2><br>
            <p>Provide a notes about the programming language which enable the productive learning Lorem ipsum dolor sit amet consectetur adipisicing elit. Consequuntur, deleniti error totam corrupti ullam, architecto reiciendis earum rerum, adipisci numquam facere suscipit placeat necessitatibus fugiat natus rem fuga facilis nam. Lorem ipsum dolor sit amet consectetur adipisicing elit. Velit sed molestiae reiciendis omnis expedita blanditiis maiores quo nesciunt iusto a modi vitae, temporibus animi aut consectetur nam hic odit ab!</p>
        </div>
        <div class="col">
            <h2>Provide Note</h2><br>
            <p>All the student  give there notes views in this collective forum.  </p>
        </div>
    </div>
</section>



<!-- About us section -->
<section id="aboutus" class="aboutus">
    
    <a href="form.html" class="register-btn">About Us</a>
</section>

<!-- Footer section -->
<section class="footer">
    <h3>lets Socialize</h3>
    <i class="fa fa-facebook"></i>
    <i class="fa fa-instagram"></i>
    <i class="fa fa-twitter"></i>
    <i class="fa fa-linkedin"></i>
    <p>Dont forget to like, comment, share and subscribe</p>
    <div class="lastline">
        <i class="fa fa-copyright"></i>&nbsp;copyright 2021 Note Harmoney
        <div class="privacy">
            Privacy policy
        </div>
    </div>
</section>

<script>
    var navlink = document.getElementById("navlink");

    function showmenu() {
        navlink.style.right = "0";
    }

    function hidemenu() {
        navlink.style.right = "-200px";
    }

    // Smooth scrolling for navigation links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();

            const sectionId = this.getAttribute('href').substring(1);
            const section = document.getElementById(sectionId);

            window.scrollTo({
                top: section.offsetTop,
                behavior: 'smooth'
            });
        });
    });
</script>
</body>
</html>

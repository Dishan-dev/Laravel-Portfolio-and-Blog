<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Tech Insights</title>
    <style>
        .container1 {
            max-width: 800px;
            margin: 7rem auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            top: 5rem;
        }
        h1 {
            text-align: center;
            color: #333;
        }
        .para{
            margin:15px;
        }

    </style>
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dropdown.css') }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <!-- Box-icon -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <!-- MailerLite Universal -->
<script>
    (function(w,d,e,u,f,l,n){w[f]=w[f]||function(){(w[f].q=w[f].q||[])
    .push(arguments);},l=d.createElement(e),l.async=1,l.src=u,
    n=d.getElementsByTagName(e)[0],n.parentNode.insertBefore(l,n);})
    (window,document,'script','https://assets.mailerlite.com/js/universal.js','ml');
    ml('account', '995460');
</script>
<!-- End MailerLite Universal -->
</head>

<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-QSXY6FBJKF"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-QSXY6FBJKF');
</script>

<body>
    <header>
        <div class="nav container">
            <a href="{{ url('blog') }}" class="logo">Nex<span>Gen</span></a>
            <div class="btns">
                @if($authUser)
                    <div class="user">
                        <span class="hello">Hello <span class="name">{{ $authUser->name }} </span></span>
                        
                        <div class="dropdown">
                            <i class="fa-solid fa-user dropbtn"  onclick="myFunction()"></i>
                            <div id="myDropdown" class="dropdown-content">
                                <a href="{{ url('blog') }}">Home</a>
                                <a href="{{ url('about') }}">About</a>
                                
                                <a class="logout">
                                    <form method="POST" action="{{ route('blog.logout') }}">
                                    @csrf
                                    <button type="submit"><i class="fa-solid fa-right-from-bracket"></i>Logout</button>
                                    </form>
                                </a>
                            </div>
                        </div>
                        
                    </div>
                @else
                    <div class="login">
                        <a href="{{ route('blog.register') }}" class="">Sign Up</a>
                    </div>
                    <div class="register">
                        <a href="{{ route('blog.login') }}" class="">Login</a>
                    </div>
                @endif
            </div>
        </div>
    </header>

    <div class="container1">
        <h1>About Us</h1><hr>
        <p class="para">Welcome to <strong>NexGen</strong>, your number one source for all things technology. We're dedicated to giving you the very best of tech news, reviews, and tutorials, with a focus on reliability, customer service, and uniqueness.</p>

        <p class="para">Founded in 2023 by Bashitha, NexGen has come a long way from its beginnings. When Bashitha first started out, their passion for technology and innovation drove them to start their own blog. Today, NexGen serves readers all over the world and is thrilled to be a part of the ever-evolving tech industry.</p>

        <p class="para">We hope you enjoy our blog as much as we enjoy offering content to you. If you have any questions or comments, please don't hesitate to contact us.</p>

        <p class="para"><strong>Sincerely,</strong></p>
        <p class="para">Dishan Bashitha, Founder</p>
    </div>
    


    <footer>
        <div class="footer-container">
            <div class="sec aboutus">
                <h2>About me</h2>
                <p>Hello! I'm Bashitha, a passionate tech enthusiast and blogger. I love exploring the latest trends in technology and sharing my insights with the world. Join me on this journey as we delve into the fascinating world of tech together.</p>
                <ul class="sci">
                    <li><a href="https://www.facebook.com/profile.php?id=100091378673362&mibextid=kFxxJD"><i class="bx bxl-facebook"></i></a></li>
                    <li><a href="https://www.instagram.com/.bashitha.?igsh=N2M0ODExNHdvdnNr&utm_source=qr"><i class="bx bxl-instagram"></i></a></li>
                    <li><a href="https://github.com/dshnz29"><i class="bx bxl-github"></i></a></li>
                    <li><a href="https://www.linkedin.com/in/dishan-bashitha-60a138295?utm_source=share&utm_campaign=share_via&utm_content=profile&utm_medium=ios_app"><i class="bx bxl-linkedin"></i></a></li>
                </ul>
            </div>
            <div class="sec contactBx">
                <h2>Contact Info</h2>
                <ul class="info">
                    <li>
                        <span><i class='bx bxs-map'></i></span>
                        <span>Kurunegala, <br> Sri Lanka</span>
                    </li>
                    <li>
                        <span><i class='bx bx-envelope'></i></span>
                        <p><a href="mailto:dshnz029@gmail.com">dshnz029@gmail.com</a></p>
                    </li>
                    <li>
                        <span><i class='bx bx-world'></i></span>
                        <p><a href="https://bashitha.studio/">bashitha.studio</a></p>
                    </li>
                    <li>
                        <span><i class='bx bx-lock'></i></span>
                        <p><a href="{{ url('privacy') }}">Privacy Policy</a></p>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="main.js"></script>
    <script defer src="{{ asset('js/script.js') }}"></script>
    <script defer src="{{ asset('js/dropdown.js') }}"></script>
</body>
</html>

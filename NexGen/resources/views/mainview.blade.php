<!-- show.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $latestMainBlog->title }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/favicon.ico') }}">
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style2.css') }}">
    <link rel="stylesheet" href="{{ asset('css/dropdown.css') }}">
    <link rel="stylesheet" href="{{ asset('css/comments.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            color: #333;
        }

        .container1 {
            position: relative;
            max-width: 1200px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 30px;
            z-index: 1;
            top:-18rem;
        }

        h1 {
            color: #333;
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 20px;
        }
        h2{
            font-size: 1.5em;
            margin: 20px 0;
        }
        .header img {
            display: block;
            max-width: 100%;
            height: 80vh;
            width: 100%;
            margin-top:4.5rem;
            z-index: -1;
        }

        .author-website {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1em;
            color: #555;
            margin-bottom: 20px;
        }

        .author {
            font-weight: bold;
        }

        .website {
            font-style: italic;
            color: #777;
        }

        p {
            font-size: 1.2em;
            margin-bottom: 20px;
        }

        .published-date {
            font-style: italic;
            color: #777;
            text-align: center;
            margin-bottom: 30px;
        }

        .back-link {
            display: block;
            width: fit-content;
            margin: 0 auto;
            padding: 10px 20px;
            background-color: #333;
            color: white;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }

        .back-link:hover {
            background-color: #555;
        }

        .like-unlike-buttons {
            text-align: center;
            margin-top: 20px;
        }

        .like-unlike-buttons button {
            padding: 10px 20px;
            margin: 0 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
            display: inline-flex;
            align-items: center;
        }

        .like-button {
            background-color: #28a745;
            color: white;
        }

        .like-button:hover {
            background-color: #218838;
        }

        .unlike-button {
            background-color: #dc3545;
            color: white;
        }

        .unlike-button:hover {
            background-color: #c82333;
        }

        .like-unlike-buttons i {
            margin-right: 5px;
        }

        .like-count, .unlike-count {
            font-size: 1em;
            margin-left: 5px;
        }

        @media (max-width: 790px){
            h1 {
            color: #333;
            text-align: center;
            font-size: 1.6em;
            margin-bottom: 20px;
            }
            .container1{
                margin: 4rem 2rem;
            }
            p {
                font-size: 1em;
                margin-bottom: 20px;
            }

            .published-date {
                font-style: italic;
                color: #777;
                text-align: center;
                margin-bottom: 30px;
                font-size:0.8em;
            }

            .back-link {
                display: block;
                width: fit-content;
                margin: 0 auto;
                padding: 10px 20px;
                background-color: #333;
                color: white;
                text-align: center;
                text-decoration: none;
                border-radius: 5px;
                font-size: 14px;
            }
        }

        @media (max-width: 568px) {

            .container1{
                margin: 0rem 2rem;
                top: -11rem;
            }
            h1 {
                color: #333;
                text-align: center;
                font-size: 1.4em;
                margin-bottom: 20px;
            }
            h2{
                font-size: 1em;
                margin: 20px 0;
            }

            .header img {
                display: block;
                max-width: 100%;
                height: 50vh;
                width: 100%;
                margin-top:3.5rem;
                z-index: -1;
            }

            .author-website {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 0.5em;
                color: #555;
                margin-bottom: 20px;
            }

            .author {
                font-weight: bold;
            }

            .website {
                font-style: italic;
                color: #777;
            }

            p {
                font-size: 0.7em;
                margin-bottom: 20px;
            }

            .published-date {
                font-style: italic;
                color: #777;
                text-align: center;
                margin-bottom: 30px;
                font-size:0.5em;
            }

            .back-link {
                display: block;
                width: fit-content;
                margin: 0 auto;
                padding: 10px 20px;
                background-color: #333;
                color: white;
                text-align: center;
                text-decoration: none;
                border-radius: 5px;
                font-size: 10px;
            }

            .back-link:hover {
                background-color: #555;
            }

            .like-unlike-buttons {
                text-align: center;
                margin-top: 20px;
            }

            .like-unlike-buttons button {
                padding: 8px 16px;
                margin: 0 10px;
                border: none;
                border-radius: 5px;
                cursor: pointer;
                font-size: 0.6em;
                display: inline-flex;
                align-items: center;
            }

            .like-button {
                background-color: #28a745;
                color: white;
            }

            .like-button:hover {
                background-color: #218838;
            }

            .unlike-button {
                background-color: #dc3545;
                color: white;
            }

            .unlike-button:hover {
                background-color: #c82333;
            }

            .like-unlike-buttons i {
                margin-right: 5px;
            }

            .like-count, .unlike-count {
                font-size: 0.8em;
                margin-left: 5px;
            }
        }
    </style>
</head>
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
    <div class="header">
        <img src="{{ asset('mainimages/'.$latestMainBlog->image)  }}" alt="{{ $latestMainBlog->title }}">
    </div>
    <div class="container1">
        <h1>{{ $latestMainBlog->title }}</h1>
        <div class="author-website">
            <span class="author">By: {{ $latestMainBlog->author }}</span>
            <span class="website">NexGen Blog</span>
        </div>
            <p>{{ $latestMainBlog->content1 }}</p>
            <h2>{{ $latestMainBlog->subtitle1 }}</h2>
            <p>{{ $latestMainBlog->content2 }}</p>
            <p>{{ $latestMainBlog->content3 }}</p>
            <h2>{{ $latestMainBlog->subtitle2 }}</h2>
            <p>{{ $latestMainBlog->content4 }}</p>
            <div class="like-unlike-buttons">
            <form action="{{ route('blog.like', $latestMainBlog->id) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="like-button">
                    <i class="fas fa-thumbs-up"></i> Like 
                    <span class="like-count">{{ $latestMainBlog->likes }}</span>
                </button>
            </form>
            <form action="{{ route('blog.dislike', $latestMainBlog->id) }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit" class="unlike-button">
                    <i class="fas fa-thumbs-down"></i> Dislike 
                    <span class="unlike-count">{{ $latestMainBlog->dislikes }}</span>
                </button>
            </form>
        </div>
        <p class="published-date">Published on: {{ $latestMainBlog->created_at}}</p>
        <a href="{{ route('blog') }}" class="back-link">Back to all blogs</a>
    </div>

    <div class="comment-section">

        <h3>Comments</h3>

        @foreach($latestMainBlog->comments as $comment)
        <div class="comment-section1">
            <div class="image">
                <img class="img" src="{{ asset('images/user.png') }}" alt="">
            </div>

            <div class="comment">
                <p><strong>{{ $comment->name }}</strong> said:</p>
                <p>{{ $comment->comment }}</p>
            </div>
        </div>
        <hr>
        @endforeach

        <h3>Leave a Comment</h3>
        <form action="{{ route('comments.store') }}" method="POST">
            @csrf
            <input type="hidden" name="commentable_id" value="{{ $latestMainBlog->id }}">
            <input type="hidden" name="commentable_type" value="{{ get_class($latestMainBlog) }}">
            <div class="form-group">
                <label for="name">Name:</label>
                <input type="text" name="name" id="name" class="form-control" required>
            </div>
            <div class="form-group">
                <label for="comment">Comment:</label>
                <textarea name="comment" id="comment" class="form-control" rows="5" required></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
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
                        <span><i class='bx bx-lock'></i></span>
                        <p><a href="{{ url('privacy') }}">Privacy Policy</a></p>
                    </li>
                </ul>
            </div>
        </div>
    </footer>

        <script>
        let likeCount = 0;
        let unlikeCount = 0;

        function handleLike() {
            likeCount++;
            document.getElementById('likeCount').innerText = likeCount;
        }

        function handleUnlike() {
            unlikeCount++;
            document.getElementById('unlikeCount').innerText = unlikeCount;
        }
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.1/jquery.min.js" integrity="sha512-aVKKRRi/Q/YV+4mjoKBsE4x3H+BkegoM/em46NNlCqNTmUYADjBbeNefNxYV7giUp0VxICtqdrbqU7iVaeZNXA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="main.js"></script>
    <script defer src="{{ asset('js/script.js') }}"></script>
    <script defer src="{{ asset('js/dropdown.js') }}"></script>
</body>
</html>

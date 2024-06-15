<!-- show.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $latestMainBlog->title }}</title>
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            background-color: #f4f4f4;
            color: #333;
        }

        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background: white;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            font-size: 2.5em;
            margin-bottom: 20px;
        }

        img {
            display: block;
            max-width: 100%;
            height: auto;
            margin: 0 auto 20px auto;
            border-radius: 10px;
            width: 250px;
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
    </style>
</head>
<body>
    <div class="container">
        <h1>{{ $latestMainBlog->title }}</h1>
        <img src="{{ asset('mainimages/'.$latestMainBlog->image) }}" alt="{{ $latestMainBlog->title }}">
        <div class="author-website">
            <span class="author">By: {{ $latestMainBlog->author }}</span>
            <span class="website">NexGen Blog</span>
        </div>
        <p>{{ $latestMainBlog->content }}</p>
        <p class="published-date">Published on: {{ $latestMainBlog->created_at->format('M d, Y') }}</p>
        <a href="{{ route('blog') }}" class="back-link">Back to all blogs</a>
    </div>
</body>
</html>

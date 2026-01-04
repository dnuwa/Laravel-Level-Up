<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    @auth
        <h1>Welcome, {{ auth()->user()->name }}</h1>
        <form action="/logout" method="POST">
            @csrf
            <button type="submit">Logout</button>
        </form>
        <div style="border: 1px solid black;">
            <h2>Create a New Post</h2>
            <form action="/create-post" method="POST">
                @csrf
                <input type="text" name="title" placeholder="Post Title">
                <br>
                <textarea name="body" placeholder="Post Body"></textarea>
                <br>
                <button type="submit">Create Post</button>
            </form>
        </div>
        <div style="border: 1px solid black; margin-top: 20px; padding: 10px;">
            <h2>All Posts</h2>
            @foreach ($posts as $post)
                <div style="border: 1px solid gray; margin: 10px; padding: 10px;">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->body }}</p>
                    <p>By: {{ $post->user->name }}</p>
                    <p>
                        <a href="/edit-post/{{ $post->id }}">Edit</a>
                    </p>
                    <form action="/delete-post/{{$post->id}}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </div>
            @endforeach
        </div>
    @else
        <div>
            <h1>Login</h1>
            <form action="/login" method="POST">
                @csrf
                <input type="text" name="loginemail" placeholder="email">
                <input type="password" name="loginpassword" placeholder="password">
                <button type="submit">Login</button>
            </form>
        </div>
         <div>
        <h1>Register</h1>
        <form action="/register" method="POST">
            @csrf
            <input type="text" name="name" placeholder="name">
            <input type="text" name="email" placeholder="email">
            <input type="password" name="password" placeholder="password">
            <button type="submit">Register</button>
        </form>
        </div>
    @endauth

</body>
</html>

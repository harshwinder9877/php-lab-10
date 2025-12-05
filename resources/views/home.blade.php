<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>

<div style="border: 4px solid black; border-radius: 20px; padding: 30px; width: 600px; margin: 30px auto;">

<h1 style="font-size: 40px;">Login</h1>

@if (session('error'))
    <p style="color:red">{{ session('error') }}</p>
@endif

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="POST" action="/login">
    @csrf
    <input type="text" name="name" placeholder="name" style="width:300px; padding:10px;"><br><br>
    <input type="password" name="password" placeholder="password" style="width:300px; padding:10px;"><br><br>

    <button type="submit" style="padding:10px 25px;">Login</button>
</form>

<p style="font-size:20px; margin-top: 20px;">
    Not a member yet? Please <a href="/register">Sign Up</a> here
</p>

</div>

</body>
</html>

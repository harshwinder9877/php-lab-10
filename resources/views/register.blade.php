<!DOCTYPE html>
<html>
<head>
    <title>Registration</title>
</head>
<body>

<div style="border: 4px solid black; border-radius: 20px; padding: 30px; width: 600px; margin: 30px auto;">

<h1 style="font-size: 40px;">Registration</h1>

<form method="POST" action="/register">
    @csrf
    <input type="text" name="name" placeholder="name" style="width:300px; padding:10px;"><br><br>
    <input type="email" name="email" placeholder="email" style="width:300px; padding:10px;"><br><br>
    <input type="password" name="password" placeholder="password" style="width:300px; padding:10px;"><br><br>

    <button type="submit" style="padding:10px 25px;">Submit</button>
</form>

</div>

</body>
</html>

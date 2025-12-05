<!DOCTYPE html>
<html>
<head>
    <title>Document</title>
</head>
<body>

<h1>Hello {{ $username }}</h1>

<form method="POST" action="/logout">
    @csrf
    <button type="submit" style="padding:10px 25px;">Logout</button>
</form>

</body>
</html>

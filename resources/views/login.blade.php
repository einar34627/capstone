<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
      <form action="{{route('logincheck')}}" method = "post" >

        <input type="email" name="email" placeholder="Enter Your Email"><br>
        <input type="password" name="password" placeholder="Enter Your Password"><br>
        <input type="submit" name="login" value="Login">
    </form>
    <a href="/signup" class="signup">Don't have a Account?</a>
</body>
</html>
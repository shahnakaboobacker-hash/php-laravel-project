
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
<center> <div class= "container-fluid mt-5"  style="background-color:beige ;height=500px;width=300px;padding=20px;">
<h2>LOGIN</h2>
    <form method="POST" action="{{route('login')}}">
        @csrf
     <div class=mb-5 mt-5  > 
        <label>Email</label>
        <input type="email " name="email" ><br><br>
</div>
        <label>Password</label>
        <input type="pass"  name="password"><br><br>
        <input type="submit" name="submit">
</div>
</form></center>
</body>
</html>


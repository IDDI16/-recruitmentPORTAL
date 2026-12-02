<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <style>
        body{
            margin: 0px;
            background: #eee;
            height: 100vh;
            display: grid;
            place-items : center;

        }

        form {
            padding : 25px;
            width : 280px;
            border-radius: 8px;
            box-shadow: 0 0 10px #ccc;
        }

        button , input {
            width: 100%;
            padding: 10px;
            margin : 8px 0;
            box-sizing: border-box;
        }
    </style>
</head>
<body>
    

    <form action="/update" method="post">
        @if($errors->any())
        @foreach($errors->all() as $error)
        <p style="color:red;">{{$error}}</p>
            
        @endforeach
        @endif

        @if(session('status'))
        <p style="color: red">{{session('status')}}</p>
        @endif

         @if(session('success'))
        <p style="color: red">{{session('success')}}</p>
        @endif
            
        
    @csrf
    <p align=center>Update password page</p>
    <input type="hidden" name="token" placeholder="enter" value="{{ $token }}">
    <input type="email" name="email"  value="{{ $email }}">
    <input type="password" name="password" placeholder="password">
    <input type="password" name="password_confirmation" placeholder="password confirm">
    <button style="color:green">send</button>
    </form>
</body>
</html>
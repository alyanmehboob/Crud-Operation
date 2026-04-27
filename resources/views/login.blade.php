<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Login</title>
</head>
 
<body>
    <div class="d-flex justify-content-center align-items-center vh-100">

        <form action="{{url('/login')}}" method="POST" class="w-25 ">
            @csrf
            <h1>Login Form</h1>

            @error('login')
            <span class="text-danger">
                {{$message}}
            </span>
            @enderror

            <div class="form-group mt-3">
                <label for="exampleInputEmail1">Email address</label>
                <input value="{{old('email')}}" type="email" name="email" class="form-control" id="exampleInputEmail1" placeholder="Name">
                @error('email')
                <span class="text-danger">{{ $message }}</span>
                @enderror

            </div>


            <div class="form-group mt-3">
                <label for="exampleInputPassword1">Password</label>
                <input value="{{old('password')}}" type="password" name="password" class="form-control" id="exampleInputPassword1" placeholder="Email">
                @error('password')
                <span class="text-danger">
                    {{$message}}
                </span>
                @enderror
            </div>


            <div class="form-group form-check mt-3">
                <input type="checkbox" class="form-check-input" id="exampleCheck1">
                <label class="form-check-label" for="exampleCheck1">Remember me</label>
            </div>
            <p><a class="link-opacity-50-hover" href="signup">Signup</a></p>

            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


</body>

</html>
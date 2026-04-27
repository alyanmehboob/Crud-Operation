<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>Signup</title>
</head>

<body>
    <div class="d-flex justify-content-center align-items-center vh-100">

        <form action="{{url('/signup')}}" method="POST" class="w-25 ">
            @csrf
            <h1>Signup Form</h1>



            <div class="form-group mt-3">
                <label for=" name">Name</label>
                <input value="{{old('name')}}" placeholder="Name" type="text" class="form-control" id="name" name="name">
                @error('name')
                <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group mt-3">
                <label for="email">Email address</label>
                <input value="{{old('email')}}" placeholder="email" type="email" class="form-control" name="email" id="email">
                @error('email')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>

            <div class="form-group mt-3">
                <label for="exampleInputPassword1">Password</label>
                <input value="{{old('password')}}" type="password" class="form-control" placeholder="password" name="password">
                @error('password')
                <span class="text-danger">{{$message}}</span>
                @enderror
            </div>
 


            <p><a class="link-opacity-50-hover" href="login">Login</a></p>


            <button type="submit" class="btn btn-primary">Submit</button>
        </form>
    </div>


</body>

</html>

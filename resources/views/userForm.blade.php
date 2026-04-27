<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>User-From-Data</title>
</head>

<body>

    <form action="{{url('/userForm')}}" method="post" enctype="multipart/form-data" class="mx-auto mt-5 w-25">
            @csrf
        <!-- <p>{{ session()->getId();}}</p> i am check session create or not -->
        <h2 class="text-center my-4">Todo List</h2>
        @error('success')
        <span class="text-success">{{$message}}</span>

        @enderror
        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input value="{{old('name',$userform->name ?? '') }}" type="text" class="form-control" name="name" id="name" placeholder="Your Name">
            @error('name')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="subject" class="form-label">subject </label>
            <input value="{{old('subject' , $userform->subject ?? ''  )}}" type="text" class="form-control" name="subject" id="subject" placeholder="subject">

            @error('subject')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Address</label>
            <input value="{{old('address',$userform->address ?? '')}}" type="text" class="form-control" name="address" id="address" placeholder="Address">
            @error('address')
            <span class="text-danger">{{$message}}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label for="profile" class="form-label">Profile</label>

            <input value="{{old('profile')}}" type="file" class="form-control" name="profile" id="profile">

            @error('profile')
            <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <!-- <input type="submit" value="Submit" class="btn btn-primary">

        <a href="{{url('viewFormData')}}"><input type="button" class="btn btn-secondary" value="View data"></a>
        <a href="{{url('update')}}"><input type="button" class="btn btn-secondary" value="update"></a> -->







        <a href="{{url('viewFormData')}}"><input  type="submit" value="Submit" class="btn btn-primary"></a>
        <a href="{{url('viewFormData')}}"><input type="button" class="btn btn-secondary" value="View data"></a>

   
    </form>


</body>

</html>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <title>View-Form_Data</title>
</head>

<body>


    <p>Searh item not working please dont search</p>

    <div class="mx-auto mt-5 w-75 ">

        <form action="{{url('search')}}" method="get" class="form-inline my-2 my-lg-0 w-50 d-flex ">

            <input name="search" class="form-control mr-sm-2" type="search" placeholder="Search" aria-label="Search">
            <!-- <button class="btn btn-outline-success ms-3 my-2 my-sm-0" type="submit">Search</button> -->
            <input type="submit" value="Search" class="btn btn-outline-success ms-3 my-2 my-sm-0">
        </form>


        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Id</th>
                    <th scope="col">Name</th>
                    <th scope="col">Subject</th>
                    <th scope="col">Address</th>
                    <th scope="col">Profile</th>
                    <th scope="col">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($userform as $val)
                <tr>
                    <th>{{$val->id}}</th>
                    <td>{{$val->name}}</td>
                    <td>{{$val->subject}}</td>
                    <td style="width: 400px; word-wrap: break-word;">
                        {{$val->address}}
                    </td>
                    <td scope="col">

                        <img src="/uploads/{{ $val->profile }}" alt="Profile" width="50" height="55" class="rounded-circle">
                    </td>
                    <td scope="col" class="d-flex ">
                        <!-- <a class="btn btn-secondary mt-3 ms-3" href="edit/{{$val->id}}">edit</a> -->
                        <a class="btn btn-danger mt-3 ms-3" href="delete/{{$val->id}}">Delete</a>
                    </td>
                </tr>
                @endforeach
                <!-- {{ $userform->links() }} -->
            </tbody>
        </table>
        <div class="d-flex justify-content-center mt-4">
            {{ $userform->links('pagination::bootstrap-5') }}
        </div>
        <a href="{{url('userForm')}}"><input type="button" class="btn btn-secondary" value="Back Todo Form"> </a>
        <a href="{{url('logout')}}"><input type="button" class="btn btn-danger" value="Logout"></a>
    </div>
</body>
</html>
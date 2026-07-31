<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
</head>

<body>
    <div class="container">
        <div class="row">
            <div class="col-md-10">
                <table class="table">
                    <tr>
                        <th>id</th>
                        <th>Title</th>
                        <th>Decs</th>
                        <th>Desig</th>
                        <th>location</th>
                        <th>job_time</th>
                        <th>Company</th>
                        <th>Salary</th>
                        <th>user_id</th>
                        <th>type_id</th>
                        <th>Action</th>
                    </tr>
                    @foreach($data as $job)
                    <tr>
                        <td>{{$job['id']}}</td>
                        <td>{{$job['title']}}</td>
                        <td>{{$job['desc']}}</td>
                        <td>{{$job['desig']}}</td>
                        <td>{{$job['location']}}</td>
                        <td>{{$job['job_time']}}</td>
                        <td>{{$job['Company']}}</td>
                        <td>{{$job['Salary']}}</td>
                        <td>{{$job['user_id']}}</td>
                        <td>{{$job['type_id']}}</td>
                        <td>
                            <a href="{{route('updateForm', $job['id'])}}">Update</a> ||
                            <a href="{{route('delete', $job['id'])}}">Delete</a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

</body>

</html>
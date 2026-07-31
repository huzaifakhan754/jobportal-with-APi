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
                <h1>Update Form</h1>
                <form action="{{route('update',$data['id'])}}" method="post">
                    @csrf
                    <input type="text" value="{{$data['title']}}" class="form-control" name="title">
                    <textarea name="desc" class="form-control" placeholder="desc" id="">{{$data['desc']}}</textarea>
                    <input type="text" value="{{$data['desig']}}" class="form-control" placeholder="desig" name="desig">
                    <input type="text" value="{{$data['location'] }}" class="form-control" placeholder="locatioon" name="location">
                    <input type="text" value="{{$data['job_time']}}" class="form-control" placeholder="job timme" name="job_time">
                    <input type="text" value="{{$data['Company'] }}" class="form-control" placeholder="Company" name="Company">
                    <input type="number" value="{{$data['Salary']}}" class="form-control" placeholder="Salary" name="Salary">
                    <input type="number" value="{{$data['user_id']}}" class="form-control" placeholder="user id" name="user_id">
                    <input type="number" value="{{$data['type_id']}}" class="form-control" placeholder="type id" name="type_id">
                    <button type="submit" class="btn btn-success mt-4">Update +</button>
                </form>
            </div>
        </div>
    </div>
    
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>

</body>
</html>
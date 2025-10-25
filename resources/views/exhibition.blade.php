<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <h1>Exhibition Management</h1>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Exhibition name</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Location</th>
        </tr>
        @foreach ($exhibitions as $ex)
            <tr>
            <td>asd</td>
            <td>{{$ex->exhibition_name}}</td>
            <td>{{$ex->start_date}}</td>
            <td>{{$ex->end_date}}</td>
            <td>{{$ex->location}}</td>
            </tr>
        @endforeach
                
    </table>
</body>
</html>
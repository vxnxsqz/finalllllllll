<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body>
    <a href="{{route("home")}}">Home</a>
    <a href="{{route("about")}}">About</a>
    <a href="{{route("book")}}">Book list</a>

    <h2>รายชื่อหนังสือ</h2>
    <table border="1">
        <tr>
            <th>ลำดับ</th>
            <th>ชื่อหนังสือ</th>
            <th>ผู้แต่ง</th>
            <th>ปีที่พิมพ์</th>
        </tr>
        <tr>
            <td>1</td>
            <td>The Hobbit</td>
            <td>J.R.R. Tolkein</td>
            <td>1937</td>
        </tr>
        <tr>
            <td>2</td>
            <td>1984</td>
            <td>George Orwell</td>
            <td>1949</td>
        </tr>
        <tr>
            <td>3</td>
            <td>To Kill a Mockingbird</td>
            <td>Harper Lee</td>
            <td>1960</td>
        </tr>
    </table>
</body>
</html>
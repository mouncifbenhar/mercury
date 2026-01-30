<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

     <form action="/edit_group/{{$group->id}}" method="POST"
           class="bg-white p-4 rounded shadow">
        @csrf
        <label for="title" class="font-medium">group_title:</label><br>
        <input name="title" type="text"
               class="border rounded px-2 py-1 mt-1">
        <input type="submit" value="submit"
               class="ml-2 bg-blue-600 text-white px-3 py-1 rounded cursor-pointer">
    </form>

</body>
</html>

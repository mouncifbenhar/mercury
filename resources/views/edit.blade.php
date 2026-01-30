<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

    <form action="/edit_contact/{{$contact->id}}" method="POST" class="bg-white p-4 rounded shadow">
        @csrf
       <label for="name" class="font-medium">name</label><br>
       <input type="text" name="name"
              class="border rounded px-2 py-1 mt-1 w-full"><br>

       <label for="email" class="font-medium">email</label><br>
       <input type="text" name="email"
              class="border rounded px-2 py-1 mt-1 w-full"><br>

       <label for="phone" class="font-medium">phone_number</label><br>
       <input type="text" name="phone"
              class="border rounded px-2 py-1 mt-1 w-full"><br>

       <input type="submit" value="submit"
              class="mt-3 bg-blue-600 text-white px-4 py-1 rounded cursor-pointer">
    </form>

</body>
</html>

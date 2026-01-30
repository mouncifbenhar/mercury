<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Contacte</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

    <a href="/contact" class="text-blue-600 font-medium hover:underline">
        add_contacts
    </a>

    @if(session('success'))
     <p class="mt-2 text-green-700 bg-green-100 inline-block px-3 py-1 rounded">
        {{session('success')}}
     </p>
    @endif

    <form action="/create_group" method="POST" class="mt-4">
        @csrf
        <label class="font-medium">group_title:</label><br>
        <input name="title" type="text"
               class="border rounded px-2 py-1 mt-1">
        <input type="submit" value="submit"
               class="ml-2 bg-blue-600 text-white px-3 py-1 rounded cursor-pointer">
    </form>

    <form action="/search" method="POST" class="mt-3">
        @csrf
        <input type="text" name="search" placeholder="search..."
               class="border rounded px-2 py-1">
        <input type="submit" value="submit"
               class="ml-2 bg-gray-700 text-white px-3 py-1 rounded cursor-pointer">
    </form>

    @forelse ($groups as $group)    
        <h3 class="mt-4 font-semibold text-lg">
            {{$group->title}}
        </h3>

        <a href="/edit_group/{{$group->id}}"
           class="text-blue-600 hover:underline mr-2">
           Edit
        </a>

        <a href="/assing_group/{{$group->id}}"
           class="text-indigo-600 hover:underline mr-2">
           contacts
        </a>

        <form action="/delete_group/{{$group->id}}" method="POST" class="inline">
            @csrf
            <input type="submit" value="delete"
                   class="text-red-600 hover:underline cursor-pointer bg-transparent">
        </form>
    @empty
        <p class="mt-4 text-gray-500">
            there is no groups
        </p>
    @endforelse

</body>
</html>

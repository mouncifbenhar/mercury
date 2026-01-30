<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create contacte</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

    <form action="/create_contacts" method="POST" class="bg-white p-4 rounded shadow">
        @csrf
        <label class="font-medium">name</label><br>
        <input type="text" name="name" class="border rounded px-2 py-1 mt-1 w-full"><br>

        <label class="font-medium mt-2">email</label><br>
        <input type="text" name="email" class="border rounded px-2 py-1 mt-1 w-full"><br>

        <label class="font-medium mt-2">phone_number</label><br>
        <input type="text" name="phone" class="border rounded px-2 py-1 mt-1 w-full"><br>

        <input type="submit" value="submit"
               class="mt-3 bg-blue-600 text-white px-4 py-1 rounded cursor-pointer">
    </form>

    @if(session('success'))
     <p class="mt-2 text-green-700 bg-green-100 inline-block px-3 py-1 rounded">
         {{session('success')}}
     </p>
    @endif

    <form action="/search_contact" method="POST" class="mt-4 flex gap-2">
      @csrf
      <input type="text" name="search" placeholder="search by contact name"
             class="border rounded px-2 py-1 flex-1">
      <input type="submit" value="search"
             class="bg-gray-700 text-white px-3 py-1 rounded cursor-pointer">
    </form>

    <div class="mt-4 space-y-3">
        @forelse($contacts as $contact)
            <div class="bg-white p-3 rounded shadow">
                <h3 class="font-semibold">{{ $contact->name }} {{ $contact->phone }} {{ $contact->email }}</h3>
                
                <a href="/edit/{{ $contact->id }}" class="text-blue-600 hover:underline mr-2">Edit</a>

                <form action="/delete_contact/{{ $contact->id }}" method="POST" class="inline">
                    @csrf
                    <input type="submit" value="Delete"
                           class="text-red-600 hover:underline cursor-pointer bg-transparent">
                </form>

                <form action="/assign/{{ $contact->id }}" method="POST" class="mt-2 flex gap-2 items-center">
                    @csrf
                    <select name="assign_group" class="border rounded px-2 py-1">
                        @foreach($groups as $group)
                            <option value="{{ $group->id }}">{{ $group->title }}</option>
                        @endforeach
                    </select>
                    <input type="submit" value="assign"
                           class="bg-indigo-600 text-white px-2 py-1 rounded cursor-pointer">
                </form>
            </div>
        @empty
            <p class="text-gray-500">no contacts here</p>
        @endforelse
    </div>

</body>
</html>

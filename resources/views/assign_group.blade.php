<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Contacts</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-4">

    <p class="font-semibold text-lg mb-3">
        Group_contact: <span class="text-blue-600">{{ $group->title }}</span>
    </p>

    <div class="space-y-2">
        @forelse($contacts as $contact)
            <div class="bg-white p-2 rounded shadow">
                {{ $contact->name }} {{ $contact->email }} {{ $contact->phone }}
            </div>
        @empty
            <p class="text-gray-500">No contacts in this group</p>
        @endforelse
    </div>

</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Unread Announcements</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="max-w-4xl mx-auto py-10 px-4">

    <!-- Header -->
    <div class="flex justify-between items-center mb-2">
        <h1 class="text-3xl font-bold text-gray-800">Unread Announcements</h1>

        <a href="/mark-read"
           class="bg-green-500 text-white px-4 py-2 rounded-lg shadow hover:bg-green-600">
            Mark as Read
        </a>
    </div>

    <!-- Customer Info -->
    <div class="mb-6 text-sm text-gray-500">
        Viewing for Customer ID: <strong>1</strong>
    </div>

    <!-- List -->
    @forelse($announcements as $announcement)
        <div class="bg-white p-6 mb-4 rounded-xl shadow hover:shadow-md transition">

            <div class="flex justify-between items-start mb-2">
                <div>
                    <h2 class="text-lg font-semibold text-gray-800">
                        {{ $announcement->title }}
                    </h2>
                    <div class="text-xs text-gray-400">
                        ID: {{ $announcement->id }}
                    </div>
                </div>

                <span class="text-xs bg-orange-400 text-white px-2 py-1 rounded">
                    Unread
                </span>
            </div>

            <p class="text-gray-600 text-sm mb-3">
                {{ $announcement->content }}
            </p>

            <!-- Quick Action -->
            <a href="/mark-read?announcement_id={{ $announcement->id }}&customer_id=1"
               class="text-sm text-green-600 hover:underline">
               Mark as Read →
            </a>

        </div>
    @empty
        <div class="text-center text-gray-500 mt-10">
            🎉 No unread announcements
        </div>
    @endforelse

</div>

</body>
</html>
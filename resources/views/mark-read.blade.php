<!DOCTYPE html>
<html>
<head>
    <title>Mark as Read</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

<div class="bg-white p-8 rounded-xl shadow-lg w-full max-w-md">

    <h1 class="text-2xl font-bold text-center mb-4 text-gray-800">
        Mark Announcement as Read
    </h1>

    <p class="text-xs text-gray-400 mb-4 text-center">
        Use Announcement ID from the Unread page
    </p>

    <!-- Success -->
    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4 text-center">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error -->
    @if($errors->any())
        <div class="bg-red-100 text-red-700 p-3 rounded mb-4 text-center">
            {{ $errors->first() }}
        </div>
    @endif

    <form method="POST" action="/mark-read" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Announcement ID
            </label>
            <input type="number" name="announcement_id"
                value="{{ request('announcement_id') }}"
                class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none"
                required>
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700">
                Customer ID
            </label>
            <input type="number" name="customer_id"
                value="{{ request('customer_id') }}"
                class="w-full mt-1 p-2 border rounded-lg focus:ring-2 focus:ring-green-400 outline-none"
                required>
        </div>

        <button type="submit"
            class="w-full bg-green-500 text-white py-2 rounded-lg font-semibold hover:bg-green-600 transition">
            Submit
        </button>
    </form>

    <a href="/customer/1/unread"
       class="block text-center mt-4 text-sm text-gray-500 hover:underline">
        ← Back to Unread
    </a>

</div>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Mark Announcement as Read</title>
</head>
<body>

<h1>Mark as Read</h1>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form method="POST" action="/mark-read">
    @csrf

    <label>Announcement ID:</label><br>
    <input type="number" name="announcement_id" required><br><br>

    <label>Customer ID:</label><br>
    <input type="number" name="customer_id" required><br><br>

    <button type="submit">Submit</button>
</form>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>Unread Announcements</title>
</head>
<body>

<h1>Unread Announcements</h1>

<ul>
    @foreach($announcements as $announcement)
        <li>
            <strong>{{ $announcement->title }}</strong><br>
            {{ $announcement->content }}
        </li>
    @endforeach
</ul>

</body>
</html>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Redirect ke Login</title>
    <meta http-equiv="refresh" content="0;url={{ route('login') }}">
</head>
<body>
    <script>
        window.location.href = "{{ route('login') }}";
    </script>
    <p>Redirecting to login page...</p>
</body>
</html>

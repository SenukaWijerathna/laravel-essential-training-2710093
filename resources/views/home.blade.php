<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Homepage</h1>
    <p>Username: 
        @if ($name=='John')
            Johnny
            
        @else
            Stranger {{ $name }}
        @endif
    </p>
    <p>This is the homepage and will have rest of the links</p>

    
</body>
</html>
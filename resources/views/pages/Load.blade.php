<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <style>
        body {
            background-color: #blue;
        }
        .navbar {
            padding: 1rem;
        }
        .navbar ul {
            list-style-type: none;
            padding: 0;
        }
        .navbar li {
            display: inline;
            margin-right: 15px;
        }
        .navbar a {
            border: solid 2px yellow;
            color: white;
            text-decoration: none;
            transition: transform 0.4s ease-in-out;
        }
        .navbar a:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    
    <nav class="navbar bg-primary">
        <ul>
            <li>
                <a href="{{ route('Home') }}">Home</a>
            </li>
            <li>
                <a href="{{ route('Load') }}">Load</a>
            </li>
            <li>
                <a href="{{ route('Record') }}">Record</a>
            </li>
        </ul>
    </nav>
</body>
</html>

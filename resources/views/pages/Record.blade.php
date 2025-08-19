<!DOCTYPE html>
<html lang="en">
<head>
    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Home</title>
    <style>
        body {
            background-color: #purple;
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
            color: green;
            text-decoration: none;
        }
        .navbar a:hover {
            text-decoration: underline;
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

    <h5>

        Model - Model represents the information in the application. 
        <br><br>
        View - View is the presentation layer that displays the data to the user. 
        <br><br>
        Controller - Controller is the intermediary between the Model and View. 
        <br>
    </h5>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        body {
            background-color: lightgray;
            font-family: "Comic Sans MS", cursive;
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box {
            background-color: white;
            border: 3px solid black;
            width: 300px;
            padding: 15px;
            text-align: center;
        }

        h1 {
            color: blue;
            text-decoration: underline;
            font-size: 32px;
            margin-top: 5px;
            margin-bottom: 10px;
        }

        hr {
            border: 1px solid black;
        }

        p {
            font-size: 16px;
        }

        ul {
            list-style-position: inside;
            padding: 0;
            margin-top: 0;
        }
    </style>
</head>
<body>
    <div class="box">
        <h1>My Profile</h1>
        <p>Name: Thanakorn Wonkaonoi</p>
        <hr>

        <p><b>My Hobby</b></p>
        <ul>
            <li>Gaming</li>
            <li>Reading</li>
        </ul>

        <p><b>My Skill</b></p>
        <ul>
            <li>Javascript</li>
            <li>CSS</li>
        </ul>
    </div>
</body>
</html>
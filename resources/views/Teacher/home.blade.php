<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['./resources/css/app.css','./resources/js/app.js'])
</head>
<body>
    <div class="w-full h-screen flex ">
        <h1>Add Teacher</h1>
        <form action="" method="post">
            <input type="text" placeholder="Enter the name">
            <input type="text" placeholder="Enter the lastName">
            <input type="number" placeholder="Enter the Age">
            <input type="text" placeholder="Enter the Gender">
            <input type="number" placeholder="Enter the PhoneNumber">
            <button type="submit">Save</button>
        </form>
    </div>
</body>
</html>

<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">

    <link rel="stylesheet" href="https://v8.js-dos.com/latest/js-dos.css">
    <script src="https://v8.js-dos.com/latest/js-dos.js"></script>

    <style>
        html,
        body {
            margin: 0;
            height: 100%;
            overflow: hidden;
            background: #000;
        }

        #dos {
            width: 100%;
            height: 100%;
        }
    </style>
</head>

<body>

    <div id="dos"></div>

    <script>
        Dos(document.getElementById("dos"), {
            url: "/gam/doom.jsdos",
            style: "hidden",
            noSocialLinks: true
        });
    </script>

</body>

</html>

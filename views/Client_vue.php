<!doctype html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ecran Client</title>
    <style>
        body {
            height: 100vh;
            width: 100vw;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #e5e5e5;
        }

        #ecran-gab {
            width: 400px;
            height: 400px;
            /* border: 3px solid #000; */
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        #pub {
            width: 100%;
            height: 50%;
            overflow: hidden;
        }

        #pub img {
            width: 100%;
            height: 100%;
            object-fit:;
        }

        #carte {
            width: 100%;
            height: 50%;
            display: flex;
            flex-direction: column;
            border-top: 2px solid #210a0a;
        }

        #carte h2 {
            margin: 0;
            padding: 6px;
            text-align: center;
            font-size: 14px;
            /* border-bottom: 1px solid #000; */
        }

        #carte img {
            width: 100%;
            flex: 1;
            object-fit:cover;
        }
    </style>
</head>
<body>

    <div id="ecran-gab">
        <div id="pub">
            <img src="https://media.licdn.com/dms/image/v2/C4D05AQHLSmV7d-9EEQ/videocover-high/videocover-high/0/1671549924182?e=2147483647&v=beta&t=PDxvmJiq5UXYL1jF9obOHey_jP4xMbwX1WdSKVkfTLw">
        </div>
        <div id="carte">
            <h2>GAB PROCHES</h2>
            <img src="https://www.coordonnees-gps.fr/images/gps-og-image.jpg">
        </div>
    </div>

</body>
</html>
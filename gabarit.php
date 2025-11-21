<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <title><?= isset($titre) ? $titre : 'Mon Blog' ?></title>

    <style>
        body {
            margin: 0;
            padding: 0;
            font-family: "Segoe UI", sans-serif;
            background: #fff5fa; /* rose très clair */
            color: #555;
        }

        #global {
            width: 70%;
            margin: 40px auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(0,0,0,0.12);
            overflow: hidden;
        }

        header {
            background: linear-gradient(135deg, #ffb6d9, #ff9cc7); /* rose pastel */
            padding: 25px;
            text-align: center;
            color: white;
        }

        #titreBlog {
            margin: 0;
            font-size: 2.3em;
            color: white;
        }

        #contenu {
            padding: 30px 40px;
        }

        article {
            background: #ffeaf3;
            border-left: 6px solid #ff77b7;
            padding: 18px 22px;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .titreBillet {
            margin: 0;
            color: #ff3f8b;
        }

        time {
            font-size: 0.85em;
            color: #c24d79;
        }

        p {
            font-size: 1.08em;
            line-height: 1.65em;
        }

        hr {
            border: none;
            border-top: 1px solid #ffd7e6;
            margin: 30px 0;
        }

        footer {
            text-align: center;
            padding: 18px;
            font-size: 0.9em;
            background: #ffe6f2;
            color: #a83763;
            border-top: 2px solid #ffcce1;
        }

        a {
            color: white;
            text-decoration: none;
        }

        a:hover {
            opacity: 0.85;
        }
    </style>

</head>
<body>
    <div id="global">

        <header>
            <a href="index.php"><h1 id="titreBlog">Mon Blog</h1></a>
            <p>Bienvenue sur mon blog  🌸</p>
        </header>

        <div id="contenu">
            <?= $contenu ?>
        </div>

       

    </div>
</body>
</html>

<!DOCTYPE html>
<html>
<head>
    <title>Taller PHP</title>

    <style>
        body{
            margin:0;
            font-family: Arial, Helvetica, sans-serif;
            background: linear-gradient(135deg,#efe1ff,#d9b8ff);
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .card{
            background:white;
            padding:40px;
            border-radius:20px;
            box-shadow:0px 10px 25px rgba(0,0,0,0.1);
            text-align:center;
            width:350px;
        }

        h1{
            color:#7b2cbf;
            margin-bottom:30px;
        }

        .btn{
            display:block;
            text-decoration:none;
            background:#cdb4ff;
            color:#4a148c;
            padding:12px;
            margin:12px 0;
            border-radius:10px;
            font-weight:bold;
            transition:0.3s;
        }

        .btn:hover{
            background:#b185db;
            color:white;
            transform:scale(1.05);
        }
    </style>
</head>

<body>

<div class="card">
    <h1>Taller PHP</h1>

    <a class="btn" href="index.php?page=estudiantes">Ver Estudiantes</a>
    <a class="btn" href="index.php?page=envios">Ver Envíos</a>
    <a class="btn" href="index.php?page=calculadora"> Calculadora</a>

</div>

</body>
</html>
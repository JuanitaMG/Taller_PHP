<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Taller PHP</title>

    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  
    <style>
        body{
            background: linear-gradient(135deg,#f3e8ff,#e9d5ff);
            font-family: 'Segoe UI', sans-serif;
        }

        .card-custom{
            border-radius:20px;
            box-shadow:0 10px 25px rgba(0,0,0,0.1);
        }

        
        button,
        .btn,
        input[type="submit"]{
            background:#f9a8d4 !important;
            border:none !important;
            color:white !important;
            border-radius:12px !important;
            padding:10px 20px !important;
            transition:0.3s;
        }

        button:hover,
        .btn:hover,
        input[type="submit"]:hover{
            background:#f472b6 !important;
            transform:scale(1.05);
        }

        h1,h2,h3{
            color:#6b21a8;
            font-weight:bold;
        }
    </style>
</head>

<body class="p-4">

<div class="container">
    <div class="card card-custom p-4">

        <h1 class="text-center mb-4">Taller PHP</h1>

        <?php require $vista; ?>

    </div>
</div>

</body>
</html>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Credencial</title>
    <style>
        @page {
            margin: 0px;
        }
        body {
            margin: 0px;
            padding: 0px;
        }
        img {
            width: 100%;
            height: 100%;
            display: block;
        }
        /* Esta clase fuerza a DomPDF a crear una nueva página */
        .page-break {
            page-break-after: always;
        }
    </style>
</head>

<body>

    <div class="page-break">
        <img src="{{ $imagenBase64 }}" alt="Frente de la credencial">
    </div>

    <div>
        <img src="{{ $imagenTraseraBase64 }}" alt="Reverso de la credencial">
    </div>

</body>

</html>

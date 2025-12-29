<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>Hoja de Ruta #{{ $sheet->sheet_code }}</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }

        .meta {
            margin-bottom: 20px;
        }

        .meta table {
            width: 100%;
        }

        .meta td {
            padding: 5px;
        }

        table.items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table.items th,
        table.items td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }

        table.items th {
            background-color: #f0f0f0;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }

        .signatures {
            margin-top: 50px;
            width: 100%;
        }

        .signatures td {
            vertical-align: bottom;
            height: 60px;
        }

        .signature-line {
            border-top: 1px solid #000;
            width: 80%;
            margin: 0 auto;
            display: block;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>Manifiesto de Entrega / Hoja de Ruta</h1>
        <p>Departamento de Carnetización y Mensajería</p>
    </div>

    <div class="meta">
        <table>
            <tr>
                <td><strong>No. Manifiesto:</strong> {{ $sheet->sheet_code }}</td>
                <td><strong>Fecha Emisión:</strong> {{ now()->format('d/m/Y h:i A') }}</td>
            </tr>
            <tr>
                <td><strong>Mensajero:</strong> {{ $sheet->messenger->name }}</td>
                <td><strong>Total Envíos:</strong> {{ $sheet->carnets->count() }}</td>
            </tr>
        </table>
    </div>

    <table class="items">
        <thead>
            <tr>
                <th>#</th>
                <th>Destinatario</th>
                <th>Dirección / Teléfono</th>
                <th>Tipo</th>
                <th>Firma Recibido</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sheet->carnets as $carnet)
                <tr>
                    <td>{{ $carnet->tracking_code }}</td>
                    <td>
                        {{ $carnet->recipient_name }}<br>
                        <small>{{ $carnet->recipient_cedula }}</small>
                    </td>
                    <td>
                        {{ Illuminate\Support\Str::limit($carnet->address_full, 50) }}<br>
                        <small>Tel: {{ $carnet->recipient_phone }}</small>
                    </td>
                    <td>{{ $carnet->delivery_type }}</td>
                    <td></td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="signatures">
        <table style="width: 100%">
            <tr>
                <td style="text-align: center; width: 50%">
                    <div class="signature-line"></div>
                    <p>Entregado Por (Mensajero)</p>
                </td>
                <td style="text-align: center; width: 50%">
                    <div class="signature-line"></div>
                    <p>Recibido Conforme (Supervisor)</p>
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <p>Este documento es un registro oficial de entrega de documentos sensibles.</p>
        <p>Generado digitalmente el {{ now()->format('d/m/Y H:i:s') }}</p>
    </div>
</body>

</html>
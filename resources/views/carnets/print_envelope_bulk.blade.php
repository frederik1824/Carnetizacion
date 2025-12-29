<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impresión Masiva de Sobres</title>
    <style>
        @page {
            size: Env10 landscape;
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 12pt;
        }

        .envelope {
            width: 9.5in;
            height: 4.125in;
            position: relative;
            page-break-after: always;
            /* Force new page for each envelope */
        }

        .envelope:last-child {
            page-break-after: avoid;
        }

        .recipient {
            position: absolute;
            top: 2in;
            left: 4in;
            font-size: 14pt;
            line-height: 1.5;
            width: 5in;
        }

        @media print {
            body {
                -webkit-print-color-adjust: exact;
            }
        }
    </style>
    <script>
        window.onload = function () {
            window.print();
        }
    </script>
</head>

<body>
    @foreach($carnets as $carnet)
        <div class="envelope">
            <div class="recipient">
                <span style="font-size: 10pt; color: #555;">Tracking: {{ $carnet->tracking_code }}</span><br>
                <strong>{{ $carnet->recipient_name }}</strong><br>
                {{ $carnet->address_full }}<br>
                @if($carnet->sector)
                    {{ $carnet->sector }}<br>
                @endif
                @if($carnet->city)
                    {{ $carnet->city }}<br>
                @endif
                <br>
                <span style="font-size: 11pt">Tel: {{ $carnet->recipient_phone }}</span>
                @if($carnet->notes)
                    <br><br>
                    <div style="font-size: 10pt; font-style: italic; border-top: 1px solid #ccc; padding-top: 5px;">
                        <strong>Nota:</strong> {{ $carnet->notes }}
                    </div>
                @endif
            </div>
        </div>
    @endforeach
</body>

</html>
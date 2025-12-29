<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sobre - {{ $carnet->recipient_name }}</title>
    <style>
        @page {
            size: Env10 landscape;
            /* Request Envelope #10 specifically */
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 12pt;
            width: 9.5in;
            height: 4.125in;
            position: relative;
        }

        .sender {
            position: absolute;
            top: 0.5in;
            left: 0.5in;
            font-size: 10pt;
            line-height: 1.4;
        }

        .recipient {
            position: absolute;
            top: 2in;
            left: 4in;
            font-size: 14pt;
            line-height: 1.5;
            width: 5in;
        }

        .logo {
            font-weight: bold;
            text-transform: uppercase;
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
</body>

</html>
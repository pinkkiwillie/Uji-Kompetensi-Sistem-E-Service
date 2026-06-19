<!DOCTYPE html>
<html>
    <head>
        <meta charset="utf-8">
        <title>Struk Servis</title>

        <style>
            body{
                font-family: Arial, sans-serif;
                font-size: 14px;
                padding:20px;
            }

            h2{
                text-align:center;
            }

            hr{
                margin:15px 0;
            }
        </style>
    </head>
    <body>

        <h2>STRUK SERVIS</h2>

        <hr>
        
        <p>
            <strong>Kode Servis :</strong>
            {{ $servis->kode_servis }}
        </p>

        <p>
            <strong>Pelanggan :</strong>
            {{ $servis->nama_pelanggan }}
        </p>

        <p>
            <strong>Perangkat :</strong>
            {{ $servis->merk }} {{ $servis->tipe }}
        </p>

        <p>
            <strong>Teknisi :</strong>
            {{ $servis->nama_teknisi }}
        </p>

        <p>
            <strong>Keluhan :</strong>
            {{ $servis->keluhan }}
        </p>

        <hr>

        <p>
            Terima kasih telah menggunakan layanan kami.
        </p>

    </body>
</html>
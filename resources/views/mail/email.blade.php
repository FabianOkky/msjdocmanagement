<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $subject }}</title>
</head>
<body>
    <div style="font-family: Arial, sans-serif; color: #333;">
        <h1 style="color: #4CAF50;">{{ $subject }}</h1>
        <ul style="list-style-type: none; padding: 0;">
            @foreach ($data as $i)
                <li style="margin-bottom: 10px;">
                    <strong>{{ $i->judul }}</strong><br>
                    Tipe: {{ $i->type }}<br>
                    Kategori: {{ $i->nama }}<br>
                    Document Number: {{ $i->no_dokumen }}<br>
                    Expiry Date: {{ \Carbon\Carbon::parse($i->tanggal_expired)->format('d/m/Y') }}
                </li>
            @endforeach
        </ul>
        <p style="font-style: italic; color: #777;">Thank you for your attention.</p>
    </div>
</body>
</html>
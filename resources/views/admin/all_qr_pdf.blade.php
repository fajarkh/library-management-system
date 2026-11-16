<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <title>{{ __('admin.books_qr_code_list') }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            margin: 20px;
        }

        h1 {
            text-align: center;
            margin-bottom: 30px;
        }

        .qr-container {
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
        }

        .qr-item {
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 8px;
            padding: 10px;
            width: 30%;
            margin: 10px;
        }

        img {
            width: 120px;
            height: 120px;
        }

        p {
            margin: 5px 0;
            font-size: 14px;
        }

        .book-title {
            font-weight: bold;
        }

        .book-code {
            color: #555;
        }
    </style>
</head>
<body>
  <h2>📚 {{ __('admin.books_qr_code_list') }}</h2>
  <p style="text-align:center; margin-bottom:20px;">
    {{ __('admin.each_qr_code_below') }}
  </p>

  <div class="qr-container">
    @foreach($qrData as $data)
      <div class="qr-item">
        <img src="data:image/png;base64,{{ $data['qr_base64'] }}" alt="{{ __('admin.qr_code') }}">
        <div class="book-title">{{ $data['title'] }}</div>
        <div class="book-code">{{ $data['code'] }}</div>
      </div>
    @endforeach
  </div>
</body>
</html>

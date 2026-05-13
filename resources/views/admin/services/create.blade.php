<!DOCTYPE html>
<html>
<head>
    <title>Tambah Layanan</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #0f172a;
            color: white;
        }

        .container {
            max-width: 500px;
            margin: auto;
            padding: 22px;
        }

        .header {
            background: linear-gradient(135deg, #1e293b, #0f172a);
            padding: 24px;
            border-radius: 24px;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 30px;
        }

        .header p {
            color: #cbd5e1;
        }

        .card {
            background: #1e293b;
            padding: 22px;
            border-radius: 20px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 14px;
            border-radius: 14px;
            border: none;
            box-sizing: border-box;
            margin-bottom: 12px;
        }

        input[type="file"] {
            background: #f8fafc;
        }

        .btn {
            display: inline-block;
            padding: 13px 15px;
            border-radius: 12px;
            text-decoration: none;
            border: none;
            font-weight: bold;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-primary {
            background: #06b6d4;
            color: white;
        }

        .btn-secondary {
            background: #334155;
            color: white;
        }

        .error {
            background: #ef4444;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="header">
        <h1>Tambah Layanan</h1>
        <p>Tambahkan layanan baru untuk customer.</p>
    </div>

    <div class="card">

        @if ($errors->any())
            <div class="error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST"
              action="{{ route('services.store') }}"
              enctype="multipart/form-data">

            @csrf

            <label>Nama Layanan</label>
            <input type="text" name="name" value="{{ old('name') }}" required>

            <label>Harga</label>
            <input type="number" name="price" value="{{ old('price') }}" required>

            <label>Durasi / Menit</label>
            <input type="number" name="duration" value="{{ old('duration') }}" required>

            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description') }}</textarea>

            <label>Foto Layanan</label>
            <input type="file" name="image" accept="image/*">

            <button type="submit" class="btn btn-primary">
                Simpan
            </button>

            <a href="{{ route('services.index') }}" class="btn btn-secondary">
                Kembali
            </a>

        </form>

    </div>

</div>

</body>
</html>
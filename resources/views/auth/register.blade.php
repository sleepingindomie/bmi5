<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background-color: #1a1a1a;
            color: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh; 
            margin: 0;
            padding: 20px; 
            box-sizing: border-box;
        }

        .container {
            background-color: #2c2c2c;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.5);
            width: 100%;
            max-width: 500px;
            box-sizing: border-box;
            border: 1px solid #444;
            display: flex; 
            flex-direction: column;
            gap: 20px; 
        }

        h2 {
            text-align: center;
            color: #e0e0e0;
            margin-bottom: 10px;
            font-size: 2em;
        }

        .success-message {
            background-color: #214d2e; 
            color: #82e29e; 
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 1px solid #3c8d50; 
            text-align: center;
        }

        .error-message {
            background-color: #4a1c1c; 
            color: #ff6b6b; 
            padding: 15px;
            border-radius: 8px; 
            margin-bottom: 20px;
            border: 1px solid #7a2c2c; 
        }

        .error-message {
            background-color: #4a1c1c;
            color: #ff6b6b;
            padding: 15px;
            border-radius: 8px;
            border: 1px solid #7a2c2c;
        }

        .error-message ul {
            list-style-type: none;
            margin: 0;
            padding: 0;
        }
        
        .form-group {
            margin-bottom: 10px; 
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #bdbdbd;
        }

        .form-group input, .form-group textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #555;
            border-radius: 8px;
            background-color: #383838;
            color: #f0f0f0;
            font-size: 1em;
            box-sizing: border-box;
            transition: border-color 0.3s, box-shadow 0.3s;
            resize: vertical;
        }

        .form-group input:focus, .form-group textarea:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.25);
        }

        .submit-button {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background-color: #28a745;
            color: white;
            font-size: 1.1em;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s, transform 0.2s;
        }

        .submit-button:hover {
            background-color: #218838;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Halaman Registrasi</h2>

        {{-- Section untuk menampilkan pesan sukses --}}
        @if (session('success'))
            <div class="success-message">
                <p>{{ session('success') }}</p>
            </div>
        @endif

        {{-- Section untuk menampilkan pesan error validasi dari Laravel --}}
        @if ($errors->any())
            <div class="error-message">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/register" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap:</label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required>
            </div>
            
            <div class="form-group">
                <label for="no_ktp">No. KTP:</label>
                <input type="text" id="no_ktp" name="no_ktp" value="{{ old('no_ktp') }}" required>
            </div>
            
            <div class="form-group">
                <label for="alamat_rumah">Alamat Rumah:</label>
                <textarea id="alamat_rumah" name="alamat_rumah">{{ old('alamat_rumah') }}</textarea>
            </div>

            <div class="form-group">
                <label for="email">Alamat Email:</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            </div>
            
            <div class="form-group">
                <label for="nomer_hp">Nomor HP:</label>
                <input type="tel" id="nomer_hp" name="nomer_hp" value="{{ old('nomer_hp') }}">
            </div>

            <div>
                <button type="submit" class="submit-button">Daftar</button>
            </div>
        </form>
    </div>
</body>
</html>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Lagu - Alifiaazzahra</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #ffc0cb 0%, #e2ebf0 50%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        .cute-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 4px solid rgba(255, 255, 255, 0.6);
            padding: 35px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 182, 193, 0.3);
            width: 100%;
            max-width: 450px;
            box-sizing: border-box;
        }
        h1 {
            font-family: 'Fredoka One', cursive;
            color: #7d5fff;
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            text-shadow: 2px 2px 0px #fff;
        }
        .error-list {
            background: #fff0f2;
            border-left: 5px solid #ff4757;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            color: #ff4757;
            font-size: 0.9rem;
            font-weight: 700;
        }
        .form-group {
            margin-bottom: 18px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 700;
            color: #57606f;
            font-size: 0.95rem;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px 18px;
            border: 2px solid #ffe4e6;
            border-radius: 50px;
            box-sizing: border-box;
            font-family: 'Quicksand', sans-serif;
            font-size: 0.95rem;
            font-weight: 700;
            color: #4b4b4b;
            background: rgba(255, 255, 255, 0.9);
            transition: all 0.3s;
        }
        input[type="text"]:focus {
            outline: none;
            border-color: #7d5fff;
            box-shadow: 0 0 10px rgba(125, 95, 255, 0.2);
            background: #fff;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 25px;
        }
        button {
            flex: 2;
            background: linear-gradient(135deg, #74b9ff 0%, #0984e3 100%);
            color: white;
            border: none;
            padding: 12px;
            border-radius: 50px;
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 5px 15px rgba(116, 185, 255, 0.3);
            transition: all 0.2s;
            border: 2px solid #fff;
        }
        button:hover { transform: scale(1.03); box-shadow: 0 8px 20px rgba(116, 185, 255, 0.5); }
        
        .btn-back {
            flex: 1;
            background: #f1f2f6;
            color: #57606f;
            text-decoration: none;
            padding: 12px;
            border-radius: 50px;
            font-family: 'Fredoka One', cursive;
            font-size: 1rem;
            text-align: center;
            transition: background 0.2s;
            border: 2px solid #fff;
        }
        .btn-back:hover { background: #e4e7eb; }
        
        .cute-footer {
            margin-top: 25px;
            font-family: 'Fredoka One', cursive;
            font-size: 0.85rem;
            color: #7d5fff;
        }
    </style>
</head>
<body>

<div class="cute-card">
    <h1>📝 Edit Track</h1>

    @if ($errors->any())
        <div class="error-list">
            <ul style="margin: 0; padding-left: 15px;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/lagu/{{ $lagu->id }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label>Judul Lagu 🎵</label>
            <input type="text" name="judul_lagu" value="{{ $lagu->judul_lagu }}">
        </div>

        <div class="form-group">
            <label>Penyanyi 🎤</label>
            <input type="text" name="penyanyi" value="{{ $lagu->penyanyi }}">
        </div>

        <div class="form-group">
            <label>Genre 🌸</label>
            <input type="text" name="genre" value="{{ $lagu->genre }}">
        </div>

        <div class="btn-group">
            <a href="/lagu" class="btn-back">Cancel</a>
            <button type="submit">Update</button>
        </div>
    </form>
</div>

<div class="cute-footer">Created by 💫 alifiaazzahra</div>

</body>
</html>
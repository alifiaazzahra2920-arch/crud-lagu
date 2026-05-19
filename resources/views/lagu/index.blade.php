<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Cute Playlist - Alifiaazzahra</title>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Quicksand', sans-serif;
            background: linear-gradient(135deg, #ffc0cb 0%, #e2ebf0 50%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
            padding: 50px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            box-sizing: border-box;
        }

        /* Container Utama Bikin Lebih Solid & Pasti Muncul */
        .cute-container {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 4px solid #ffffff;
            padding: 35px;
            border-radius: 30px;
            box-shadow: 0 15px 35px rgba(255, 182, 193, 0.4);
            width: 100%;
            max-width: 850px;
            box-sizing: border-box;
        }

        h1 {
            font-family: 'Fredoka One', cursive;
            color: #7d5fff;
            text-align: center;
            margin-top: 0;
            margin-bottom: 25px;
            font-size: 2.2rem;
            text-shadow: 2px 2px 0px #fff;
            letter-spacing: 1px;
        }

        .btn-add {
            display: inline-block;
            background: linear-gradient(135deg, #ff758c 0%, #ff7eb3 100%);
            color: white;
            padding: 12px 25px;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 700;
            font-size: 0.95rem;
            margin-bottom: 25px;
            box-shadow: 0 8px 15px rgba(255, 117, 140, 0.3);
            transition: all 0.3s ease;
            border: 2px solid #fff;
        }

        .btn-add:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 20px rgba(255, 117, 140, 0.5);
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 12px;
        }

        th {
            font-family: 'Fredoka One', cursive;
            color: #57606f;
            padding: 12px;
            text-align: left;
            font-size: 1rem;
        }

        tbody tr {
            background: rgba(255, 255, 255, 0.95);
            box-shadow: 0 5px 10px rgba(0,0,0,0.02);
            transition: all 0.3s ease;
        }

        tbody tr:hover {
            transform: translateY(-3px);
            background: #ffffff;
            box-shadow: 0 8px 20px rgba(125, 95, 255, 0.15);
        }

        td {
            padding: 18px 15px;
            color: #4b4b4b;
            font-weight: 700;
        }

        /* Sisi pojok melengkung tiap baris tabel */
        td:first-child { border-radius: 15px 0 0 15px; padding-left: 20px; border-left: 6px solid #ff7eb3; }
        td:last-child { border-radius: 0 15px 15px 0; padding-right: 20px; }

        .genre-badge {
            background: #e0f2fe;
            color: #0369a1;
            padding: 6px 14px;
            border-radius: 50px;
            font-size: 0.8rem;
            font-weight: 700;
        }

        .action-btns {
            display: flex;
            gap: 8px;
        }

        .btn-edit {
            background: #ffeb3b;
            color: #4b4b4b;
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            transition: all 0.2s;
            border: 2px solid #fff;
        }

        .btn-edit:hover { background: #fbc531; transform: scale(1.05); }

        .btn-delete {
            background: #ff4757;
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.2s;
            border: 2px solid #fff;
        }

        .btn-delete:hover { background: #ff2a3a; transform: scale(1.05); }

        .cute-footer {
            margin-top: 30px;
            font-family: 'Fredoka One', cursive;
            font-size: 0.9rem;
            color: #7d5fff;
            background: rgba(255, 255, 255, 0.7);
            padding: 8px 25px;
            border-radius: 50px;
            border: 2px solid rgba(255, 255, 255, 0.5);
        }
    </style>
</head>
<body>

<div class="cute-container">
    <h1>🎵 My Cute Playlist 💕</h1>
    
    <a href="/lagu/create" class="btn-add">✨ Add New Track</a>

    <table>
        <thead>
            <tr>
                <th style="width: 8%">No</th>
                <th style="width: 35%">Judul Lagu</th>
                <th style="width: 25%">Penyanyi</th>
                <th style="width: 15%">Genre</th>
                <th style="width: 17%">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($lagu as $l)
            <tr>
                <td><strong>{{ $loop->iteration }}</strong></td>
                <td style="color: #2f3542;">{{ $l->judul_lagu }}</td>
                <td style="color: #57606f;">{{ $l->penyanyi }}</td>
                <td><span class="genre-badge">🌸 {{ $l->genre }}</span></td>
                <td>
                    <div class="action-btns">
                        <a href="/lagu/{{ $l->id }}/edit" class="btn-edit">Edit</a>
                        
                        <form action="/lagu/{{ $l->id }}" method="POST" style="margin:0;" onsubmit="return confirm('Hapus lagu yang imut ini? 🥺')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="cute-footer">Created by 💫 alifiaazzahra</div>

</body>
</html>
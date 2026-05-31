<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Viewer</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f0f4ff; }
        .navbar { background-color: #4f46e5; }
        .card { border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); border: none; }
        .card-title { color: #4f46e5; font-weight: bold; }
        .badge-date { background-color: #e0e7ff; color: #4f46e5; }
        .note-content { color: #555; font-size: 0.95rem; }
    </style>
</head>
<body>
    <nav class="navbar navbar-dark px-4 py-3">
        <span class="navbar-brand fw-bold fs-4">📝 Notes Viewer</span>
        <span class="text-white">Total: {{ count($notes) }} notes</span>
    </nav>

    <div class="container mt-4">
        @if(count($notes) == 0)
            <div class="alert alert-info text-center">
                No notes yet. Add some from the mobile app!
            </div>
        @endif

        <div class="row">
            @foreach($notes as $note)
            <div class="col-md-4 mb-4">
                <div class="card p-3">
                    <h5 class="card-title">{{ $note['title'] }}</h5>
                    <p class="note-content">{{ $note['content'] }}</p>
                    <span class="badge badge-date mt-2">
                        🕒 {{ \Carbon\Carbon::parse($note['created_at'])->format('M d, Y h:i A') }}
                    </span>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</body>
</html>
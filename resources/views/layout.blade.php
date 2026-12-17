{{-- layout.blade.php --}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Untung Kopi</title>
<style>
  body{font-family:system-ui,sans-serif;max-width:720px;margin:auto;padding:12px;background:#faf7f2;color:#2b211b}
  nav{display:flex;flex-wrap:wrap;gap:12px;align-items:center;margin-bottom:16px}
  .card{background:#fff;border:1px solid #e5ddd3;border-radius:10px;padding:12px;margin-bottom:12px;overflow-x:auto}
  input,select,button{font-size:16px;padding:9px;margin:4px 0;border:1px solid #bbb;border-radius:8px}
  button{background:#6f4e37;color:#fff;border:0}
  table{width:100%;border-collapse:collapse} td,th{text-align:left;padding:6px;border-bottom:1px solid #eee}
  .loss{color:#b00020;font-weight:700} .gain{color:#1b7a3a;font-weight:700}
  .ok{background:#e4f6e8;padding:10px;border-radius:8px} .err{background:#fde7e9;padding:10px;border-radius:8px}
</style>
</head>
<body>
@auth
<nav>
  <a href="/menus">Menu</a><a href="/ingredients">Bahan</a><a href="/purchases">Pembelian</a>
  <a href="/productions">Olahan</a><a href="/sales">Penjualan</a>
  <form method="post" action="/logout">@csrf<button>Keluar</button></form>
</nav>
@endauth
@if (session('ok')) <p class="ok">{{ session('ok') }}</p> @endif
@if ($errors->any()) <div class="err">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div> @endif
@yield('content')
<script>
  document.addEventListener('submit', e => { if (!e.defaultPrevented) e.target.querySelectorAll('button').forEach(b => b.disabled = true); });
  window.addEventListener('pageshow', () => document.querySelectorAll('button').forEach(b => b.disabled = false));
</script>
</body>
</html>
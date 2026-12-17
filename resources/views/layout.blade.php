{{-- layout.blade.php --}}
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Untung Kopi</title>
<style>
   

    :root {
        --kopi: #6f4e37;
        --tua: #3b2a1f;
        --krem: #f6f1ea;
        --garis: #e8ded2;
    }


    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        font-family: system-ui,-apple-system,"Segoe UI",sans-serif;
        background: var(--krem);
        color: var(--tua);
        line-height: 1.5;
    }

    /* ===== Header dan navigasi ===== */

    header {
        background: linear-gradient(135deg,#3b2a1f,#6f4e37);
        color: #fff;
        position: sticky;
        top: 0;
        z-index: 5;
        box-shadow: 0 2px 10px #0003;
    }

    .bar {
        max-width: 760px;
        margin: auto;
        padding: 12px 14px 8px;
    }

    .brand {
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 20px;
        font-weight: 700;
    }

    nav {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-top: 8px;
    }

    nav a {
        color: #fff;
        text-decoration: none;
        padding: 6px 12px;
        border-radius: 99px;
        white-space: nowrap;
        background: #ffffff1f;
    }

    nav a.aktif {
        background: #fff;
        color: var(--tua);
        font-weight: 600;
    }

    

    main {
        max-width: 760px;
        margin: auto;
        padding: 14px;
    }

    h1 {
        font-size: 22px;
        margin: 6px 0 14px;
    }

    h3 {
        margin: 0 0 4px;
        font-size: 17px;
    }

    a {
        color: var(--kopi);
        font-weight: 600;
    }

   

    .card {
        background: #fff;
        border: 1px solid var(--garis);
        border-radius: 16px;
        padding: 16px;
        margin-bottom: 14px;
        box-shadow: 0 4px 14px #3b2a1f12;
        overflow-x: auto;
    }

    

    form.card {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        align-items: center;
    }

    form.card h3,
    form.card p,
    form.card>div {
        flex-basis: 100%;
        margin: 0;
    }

    form.card>input,
    form.card>select {
        flex: 1 1 180px;
    }

    input,
    select {
        font: inherit;
        font-size: 16px;
        padding: 10px 12px;
        border: 1px solid #d5c8b8;
        border-radius: 10px;
        background: #fffdfb;
        max-width: 100%;
    }

    input:focus,
    select:focus {
        outline: 3px solid #6f4e3733;
        border-color: var(--kopi);
    }

    

    button {
        font: inherit;
        font-weight: 600;
        padding: 10px 20px;
        border: 0;
        border-radius: 10px;
        background: var(--kopi);
        color: #fff;
        cursor: pointer;
    }

    button:hover {
        background: var(--tua);
    }

    button:disabled {
        opacity: .5;
        cursor: wait;
    }

    header button {
        background: #ffffff26;
        padding: 6px 14px;
        font-size: 14px;
    }

    td button {
        background: #fff;
        color: #b00020;
        border: 1px solid #f0c4ca;
        padding: 5px 10px;
        font-size: 13px;
    }

    td button:hover {
        background: #fde7e9;
    }

    /* ===== Tabel ===== */

    table {
        width: 100%;
        border-collapse: collapse;
        font-size: 15px;
    }

    th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        color: #8a7565;
    }

    td,
    th {
        text-align: left;
        padding: 10px 6px;
        border-bottom: 1px solid var(--garis);
    }

    tr:last-child td {
        border-bottom: 0;
    }

    /* ===== Status untung rugi dan pesan ===== */

    .loss,
    .gain {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 14px;
    }

    .loss {
        background: #fde7e9;
        color: #b00020;
    }

    .gain {
        background: #e4f6e8;
        color: #1b6e34;
    }

    .ok,
    .err {
        padding: 12px 14px;
        border-radius: 12px;
        margin: 0 0 14px;
    }

    .ok {
        background: #e4f6e8;
        border: 1px solid #bfe5c8;
    }

    .err {
        background: #fde7e9;
        border: 1px solid #f3c2c8;
    }
</style>
</head>
<body>
<header><div class="bar">
  <div class="brand"><span>Untung Kopi</span>
    @auth <form method="post" action="/logout">@csrf<button>Keluar</button></form> @endauth
  </div>
  @auth
  <nav>
    @foreach (['menus' => 'Menu', 'ingredients' => 'Bahan', 'purchases' => 'Pembelian', 'productions' => 'Olahan', 'sales' => 'Penjualan'] as $url => $label)
      <a href="/{{ $url }}" @class(['aktif' => request()->is($url.'*')])>{{ $label }}</a>
    @endforeach
  </nav>
  @endauth
</div></header>
<main>
@if (session('ok')) <p class="ok">{{ session('ok') }}</p> @endif
@if ($errors->any()) <div class="err">@foreach ($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div> @endif
@yield('content')
</main>
<script>
  document.addEventListener('submit', e => { if (!e.defaultPrevented) e.target.querySelectorAll('button').forEach(b => b.disabled = true); });
  window.addEventListener('pageshow', () => document.querySelectorAll('button').forEach(b => b.disabled = false));
</script>
</body>
</html>
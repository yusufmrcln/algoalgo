<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Selamat Datang — Algo Coffee</title>
    <style>
        body { font-family: Inter, system-ui, -apple-system, 'Segoe UI', Roboto, 'Helvetica Neue', Arial; margin:0; background:#fffaf7; color:#1b1b18; }
        .container{min-height:100vh;display:flex;align-items:center;justify-content:center;padding:24px}
        .card{width:100%;max-width:920px;background:#fff;border-radius:14px;box-shadow:0 10px 30px rgba(0,0,0,0.08);padding:28px;display:grid;grid-template-columns:1fr 380px;gap:24px}
        .hero h1{font-size:28px;margin:0 0 8px}
        .hero p{color:#666;margin:0 0 18px}
        .actions{display:flex;gap:12px}
        .btn{display:inline-flex;align-items:center;justify-content:center;gap:10px;padding:12px 18px;border-radius:10px;text-decoration:none;font-weight:700;cursor:pointer}
        .btn-primary{background:#ff6b35;color:#fff;border:none}
        .btn-ghost{background:#fff;border:1px solid #f0e7e3;color:#1b1b18}
        .qr-box{background:linear-gradient(180deg,#fff,#fff);border-radius:10px;padding:18px;text-align:center;border:1px solid #f2e9e6}
        .qr-placeholder{width:200px;height:200px;border-radius:8px;background:linear-gradient(135deg,#f3f0ee,#e9e6e3);display:inline-block}
        .enter-number{margin-top:14px}
        .enter-number input{width:100%;padding:12px;border-radius:8px;border:1px solid #eee;font-size:16px}
        .enter-number button{margin-top:10px;width:100%;padding:12px;border-radius:8px;border:none;background:#ff6b35;color:white;font-weight:700}
        .note{font-size:13px;color:#888;margin-top:10px}
        @media (max-width:880px){ .card{grid-template-columns:1fr; padding:20px} .qr-box{order:-1} }
    </style>
</head>
<body>
<div class="container">
    <main class="card" role="main">
        <section class="hero">
            <h1>Selamat datang di Algo Coffee</h1>
            <p>Silakan scan QR di meja atau masukkan nomor meja untuk mulai memesan. Jika Anda belum berada di meja, ketuk "Lihat Menu" untuk melihat pilihan kami.</p>

            <div class="actions">
                <a class="btn btn-primary" href="/meja">Lihat Menu</a>
                <a class="btn btn-ghost" href="/meja">Pesan Tanpa Nomor Meja</a>
            </div>

            <div class="enter-number" style="max-width:360px;">
                <form id="table-form" onsubmit="return goToTable(event)">
                    <label for="table-no" style="display:block;margin-bottom:8px;font-weight:600">Masukkan nomor meja</label>
                    <input id="table-no" name="no" type="number" min="1" placeholder="Contoh: 12">
                    <button type="submit">Buka Menu Meja</button>
                    <div class="note">Nomor meja biasanya ada di atas meja atau pada struk QR.</div>
                </form>
            </div>
        </section>

        <aside class="qr-box">
            <div style="font-weight:800;font-size:18px;margin-bottom:10px">Scan QR untuk memesan</div>
            <div class="qr-placeholder" aria-hidden="true"></div>
            <p style="margin-top:12px;color:#666">Jika Anda memiliki QR dari meja, arahkan kamera ponsel ke QR tersebut.</p>
            <p style="margin-top:8px;font-size:13px;color:#999">Atau masukkan nomor meja di samping untuk membuka menu.</p>
        </aside>
    </main>
</div>

<script>
    function goToTable(e){
        e.preventDefault();
        const no = document.getElementById('table-no').value.trim();
        if(!no) {
            window.location.href = '/meja';
            return false;
        }
        // numeric only
        const n = parseInt(no, 10);
        if (!n || n <= 0) {
            alert('Masukkan nomor meja yang valid');
            return false;
        }
        window.location.href = '/meja/' + n;
        return false;
    }
</script>
</body>
</html>
<?php /**PATH C:\laragon\www\web_algo\resources\views/customer/landing.blade.php ENDPATH**/ ?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pagos en línea</title>
    <link rel="stylesheet" href="/css/app.css">
</head>
<body class="p-6">
    <div class="container mx-auto">
        <h1 class="text-2xl font-bold mb-4">Pagos en línea</h1>

        <div id="msg" class="mb-4 text-sm text-green-700"></div>

        <form id="payment-form" class="mb-4">
            <label>Monto</label>
            <input type="number" step="0.01" id="amount" name="amount" value="10.00" required class="border p-2" />
            <br/>
            <label>Descripción</label>
            <input type="text" id="descripcion" name="descripcion" class="border p-2" />
            <br/>
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 mt-2">Iniciar pago</button>
        </form>

        <div id="result"></div>

        <script>
            const apiBase = '/api/payments';

            document.getElementById('payment-form').addEventListener('submit', async (e) => {
                e.preventDefault();
                const amount = document.getElementById('amount').value;
                const descripcion = document.getElementById('descripcion').value;

                const resp = await fetch(apiBase + '/init', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                    },
                    body: JSON.stringify({ amount, descripcion })
                });

                const data = await resp.json();
                if (resp.ok) {
                    document.getElementById('result').innerText = 'Pago creado. Referencia: ' + data.payment.reference;
                } else {
                    document.getElementById('result').innerText = 'Error: ' + (data.message || JSON.stringify(data));
                }
            });
        </script>
</div>
</body>
</html>

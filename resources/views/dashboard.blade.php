<!doctype html>
<html lang="pt-br">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Versotech - Sincronização</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 24px; }
    .row { display:flex; gap:12px; align-items:center; flex-wrap:wrap; }
    button { padding:10px 14px; cursor:pointer; }
    table { width:100%; border-collapse: collapse; margin-top: 16px; }
    th, td { border:1px solid #ddd; padding:8px; text-align:left; }
    th { background:#f5f5f5; }
    .err { color:#b00020; margin-left: 12px; }
    .ok { color:#1b5e20; margin-left: 12px; }
  </style>
</head>
<body>
  <h1>Sincronização</h1>

  <div class="row">
    <button onclick="sincronizarProdutos()">Sincronizar Produtos</button>
    <button onclick="sincronizarPrecos()">Sincronizar Preços</button>
    <span id="msg"></span>
  </div>

  <h2>Produtos + Preços</h2>

  <table>
    <thead>
      <tr>
        <th>Cód</th>
        <th>Nome</th>
        <th>Categoria</th>
        <th>Preço</th>
        <th>Moeda</th>
        <th>Status Preço</th>
      </tr>
    </thead>
    <tbody id="tb"></tbody>
  </table>

  <script>
    const msgEl = document.getElementById('msg');
    const tb = document.getElementById('tb');

    function setMsg(text, ok=true) {
      msgEl.className = ok ? 'ok' : 'err';
      msgEl.textContent = text;
    }

    async function safeJson(res) {
      const ct = res.headers.get('content-type') || '';
      const text = await res.text();
      if (!ct.includes('application/json')) {
        throw new Error('Resposta não é JSON. Veio: ' + ct + ' | Início: ' + text.slice(0, 80));
      }
      return JSON.parse(text);
    }

    async function sincronizarProdutos() {
      setMsg('Sincronizando produtos...');
      const res = await fetch('/api/sincronizar/produtos', { method:'POST' });
      try {
        const data = await safeJson(res);
        setMsg(data.status || 'OK produtos');
      } catch (e) {
        setMsg(e.message, false);
        return;
      }
      await carregarLista();
    }

    async function sincronizarPrecos() {
      setMsg('Sincronizando preços...');
      const res = await fetch('/api/sincronizar/precos', { method:'POST' });
      try {
        const data = await safeJson(res);
        setMsg(data.status || 'OK preços');
      } catch (e) {
        setMsg(e.message, false);
        return;
      }
      await carregarLista();
    }

    async function carregarLista() {
      const res = await fetch('/api/produtos/lista');
      let data;
      try {
        data = await safeJson(res);
      } catch (e) {
        setMsg(e.message, false);
        return;
      }

      tb.innerHTML = '';
      for (const item of data) {
        const tr = document.createElement('tr');
        tr.innerHTML = `
          <td>${item.cod ?? ''}</td>
          <td>${item.nome ?? ''}</td>
          <td>${item.categoria ?? ''}</td>
          <td>${item.preco ?? ''}</td>
          <td>${item.moeda ?? ''}</td>
          <td>${item.status ?? ''}</td>
        `;
        tb.appendChild(tr);
      }
    }

    carregarLista();
  </script>
</body>
</html>

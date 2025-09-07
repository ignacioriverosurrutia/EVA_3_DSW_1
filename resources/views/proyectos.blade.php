<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Proyectos</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
        ul { list-style: none; padding: 0; }
        li { margin: 0.5rem 0; padding: 0.5rem; border: 1px solid #ddd; border-radius: 6px; }
        .row { display: grid; gap: 0.5rem; grid-template-columns: repeat(5, minmax(120px, 1fr)); }
        input, select, button { padding: 0.5rem; font-size: 1rem; }
        .error { color: #b00020; }
        .ok { color: #0a7a0a; }
        header { display:flex; justify-content: space-between; align-items:center; margin-bottom: 1rem; }
    </style>
    <script>
        let token = null;
        function ensureAuth() {
            token = localStorage.getItem('token');
            if (!token) { location.href = '/login'; }
        }
        async function fetchProyectos() {
            const out = document.getElementById('out');
            const list = document.getElementById('list');
            out.textContent = '';
            list.innerHTML = '';
            try {
                const res = await fetch('/api/proyectos', {
                    headers: { 'Authorization': 'Bearer ' + token }
                });
                const data = await res.json();
                const items = data && (Array.isArray(data) ? data : data.data);
                if (!res.ok) {
                    out.textContent = (data && (data.message || data.error)) || 'Error cargando proyectos';
                    out.className = 'error';
                    return;
                }
                (items || []).forEach(p => {
                    const li = document.createElement('li');
                    li.innerHTML = `<strong>${p.nombre}</strong> — ${p.estado}<br/>`+
                                   `Resp: ${p.responsable} | Monto: ${p.monto}`;
                    list.appendChild(li);
                });
                if ((items || []).length === 0) list.innerHTML = '<li>Sin proyectos</li>';
            } catch (e) {
                out.textContent = 'Network error';
                out.className = 'error';
            }
        }
        async function crearProyecto(e) {
            e.preventDefault();
            const payload = {
                nombre: document.getElementById('nombre').value.trim(),
                fecha_inicio: document.getElementById('fecha_inicio').value,
                estado: document.getElementById('estado').value.trim(),
                responsable: document.getElementById('responsable').value.trim(),
                monto: parseFloat(document.getElementById('monto').value)
            };
            const out = document.getElementById('out');
            out.textContent = '';
            try {
                const res = await fetch('/api/proyectos', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': 'Bearer ' + token
                    },
                    body: JSON.stringify(payload)
                });
                const data = await res.json();
                if (!res.ok) {
                    out.textContent = JSON.stringify(data);
                    out.className = 'error';
                    return;
                }
                out.textContent = 'Proyecto creado';
                out.className = 'ok';
                e.target.reset();
                fetchProyectos();
            } catch (e) {
                out.textContent = 'Network error';
                out.className = 'error';
            }
        }
        function logout() {
            localStorage.removeItem('token');
            location.href = '/login';
        }
        window.addEventListener('DOMContentLoaded', () => {
            ensureAuth();
            fetchProyectos();
        });
    </script>
</head>
<body>
    <header>
        <h1>Proyectos</h1>
        <button onclick="logout()">Logout</button>
    </header>

    <section>
        <h2>Crear nuevo</h2>
        <form class="row" onsubmit="crearProyecto(event)">
            <input id="nombre" placeholder="Nombre" required />
            <input id="fecha_inicio" type="date" required />
            <input id="estado" placeholder="Estado" required />
            <input id="responsable" placeholder="Responsable" required />
            <input id="monto" type="number" step="0.01" placeholder="Monto" required />
            <button type="submit">Crear</button>
        </form>
    </section>

    <h2>Listado</h2>
    <ul id="list"></ul>

    <p id="out"></p>
</body>
</html>


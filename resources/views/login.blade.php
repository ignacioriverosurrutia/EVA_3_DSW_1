<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login</title>
    <style>
        body { font-family: system-ui, Arial, sans-serif; margin: 2rem; }
        form { max-width: 360px; display: grid; gap: 0.5rem; }
        label { font-weight: 600; }
        input { padding: 0.5rem; font-size: 1rem; }
        button { padding: 0.6rem 1rem; font-size: 1rem; cursor: pointer; }
        .error { color: #b00020; }
        .ok { color: #0a7a0a; }
    </style>
    <script>
        async function doLogin(e) {
            e.preventDefault();
            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;
            const out = document.getElementById('out');
            out.textContent = '';
            try {
                const res = await fetch('/api/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });
                const data = await res.json();
                if (!res.ok) {
                    out.textContent = (data && (data.error || data.message)) || 'Login failed';
                    out.className = 'error';
                    return;
                }
                localStorage.setItem('token', data.token);
                out.textContent = 'Login ok, redirecting…';
                out.className = 'ok';
                setTimeout(() => location.href = '/proyectos', 500);
            } catch (err) {
                out.textContent = 'Network error';
                out.className = 'error';
            }
        }
        window.addEventListener('DOMContentLoaded', () => {
            const existing = localStorage.getItem('token');
            if (existing) {
                // already logged in, go straight to proyectos
                location.href = '/proyectos';
            }
        });
    </script>
    </head>
<body>
    <h1>Login</h1>
    <form onsubmit="doLogin(event)">
        <label for="email">Email</label>
        <input id="email" type="email" required />
        <label for="password">Password</label>
        <input id="password" type="password" required />
        <button type="submit">Login</button>
    </form>
    <p id="out"></p>
    <p>
        No account? You can also register via API in Postman:<br/>
        POST /api/register with {"name":"Test","email":"you@example.com","password":"secret123"}
    </p>
</body>
</html>


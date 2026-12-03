const API_URL = 'index.php?controller=producto&action=api';

// PASO 4: Consumir GET desde JS para listar productos
async function cargarProductos() {
    try {
        const respuesta = await fetch(API_URL);

        if (!respuesta.ok) {
            throw new Error(`HTTP ${respuesta.status}`);
        }

        const productos = await respuesta.json();
        const tbody = document.querySelector('#tabla-productos tbody');
        
        if (!tbody) return;
        tbody.innerHTML = '';

        for (const p of productos) {
            const tr = document.createElement('tr');

            const tdNombre = document.createElement('td');
            tdNombre.textContent = p.nombre;

            const tdTipo = document.createElement('td');
            tdTipo.textContent = p.tipo;

            const tdPrecio = document.createElement('td');
            tdPrecio.textContent = `${p.precio} €`;

            tr.appendChild(tdNombre);
            tr.appendChild(tdTipo);
            tr.appendChild(tdPrecio);

            tbody.appendChild(tr);
        }
    } catch (error) {
        console.error('Error al cargar productos:', error);
    }
}

// PASO 5: Enviar datos con POST desde JS
async function enviarProducto(producto) {
    try {
        const respuesta = await fetch(API_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(producto)
        });

        const datos = await respuesta.json();

        if (!respuesta.ok) {
            throw new Error(datos.error ?? `HTTP ${respuesta.status}`);
        }

        console.log('Respuesta del servidor:', datos);
        return datos;
    } catch (error) {
        console.error('Error al enviar producto:', error.message);
    }
}

// Ejecutamos al cargar la página
document.addEventListener('DOMContentLoaded', () => {
    cargarProductos();
});


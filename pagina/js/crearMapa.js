let contadorZonas = 0;

const contenedor = document.getElementById("contenedor-zonas");
const btnAgregar = document.getElementById("btn-agregar-zona");
const form = document.getElementById("form-crearMapa");
const errorZonas = document.getElementById("error-zonas");

btnAgregar.addEventListener("click", agregarZona);

function agregarZona() {
    const idZona = contadorZonas++;

    const zona = document.createElement("div");
    zona.classList.add("zona-form");

    zona.innerHTML = `
        <div class="zona-header">
            <h3>Zona</h3>
            <button type="button" class="btn-eliminar">✖</button>
        </div>

        <input type="text" name="zonas[${idZona}][nombre]" placeholder="Nombre de la zona" required>

        <input type="text" class="input-objetivo" name="zonas[${idZona}][objetivo]" placeholder="Objetivo (minecraft:...)" required>

        <textarea name="zonas[${idZona}][descripcion]" placeholder="Descripción" required></textarea>

        <input type="number"
               name="zonas[${idZona}][no_zona]"
               class="input-no-zona"
               readonly>
    `;

    zona.querySelector(".btn-eliminar").addEventListener("click", () => {
        zona.remove();
        renumerarZonas();
    });

    contenedor.appendChild(zona);
    const inputObjetivo = zona.querySelector(".input-objetivo");
    activarAutocompleteObjetivo(inputObjetivo);
    renumerarZonas();
}

function renumerarZonas() {
    const zonas = document.querySelectorAll(".zona-form");

    zonas.forEach((zona, index) => {
        zona.querySelector(".input-no-zona").value = index + 1;
        zona.querySelector("h3").textContent = `Zona ${index + 1}`;
    });
}

form.addEventListener("submit", function (e) {
    e.preventDefault();

    const zonasDOM = document.querySelectorAll(".zona-form");

    if (zonasDOM.length === 0) {
        errorZonas.style.display = "block";
        return;
    }

    errorZonas.style.display = "none";

    const zonas = [];

    zonasDOM.forEach(zona => {
        zonas.push({
            nombre: zona.querySelector('input[name*="[nombre]"]').value,
            objetivo: zona.querySelector('input[name*="[objetivo]"]').value,
            descripcion: zona.querySelector('textarea').value,
            no_zona: zona.querySelector('.input-no-zona').value
        });
    });

    const datos = new FormData();
    datos.append("nombre", document.getElementById("nombre").value);
    datos.append("descripcion", document.getElementById("descripcion").value);
    datos.append("zonas", JSON.stringify(zonas));

    fetch("php/crearMapa.php", {
        method: "POST",
        body: datos
    })
    .then(res => res.text())
    .then(respuesta => {
        if (respuesta === "ok") {
            alert("Mapa creado correctamente");
            window.location.href = "misMapas.php";
        } else if (respuesta === "mapa_existe") {
            document.getElementById("mapa-repetido").style.display = "block";
        } else {
            alert("Error al crear el mapa");
        }
    });
});

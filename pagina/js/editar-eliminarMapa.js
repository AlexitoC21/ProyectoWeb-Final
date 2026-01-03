function confirmarCancelar() {
    if (confirm("Se perderan los cambios.")) {
        window.location.href = "misMapas.php";
    }
}

function confirmarGuardar() {
    if (!confirm("¿Desea guardar cambios?")) return;

    const datos = new FormData();

    datos.append("id_mapa", ID_MAPA);
    datos.append("nombre", document.getElementById("nombre-mapa").value);
    datos.append("descripcion", document.getElementById("descripcion-mapa").value);

    // Imagen del mapa
    const imgMapa = document.getElementById("img-mapa");
    if (imgMapa && imgMapa.files.length > 0) {
        datos.append("img", imgMapa.files[0]);
    }

    const zonasDOM = document.querySelectorAll(".zona-item");
    const zonas = [];

    zonasDOM.forEach((zona, index) => {
        const idZona = zona.dataset.id ? parseInt(zona.dataset.id) : null;

        zonas.push({
            id: idZona,
            nombre: zona.querySelector('input[placeholder="Nombre de la zona"]').value,
            objetivo: zona.querySelector(".input-objetivo").value,
            descripcion: zona.querySelector("textarea").value,
            no_zona: index + 1
        });

        const inputImg = zona.querySelector(".input-img-zona");
        if (inputImg && inputImg.files.length > 0) {
            const clave = idZona ? `img_zona_${idZona}` : `img_zona_nueva_${index}`;
            datos.append(clave, inputImg.files[0]);
        }
    });

    datos.append("zonas", JSON.stringify(zonas));

    fetch("php/updatearMapa.php", {
        method: "POST",
        body: datos
    })
    .then(r => r.text())
    .then(res => {
        if (res === "ok") {
            alert("Cambios guardados correctamente");
            window.location.href = "misMapas.php";
        } else {
            alert("Error al guardar: " + res);
        }
    });
}


//Eliminar mapa
function confirmarEliminarMapa() {
    if (!confirm("¿Desea borrar el mapa?\nEsta acción no se puede cambiar")) {
        return;
    }

    const datos = new FormData();
    datos.append("id_mapa", ID_MAPA);

    fetch("php/eliminarMapa.php", {
        method: "POST",
        body: datos
    })
    .then(r => r.text())
    .then(respuesta => {
        if (respuesta === "ok") {
            alert("Mapa eliminado correctamente");
            window.location.href = "misMapas.php";
        } else {
            alert("Error al eliminar: " + respuesta);
        }
    });
}

function confirmarEliminarZona(btn) {
    if (confirm("¿Eliminar esta zona?")) {
        btn.closest(".zona-item").remove();
    }
}

//Agregar zonas
const btnAgregarZona = document.getElementById("btn-agregar-zona");
const listaZonas = document.getElementById("lista-zonas");
btnAgregarZona.addEventListener("click", () => {

    const zona = document.createElement("div");
    zona.classList.add("zona-item");
    zona.setAttribute("draggable", "true");


    zona.innerHTML = `
        <div class="zona-header">
            <span class="drag">☰</span>
            <strong>Zona nueva</strong>
            <button class="btn-eliminar-zona">✖</button>
        </div>

        <input type="text" placeholder="Nombre de la zona">
        <input type="text" class="input-objetivo" placeholder="Objetivo (minecraft:...)">
        <textarea placeholder="Descripción"></textarea>

        <button type="button" class="btn-imagen-zona" disabled>Subir imagen de la zona</button>
    `;

    zona.querySelector(".btn-eliminar-zona").addEventListener("click", () => {
        if (confirm("¿Eliminar esta zona?")) {
            zona.remove();
        }
    });

    listaZonas.appendChild(zona);

    const inputObjetivo = zona.querySelector(".input-objetivo");
    activarAutocompleteObjetivo(inputObjetivo);

    activarDragZonas();
});

//Coso para arrastrar zonas y ordenarlas
//Esta cosa es pq se veía bonito, me apoye mucho de la IA para hacerlo :c
let zonaArrastrada = null;

function activarDragZonas() {
    const zonas = document.querySelectorAll(".zona-item");

    zonas.forEach(zona => {
        zona.addEventListener("dragstart", () => {
            zonaArrastrada = zona;
            zona.classList.add("arrastrando");
        });
        zona.addEventListener("dragend", () => {
            zonaArrastrada = null;
            zona.classList.remove("arrastrando");
        });
        zona.addEventListener("dragover", e => {
            e.preventDefault();
        });
        zona.addEventListener("drop", () => {
            if (!zonaArrastrada || zonaArrastrada === zona) return;

            const lista = zona.parentNode;
            const zonasArray = Array.from(lista.children);

            const indexArrastrada = zonasArray.indexOf(zonaArrastrada);
            const indexObjetivo = zonasArray.indexOf(zona);

            if (indexArrastrada < indexObjetivo) {
                lista.insertBefore(zonaArrastrada, zona.nextSibling);
            } else {
                lista.insertBefore(zonaArrastrada, zona);
            }
        });

    });
}
document.addEventListener("DOMContentLoaded", () => {
    activarDragZonas();

    const inputsObjetivo = document.querySelectorAll(".input-objetivo");
    inputsObjetivo.forEach(input => {
        activarAutocompleteObjetivo(input);
    });
});
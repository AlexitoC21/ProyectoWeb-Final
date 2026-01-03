let minecraftItems = [];

fetch("https://minecraft-api.vercel.app/api/items")
    .then(res => res.json())
    .then(data => {
        minecraftItems = data;
    })
    .catch(err => {
        console.error("Error cargando API de Minecraft", err);
    });

function activarAutocompleteObjetivo(input) {
    const lista = document.createElement("div");
    lista.classList.add("autocomplete-list");
    lista.style.position = "absolute";
    lista.style.background = "#1e1e1e";
    lista.style.border = "1px solid #555";
    lista.style.width = "100%";
    lista.style.maxHeight = "200px";
    lista.style.overflowY = "auto";
    lista.style.zIndex = "999";

    input.parentNode.style.position = "relative";
    input.parentNode.appendChild(lista);

    input.addEventListener("input", () => {
        const texto = input.value.toLowerCase();
        lista.innerHTML = "";

        if (texto.length < 2 || minecraftItems.length === 0) return;

        const resultados = minecraftItems
            .filter(item =>
                item.namespacedId.toLowerCase().includes(texto) ||
                item.name.toLowerCase().includes(texto)
            )
            .slice(0, 8);

        resultados.forEach(item => {
            const opcion = document.createElement("div");
            opcion.classList.add("autocomplete-item");
            opcion.style.display = "flex";
            opcion.style.alignItems = "center";
            opcion.style.gap = "8px";
            opcion.style.padding = "6px";
            opcion.style.cursor = "pointer";

            opcion.innerHTML = `
                <img src="${item.image}" width="32" height="32">
                <div>
                    <strong>${item.name}</strong><br>
                    <small>${item.namespacedId}</small>
                </div>
            `;

            opcion.addEventListener("click", () => {
                input.value = item.namespacedId;
                lista.innerHTML = "";
            });

            lista.appendChild(opcion);
        });
    });

    document.addEventListener("click", e => {
        if (!input.contains(e.target)) {
            lista.innerHTML = "";
        }
    });
}

import { ref, watch } from "vue";

export function useBuscarDni(form) {
    const mensaje = ref("");
    let autocompletado = null;

    watch(
        () => [form.tipo_documento, form.numero_documento],
        async ([tipo, numero]) => {
            mensaje.value = "";

            // Si cambia el DNI, se quita el nombre que se había puesto solo
            if (autocompletado && form.nombre === autocompletado) form.nombre = "";
            autocompletado = null;

            if (tipo !== "DNI" || !/^\d{8}$/.test(numero)) return;

            const vigente = () => form.tipo_documento === tipo && form.numero_documento === numero;
            mensaje.value = "Buscando…";

            try {
                const respuesta = await fetch(route("reniec.buscar", numero), {
                    headers: { Accept: "application/json", "X-Requested-With": "XMLHttpRequest" },
                });
                if (!vigente()) return;

                if (respuesta.status === 404) {
                    mensaje.value = "DNI no encontrado: escribe el nombre.";
                    return;
                }
                if (!respuesta.ok) throw new Error(`Error ${respuesta.status}`);

                const data = await respuesta.json();
                if (!vigente()) return;

                mensaje.value = "";
                // No pisa un nombre escrito a mano o ya guardado
                if (!form.nombre) form.nombre = autocompletado = data.nombre;
            } catch (e) {
                console.error("Búsqueda de DNI:", e);
                if (vigente()) mensaje.value = "No se pudo consultar: escribe el nombre.";
            }
        },
    );

    return { mensaje };
}
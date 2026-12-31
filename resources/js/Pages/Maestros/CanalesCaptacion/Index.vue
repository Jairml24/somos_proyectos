<script setup>
    import { ref } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import { Plus } from "lucide-vue-next";
    import AppLayout from "@/Layouts/AppLayout.vue";
    import VButton from "@/Components/VButton.vue";
    import VInput from "@/Components/VInput.vue";
    import VForm from "@/Components/VForm.vue";
    import VModal from "@/Components/VModal.vue";
    import VTable from "@/Components/VTable.vue";
    import VConfirm from "@/Components/VConfirm.vue";
    import { usePermisos } from "@/composables/usePermisos";

    defineProps({
        canales: { type: Array, required: true },
    });

    const { can } = usePermisos();

    // ---------- Tabla ----------
    const insignia = (activo) =>
        activo
            ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>'
            : '<span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>';

    const columnas = [
        { field: "nombre", headerName: "Nombre", flex: 2 },
        { field: "activo", headerName: "Estado", width: 130, cellRenderer: (p) => insignia(p.value) },
    ];

    const acciones = [
        {
            key: "editar",
            label: "Editar",
            icono: "editar",
            color: "primary",
            visible: () => can("canales.editar"),
        },
        {
            key: "estado",
            label: (fila) => (fila.activo ? "Desactivar" : "Activar"),
            icono: "estado",
            color: (fila) => (fila.activo ? "warning" : "success"),
            visible: () => can("canales.estado"),
        },
        {
            key: "eliminar",
            label: "Eliminar",
            icono: "eliminar",
            color: "danger",
            visible: () => can("canales.eliminar"),
        },
    ];

    function alAccion(key, fila) {
        if (key === "editar") abrirEditar(fila);
        if (key === "estado") pedirConfirmacion(fila);
        if (key === "eliminar") pedirEliminar(fila);
    }

    // ---------- Formulario (crear / editar) ----------
    const form = useForm({ nombre: "" });

    const mostrarForm = ref(false);
    const editando = ref(null); // id que se edita; null = registro nuevo
    const formKey = ref(0);     // al cambiar se limpia la validación del formulario

    function prepararForm(datos) {
        form.defaults(datos);
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function abrirNuevo() {
        editando.value = null;
        prepararForm({ nombre: "" });
    }

    function abrirEditar(fila) {
        editando.value = fila.id;
        prepararForm({ nombre: fila.nombre });
    }

    function guardar() {
        const opciones = {
            preserveScroll: true,
            onSuccess: () => (mostrarForm.value = false),
        };

        if (editando.value) {
            form.put(route("canales.update", editando.value), opciones);
        } else {
            form.post(route("canales.store"), opciones);
        }
    }

    // ---------- Confirmar activar / desactivar ----------
    const mostrarConfirmar = ref(false);
    const objetivo = ref(null);
    const cambioEstado = useForm({});

    function pedirConfirmacion(fila) {
        objetivo.value = fila;
        mostrarConfirmar.value = true;
    }

    function confirmarEstado() {
        cambioEstado.patch(route("canales.estado", objetivo.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarConfirmar.value = false),
        });
    }

    // ---------- Confirmar eliminar ----------
    const mostrarEliminar = ref(false);
    const aEliminar = ref(null);
    const eliminacion = useForm({});

    function pedirEliminar(fila) {
        aEliminar.value = fila;
        mostrarEliminar.value = true;
    }

    function confirmarEliminar() {
        eliminacion.delete(route("canales.destroy", aEliminar.value.id), {
            preserveScroll: true,
            // si el servidor lo rechaza por estar en uso, también se cierra y se ve el aviso
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Canales de captación">
        <VTable
            :datos="canales"
            :columnas="columnas"
            :acciones="acciones"
            busqueda
            archivo="canal_captacion.csv"
            @accion="alAccion"
        >
            <template #superior>
                <VButton
                    v-if="can('canales.crear')"
                    variant="success"
                    @click="abrirNuevo"
                    class="inline-flex items-center gap-2"
                >
                    <Plus :size="16" :stroke-width="2.5" />
                    Nuevo canal
                </VButton>
            </template>
        </VTable>

        <!-- Crear / editar -->
        <VModal v-model="mostrarForm" :title="editando ? 'Editar canal de captación' : 'Nuevo canal'">
            <VForm id="form-canal" :key="formKey" @submit="guardar" class="space-y-4">
                <VInput
                    label="Nombre"
                    name="nombre"
                    rules="required|max:100"
                    v-model="form.nombre"
                    :server-error="form.errors.nombre"
                />
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-canal" :disabled="form.processing">
                    {{ editando ? "Guardar cambios" : "Crear" }}
                </VButton>
            </template>
        </VModal>

        <!-- Confirmar activar / desactivar -->
        <VConfirm
            v-model="mostrarConfirmar"
            :title="objetivo?.activo ? 'Desactivar canal de captación' : 'Activar canal de captación'"
            :confirm-text="objetivo?.activo ? 'Desactivar' : 'Activar'"
            :variant="objetivo?.activo ? 'danger' : 'success'"
            :loading="cambioEstado.processing"
            @confirm="confirmarEstado"
        >
            Se {{ objetivo?.activo ? "desactivará" : "activará" }}
            <span class="font-semibold text-slate-900">{{ objetivo?.nombre }}</span>.
        </VConfirm>

        <!-- Confirmar eliminar -->
        <VConfirm
            v-model="mostrarEliminar"
            title="Eliminar canal de captación"
            confirm-text="Eliminar"
            :loading="eliminacion.processing"
            @confirm="confirmarEliminar"
        >
            Se eliminará
            <span class="font-semibold text-slate-900">{{ aEliminar?.nombre }}</span>.
            Esta acción no se puede deshacer.
        </VConfirm>
    </AppLayout>
</template>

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

    defineProps({ tipos: { type: Array, required: true } });

    const { can } = usePermisos();

    const insignia = (activo) =>
        activo
            ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>'
            : '<span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>';

    const columnas = [
        { field: "nombre", headerName: "Nombre", flex: 2 },
        { field: "descripcion", headerName: "Descripción", flex: 3, valueFormatter: (p) => p.value || "—" },
        { field: "activo", headerName: "Estado", width: 120, cellRenderer: (p) => insignia(p.value) },
    ];

    const acciones = [
        { key: "editar", label: "Editar", icono: "editar", color: "primary", visible: () => can("tipos_proyecto.editar") },
        {
            key: "estado",
            label: (fila) => (fila.activo ? "Desactivar" : "Activar"),
            icono: "estado",
            color: (fila) => (fila.activo ? "warning" : "success"),
            visible: () => can("tipos_proyecto.estado"),
        },
        { key: "eliminar", label: "Eliminar", icono: "eliminar", color: "danger", visible: () => can("tipos_proyecto.eliminar") },
    ];

    const form = useForm({ nombre: "", descripcion: "" });
    const mostrarForm = ref(false);
    const editando = ref(null); // id; null = nuevo
    const formKey = ref(0);

    function abrirForm(fila = null) {
        editando.value = fila?.id ?? null;
        form.defaults({ nombre: fila?.nombre ?? "", descripcion: fila?.descripcion ?? "" });
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function guardar() {
        const opciones = { preserveScroll: true, onSuccess: () => (mostrarForm.value = false) };

        if (editando.value) form.put(route("tipos_proyecto.update", editando.value), opciones);
        else form.post(route("tipos_proyecto.store"), opciones);
    }

    const seleccionado = ref(null);
    const mostrarEstado = ref(false);
    const mostrarEliminar = ref(false);
    const accion = useForm({});

    function alAccion(key, fila) {
        if (key === "editar") return abrirForm(fila);
        seleccionado.value = fila;
        if (key === "estado") mostrarEstado.value = true;
        if (key === "eliminar") mostrarEliminar.value = true;
    }

    function confirmarEstado() {
        accion.patch(route("tipos_proyecto.estado", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEstado.value = false),
        });
    }

    function confirmarEliminar() {
        accion.delete(route("tipos_proyecto.destroy", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Tipos de proyecto">
        <VTable :datos="tipos" :columnas="columnas" :acciones="acciones" busqueda archivo="tipos_proyecto.csv" @accion="alAccion">
            <template #superior>
                <VButton v-if="can('tipos_proyecto.crear')" variant="success" class="inline-flex items-center gap-2" @click="abrirForm()">
                    <Plus :size="16" :stroke-width="2.5" />
                    Nuevo tipo
                </VButton>
            </template>
        </VTable>

        <VModal v-model="mostrarForm" :title="editando ? 'Editar tipo de proyecto' : 'Nuevo tipo de proyecto'">
            <VForm id="form-tipo" :key="formKey" class="space-y-4" @submit="guardar">
                <VInput label="Nombre" name="nombre" rules="required|max:100" v-model="form.nombre" :server-error="form.errors.nombre" />
                <VInput label="Descripción (opcional)" name="descripcion" rules="max:255" v-model="form.descripcion" :server-error="form.errors.descripcion" />
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-tipo" :disabled="form.processing">
                    {{ editando ? "Guardar cambios" : "Crear" }}
                </VButton>
            </template>
        </VModal>

        <VConfirm
            v-model="mostrarEstado"
            :title="seleccionado?.activo ? 'Desactivar tipo' : 'Activar tipo'"
            :confirm-text="seleccionado?.activo ? 'Desactivar' : 'Activar'"
            :variant="seleccionado?.activo ? 'danger' : 'success'"
            :loading="accion.processing"
            @confirm="confirmarEstado"
        >
            Se {{ seleccionado?.activo ? "desactivará" : "activará" }}
            <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
        </VConfirm>

        <VConfirm v-model="mostrarEliminar" title="Eliminar tipo" confirm-text="Eliminar" :loading="accion.processing" @confirm="confirmarEliminar">
            Se eliminará <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
            Esta acción no se puede deshacer.
        </VConfirm>
    </AppLayout>
</template>
<script setup>
    import { computed, ref } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import { Plus } from "lucide-vue-next";
    import AppLayout from "@/Layouts/AppLayout.vue";
    import VButton from "@/Components/VButton.vue";
    import VInput from "@/Components/VInput.vue";
    import VSelect from "@/Components/VSelect.vue";
    import VForm from "@/Components/VForm.vue";
    import VModal from "@/Components/VModal.vue";
    import VTable from "@/Components/VTable.vue";
    import VConfirm from "@/Components/VConfirm.vue";
    import { usePermisos } from "@/composables/usePermisos";

    const props = defineProps({
        ubicaciones: { type: Array, required: true },
        regiones: { type: Array, required: true },
    });

    const { can } = usePermisos();
    const opcionesRegion = computed(() => props.regiones.map((r) => ({ value: r, label: r })));

    // ---------- Tabla ----------
    const insignia = (activo) =>
        activo
            ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>'
            : '<span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>';

    const columnas = [
        { field: "region", headerName: "Región", flex: 1 },
        { field: "provincia", headerName: "Provincia", flex: 1 },
        { field: "distrito", headerName: "Distrito", flex: 1 },
        { field: "activo", headerName: "Estado", width: 120, cellRenderer: (p) => insignia(p.value) },
    ];

    const acciones = [
        { key: "editar", label: "Editar", icono: "editar", color: "primary", visible: () => can("ubicaciones.editar") },
        {
            key: "estado",
            label: (f) => (f.activo ? "Desactivar" : "Activar"),
            icono: "estado",
            color: (f) => (f.activo ? "warning" : "success"),
            visible: () => can("ubicaciones.estado"),
        },
        { key: "eliminar", label: "Eliminar", icono: "eliminar", color: "danger", visible: () => can("ubicaciones.eliminar") },
    ];

    // ---------- Formulario ----------
    const form = useForm({ region: "", provincia: "", distrito: "" });
    const mostrarForm = ref(false);
    const editando = ref(null);
    const formKey = ref(0);

    function abrirForm(u = null) {
        editando.value = u?.id ?? null;
        form.defaults({ region: u?.region ?? "", provincia: u?.provincia ?? "", distrito: u?.distrito ?? "" });
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function guardar() {
        const opciones = { preserveScroll: true, onSuccess: () => (mostrarForm.value = false) };

        if (editando.value) form.put(route("ubicaciones.update", editando.value), opciones);
        else form.post(route("ubicaciones.store"), opciones);
    }

    // ---------- Confirmaciones ----------
    const accion = useForm({});
    const seleccionada = ref(null);
    const mostrarEstado = ref(false);
    const mostrarEliminar = ref(false);

    function alAccion(key, fila) {
        if (key === "editar") return abrirForm(fila);
        seleccionada.value = fila;
        if (key === "estado") mostrarEstado.value = true;
        if (key === "eliminar") mostrarEliminar.value = true;
    }

    function confirmarEstado() {
        accion.patch(route("ubicaciones.estado", seleccionada.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEstado.value = false),
        });
    }

    function eliminar() {
        accion.delete(route("ubicaciones.destroy", seleccionada.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Ubicaciones">
        <VTable :datos="ubicaciones" :columnas="columnas" :acciones="acciones" busqueda archivo="ubicaciones.csv" @accion="alAccion">
            <template #superior>
                <VButton v-if="can('ubicaciones.crear')" variant="success" class="inline-flex items-center gap-2" @click="abrirForm()">
                    <Plus :size="16" :stroke-width="2.5" />
                    Nueva ubicación
                </VButton>
            </template>
        </VTable>

        <VModal v-model="mostrarForm" :title="editando ? 'Editar ubicación' : 'Nueva ubicación'">
            <VForm id="form-ubicacion" :key="formKey" class="grid gap-4" @submit="guardar">
                <VSelect label="Región" name="region" rules="required" :options="opcionesRegion" v-model="form.region" :server-error="form.errors.region" />
                <VInput label="Provincia" name="provincia" rules="required|max:80" v-model="form.provincia" :server-error="form.errors.provincia" />
                <VInput label="Distrito" name="distrito" rules="required|max:80" v-model="form.distrito" :server-error="form.errors.distrito" />
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-ubicacion" :disabled="form.processing">Guardar</VButton>
            </template>
        </VModal>

        <VConfirm
            v-model="mostrarEstado"
            :title="seleccionada?.activo ? 'Desactivar ubicación' : 'Activar ubicación'"
            :confirm-text="seleccionada?.activo ? 'Desactivar' : 'Activar'"
            :variant="seleccionada?.activo ? 'danger' : 'success'"
            :loading="accion.processing"
            @confirm="confirmarEstado"
        >
            Se {{ seleccionada?.activo ? "desactivará" : "activará" }}
            <span class="font-semibold text-slate-900">{{ seleccionada?.distrito }}</span>.
        </VConfirm>

        <VConfirm v-model="mostrarEliminar" title="Eliminar ubicación" confirm-text="Eliminar" :loading="accion.processing" @confirm="eliminar">
            Se eliminará <span class="font-semibold">{{ seleccionada?.distrito }}</span>.
        </VConfirm>
    </AppLayout>
</template>
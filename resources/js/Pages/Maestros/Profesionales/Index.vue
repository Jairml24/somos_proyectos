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
    import { useBuscarDni } from "@/composables/useBuscarDni";

    const props = defineProps({
        profesionales: { type: Array, required: true },
        profesiones: { type: Array, required: true },
    });

    const { can } = usePermisos();

    const tiposDocumento = [
        { value: "DNI", label: "DNI" },
        { value: "CE", label: "Carné de extranjería" },
    ];

    const opcionesProfesion = computed(() => props.profesiones.map((p) => ({ value: p, label: p })));

    // ---------- Tabla ----------
    const insignia = (activo) =>
        activo
            ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>'
            : '<span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>';

    const guion = (p) => p.value || "—";

    const columnas = [
        { field: "tipo_documento", headerName: "Tipo", width: 90 },
        { field: "numero_documento", headerName: "Documento", width: 140 },
        { field: "nombre", headerName: "Nombres y apellidos", flex: 2 },
        { field: "profesion", headerName: "Profesión", flex: 1 },
        { field: "numero_colegiatura", headerName: "Colegiatura", width: 130, valueFormatter: guion },
        { field: "telefono", headerName: "Teléfono", width: 130, valueFormatter: guion },
        { field: "email", headerName: "Correo", flex: 1, valueFormatter: guion },
        { field: "activo", headerName: "Estado", width: 110, cellRenderer: (p) => insignia(p.value) },
    ];

    const acciones = [
        { key: "editar", label: "Editar", icono: "editar", color: "primary", visible: () => can("profesionales.editar") },
        {
            key: "estado",
            label: (fila) => (fila.activo ? "Desactivar" : "Activar"),
            icono: "estado",
            color: (fila) => (fila.activo ? "warning" : "success"),
            visible: () => can("profesionales.estado"),
        },
        { key: "eliminar", label: "Eliminar", icono: "eliminar", color: "danger", visible: () => can("profesionales.eliminar") },
    ];

    // ---------- Formulario (crear / editar) ----------
    const vacio = {
        tipo_documento: "DNI",
        numero_documento: "",
        nombre: "",
        profesion: "",
        numero_colegiatura: "",
        telefono: "",
        email: "",
    };

    const form = useForm({ ...vacio });
    const { mensaje: mensajeDni } = useBuscarDni(form); // solo actúa con tipo DNI
    const mostrarForm = ref(false);
    const editando = ref(null); // id del profesional; null = nuevo
    const formKey = ref(0);     // al cambiar se limpia la validación

    const esDni = computed(() => form.tipo_documento === "DNI");

    function abrirForm(profesional = null) {
        editando.value = profesional?.id ?? null;
        const datos = Object.fromEntries(
            Object.keys(vacio).map((k) => [k, profesional ? profesional[k] ?? "" : vacio[k]]),
        );
        form.defaults(datos);
        form.reset();
        form.clearErrors();
        formKey.value++;
        mostrarForm.value = true;
    }

    function guardar() {
        const opciones = { preserveScroll: true, onSuccess: () => (mostrarForm.value = false) };

        if (editando.value) {
            form.put(route("profesionales.update", editando.value), opciones);
        } else {
            form.post(route("profesionales.store"), opciones);
        }
    }

    // ---------- Confirmaciones ----------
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
        accion.patch(route("profesionales.estado", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEstado.value = false),
        });
    }

    function confirmarEliminar() {
        accion.delete(route("profesionales.destroy", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Profesionales">
        <VTable
            :datos="profesionales"
            :columnas="columnas"
            :acciones="acciones"
            busqueda
            archivo="profesionales.csv"
            @accion="alAccion"
        >
            <template #superior>
                <VButton
                    v-if="can('profesionales.crear')"
                    variant="success"
                    class="inline-flex items-center gap-2"
                    @click="abrirForm()"
                >
                    <Plus :size="16" :stroke-width="2.5" />
                    Nuevo profesional
                </VButton>
            </template>
        </VTable>

        <VModal v-model="mostrarForm" size="lg" :title="editando ? 'Editar profesional' : 'Nuevo profesional'">
            <VForm id="form-profesional" :key="formKey" class="grid gap-4 sm:grid-cols-2" @submit="guardar">
                <VSelect
                    label="Tipo de documento"
                    name="tipo_documento"
                    rules="required"
                    :options="tiposDocumento"
                    v-model="form.tipo_documento"
                    :server-error="form.errors.tipo_documento"
                />
                <div>
                    <VInput
                        label="Número de documento"
                        name="numero_documento"
                        :rules="esDni ? 'required|digits:8' : 'required'"
                        :solo-numeros="esDni"
                        :maxlength="esDni ? 8 : 12"
                        v-model="form.numero_documento"
                        :server-error="form.errors.numero_documento"
                    />
                    <p v-if="mensajeDni" class="mt-1 text-xs text-slate-500">{{ mensajeDni }}</p>
                </div>
                <VInput
                    class="sm:col-span-2"
                    label="Nombres y apellidos"
                    name="nombre"
                    rules="required|max:200"
                    v-model="form.nombre"
                    :server-error="form.errors.nombre"
                />
                <VSelect
                    label="Profesión"
                    name="profesion"
                    rules="required"
                    :options="opcionesProfesion"
                    v-model="form.profesion"
                    :server-error="form.errors.profesion"
                />
                <VInput
                    label="N.° de colegiatura (opcional)"
                    name="numero_colegiatura"
                    rules="max:20"
                    v-model="form.numero_colegiatura"
                    :server-error="form.errors.numero_colegiatura"
                />
                <VInput
                    label="Teléfono (opcional)"
                    name="telefono"
                    rules="digits:9"
                    solo-numeros
                    :maxlength="9"
                    v-model="form.telefono"
                    :server-error="form.errors.telefono"
                />
                <VInput
                    label="Correo (opcional)"
                    name="email"
                    type="email"
                    rules="email"
                    v-model="form.email"
                    :server-error="form.errors.email"
                />
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-profesional" :disabled="form.processing">
                    {{ editando ? "Guardar cambios" : "Crear profesional" }}
                </VButton>
            </template>
        </VModal>

        <VConfirm
            v-model="mostrarEstado"
            :title="seleccionado?.activo ? 'Desactivar profesional' : 'Activar profesional'"
            :confirm-text="seleccionado?.activo ? 'Desactivar' : 'Activar'"
            :variant="seleccionado?.activo ? 'danger' : 'success'"
            :loading="accion.processing"
            @confirm="confirmarEstado"
        >
            Se {{ seleccionado?.activo ? "desactivará" : "activará" }} a
            <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
        </VConfirm>

        <VConfirm
            v-model="mostrarEliminar"
            title="Eliminar profesional"
            confirm-text="Eliminar"
            :loading="accion.processing"
            @confirm="confirmarEliminar"
        >
            Se eliminará a
            <span class="font-semibold text-slate-900">{{ seleccionado?.nombre }}</span>.
            Esta acción no se puede deshacer.
        </VConfirm>
    </AppLayout>
</template>
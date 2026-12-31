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

    defineProps({
        proveedores: { type: Array, required: true },
    });

    const { can } = usePermisos();

    const tiposDocumento = [
        { value: "RUC", label: "RUC" },
        { value: "DNI", label: "DNI" },
        { value: "CE", label: "Carné de extranjería" },
    ];

    // ---------- Tabla ----------
    const insignia = (activo) =>
        activo
            ? '<span class="rounded-full bg-emerald-100 px-2.5 py-0.5 text-xs font-semibold text-emerald-700">Activo</span>'
            : '<span class="rounded-full bg-slate-200 px-2.5 py-0.5 text-xs font-semibold text-slate-600">Inactivo</span>';

    const guion = (p) => p.value || "—";

    const columnas = [
        { field: "tipo_documento", headerName: "Tipo", width: 100 },
        { field: "numero_documento", headerName: "Documento", width: 150 },
        { field: "nombre", headerName: "Nombre / Razón social", flex: 2 },
        { field: "contacto", headerName: "Contacto", flex: 1, valueFormatter: guion },
        { field: "telefono", headerName: "Teléfono", width: 140, valueFormatter: guion },
        { field: "email", headerName: "Correo", flex: 1, valueFormatter: guion },
        { field: "activo", headerName: "Estado", width: 120, cellRenderer: (p) => insignia(p.value) },
    ];

    const acciones = [
        { key: "editar", label: "Editar", icono: "editar", color: "primary", visible: () => can("proveedores.editar") },
        {
            key: "estado",
            label: (fila) => (fila.activo ? "Desactivar" : "Activar"),
            icono: "estado",
            color: (fila) => (fila.activo ? "warning" : "success"),
            visible: () => can("proveedores.estado"),
        },
        { key: "eliminar", label: "Eliminar", icono: "eliminar", color: "danger", visible: () => can("proveedores.eliminar") },
    ];

    // ---------- Formulario (crear / editar) ----------
    const vacio = {
        tipo_documento: "RUC",
        numero_documento: "",
        nombre: "",
        contacto: "",
        telefono: "",
        email: "",
        direccion: "",
    };

    const form = useForm({ ...vacio });
    const { mensaje: mensajeDni } = useBuscarDni(form); // solo actúa con tipo DNI
    const mostrarForm = ref(false);
    const editando = ref(null); // id del proveedor; null = nuevo
    const formKey = ref(0);     // al cambiar se limpia la validación

    // DNI y RUC: solo números con largo exacto. Carné de extranjería: libre.
    const digitosDocumento = computed(() => ({ DNI: 8, RUC: 11 })[form.tipo_documento]);

    function abrirForm(proveedor = null) {
        editando.value = proveedor?.id ?? null;
        const datos = Object.fromEntries(
            Object.keys(vacio).map((k) => [k, proveedor ? proveedor[k] ?? "" : vacio[k]]),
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
            form.put(route("proveedores.update", editando.value), opciones);
        } else {
            form.post(route("proveedores.store"), opciones);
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
        accion.patch(route("proveedores.estado", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEstado.value = false),
        });
    }

    function confirmarEliminar() {
        accion.delete(route("proveedores.destroy", seleccionado.value.id), {
            preserveScroll: true,
            onSuccess: () => (mostrarEliminar.value = false),
        });
    }
</script>

<template>
    <AppLayout title="Proveedores">
        <VTable
            :datos="proveedores"
            :columnas="columnas"
            :acciones="acciones"
            busqueda
            archivo="proveedores.csv"
            @accion="alAccion"
        >
            <template #superior>
                <VButton
                    v-if="can('proveedores.crear')"
                    variant="success"
                    class="inline-flex items-center gap-2"
                    @click="abrirForm()"
                >
                    <Plus :size="16" :stroke-width="2.5" />
                    Nuevo proveedor
                </VButton>
            </template>
        </VTable>

        <VModal v-model="mostrarForm" size="lg" :title="editando ? 'Editar proveedor' : 'Nuevo proveedor'">
            <VForm id="form-proveedor" :key="formKey" class="grid gap-4 sm:grid-cols-2" @submit="guardar">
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
                        :rules="digitosDocumento ? `required|digits:${digitosDocumento}` : 'required'"
                        :solo-numeros="!!digitosDocumento"
                        :maxlength="digitosDocumento ?? 12"
                        v-model="form.numero_documento"
                        :server-error="form.errors.numero_documento"
                    />
                    <p v-if="mensajeDni" class="mt-1 text-xs text-slate-500">{{ mensajeDni }}</p>
                </div>
                <VInput
                    class="sm:col-span-2"
                    label="Nombre o razón social"
                    name="nombre"
                    rules="required|max:200"
                    v-model="form.nombre"
                    :server-error="form.errors.nombre"
                />
                <VInput
                    label="Persona de contacto (opcional)"
                    name="contacto"
                    rules="max:150"
                    v-model="form.contacto"
                    :server-error="form.errors.contacto"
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
                    class="sm:col-span-2"
                    label="Correo (opcional)"
                    name="email"
                    type="email"
                    rules="email"
                    v-model="form.email"
                    :server-error="form.errors.email"
                />
                <VInput
                    class="sm:col-span-2"
                    label="Dirección (opcional)"
                    name="direccion"
                    rules="max:255"
                    v-model="form.direccion"
                    :server-error="form.errors.direccion"
                />
            </VForm>

            <template #footer>
                <VButton variant="secondary" @click="mostrarForm = false">Cancelar</VButton>
                <VButton variant="success" type="submit" form="form-proveedor" :disabled="form.processing">
                    {{ editando ? "Guardar cambios" : "Crear proveedor" }}
                </VButton>
            </template>
        </VModal>

        <VConfirm
            v-model="mostrarEstado"
            :title="seleccionado?.activo ? 'Desactivar proveedor' : 'Activar proveedor'"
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
            title="Eliminar proveedor"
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
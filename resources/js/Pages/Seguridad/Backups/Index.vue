
<script setup>
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import {
    DatabaseBackup,
    HardDrive,
    Clock3,
} from "lucide-vue-next";

import AppLayout from "@/Layouts/AppLayout.vue";
import VButton from "@/Components/VButton.vue";
import VTable from "@/Components/VTable.vue";
import VConfirm from "@/Components/VConfirm.vue";
import { usePermisos } from "@/composables/usePermisos";

const props = defineProps({
    backups: {
        type: Array,
        required: true,
    },
    statistics: {
        type: Object,
        required: true,
    },
});

const { can } = usePermisos();

// ---------- Generar backup ----------

const generacion = useForm({});

function generarBackup() {
    generacion.post(route("backups.store"), {
        preserveScroll: true,
    });
}

// ---------- Tabla ----------

const columnas = [
    {
        field: "name",
        headerName: "Archivo",
        flex: 2,
    },
    {
        field: "size_formatted",
        headerName: "Tamaño",
        width: 130,
    },
    {
        field: "created_at",
        headerName: "Fecha de creación",
        flex: 1,
    },
];

const acciones = [
    {
        key: "descargar",
        label: "Descargar",
        icono: "descargar",
        color: "primary",
        visible: () => can("backups.descargar"),
    },
    {
        key: "eliminar",
        label: "Eliminar",
        icono: "eliminar",
        color: "danger",
        visible: () => can("backups.eliminar"),
    },
];

function alAccion(key, fila) {
    if (key === "descargar") descargarBackup(fila);
    if (key === "eliminar") pedirEliminar(fila);
}

function descargarBackup(fila) {
    window.location.href = route("backups.download", fila.name);
}

// ---------- Eliminar backup ----------

const mostrarEliminar = ref(false);
const backupSeleccionado = ref(null);
const eliminacion = useForm({});

function pedirEliminar(fila) {
    backupSeleccionado.value = fila;
    mostrarEliminar.value = true;
}

function confirmarEliminar() {
    if (!backupSeleccionado.value) return;

    eliminacion.delete(
        route("backups.destroy", backupSeleccionado.value.name),
        {
            preserveScroll: true,
            onSuccess: () => {
                mostrarEliminar.value = false;
                backupSeleccionado.value = null;
            },
        }
    );
}
</script>

<template>
    <AppLayout title="Copias de seguridad">
        <div class="space-y-6">

            <!-- Encabezado -->
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-xl font-bold text-slate-800">
                        Copias de seguridad
                    </h1>
                    <p class="mt-1 text-sm text-slate-500">
                        Administra los respaldos de la base de datos del sistema.
                    </p>
                </div>

                <VButton
                    v-if="can('backups.crear')"
                    variant="success"
                    class="inline-flex items-center justify-center gap-2"
                    :disabled="generacion.processing"
                    @click="generarBackup"
                >
                    <DatabaseBackup :size="17" />
                    {{ generacion.processing ? "Generando backup..." : "Generar backup" }}
                </VButton>
            </div>

            <!-- Estadísticas -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-blue-50 p-3 text-blue-600">
                            <DatabaseBackup :size="22" />
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">
                                Backups almacenados
                            </p>
                            <p class="text-2xl font-bold text-slate-800">
                                {{ statistics.total ?? 0 }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-violet-50 p-3 text-violet-600">
                            <HardDrive :size="22" />
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">
                                Espacio ocupado
                            </p>
                            <p class="text-2xl font-bold text-slate-800">
                                {{ statistics.total_size_formatted ?? "0 B" }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="rounded-lg bg-emerald-50 p-3 text-emerald-600">
                            <Clock3 :size="22" />
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">
                                Último backup
                            </p>
                            <p class="text-base font-bold text-slate-800">
                                {{ statistics.last_backup ?? "Sin respaldos" }}
                            </p>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Información -->
            <div class="rounded-lg border border-blue-200 bg-blue-50 p-4">
                <div class="flex gap-3">
                    <DatabaseBackup
                        :size="20"
                        class="mt-0.5 shrink-0 text-blue-600"
                    />
                    <div>
                        <p class="font-semibold text-blue-900">
                            Respaldo de base de datos
                        </p>
                        <p class="mt-1 text-sm text-blue-800">
                            Los respaldos incluyen únicamente la base de datos
                            principal MySQL y se almacenan en el servidor.
                            La generación se realiza manualmente.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Historial -->
            <VTable
                :datos="backups"
                :columnas="columnas"
                :acciones="acciones"
                busqueda
                archivo="backups.csv"
                @accion="alAccion"
            >
                <template #superior>
                    <div class="text-sm font-semibold text-slate-700">
                        Historial de respaldos
                    </div>
                </template>
            </VTable>

        </div>

        <!-- Confirmación de eliminación -->
        <VConfirm
            v-model="mostrarEliminar"
            title="Eliminar backup"
            confirm-text="Eliminar"
            :loading="eliminacion.processing"
            @confirm="confirmarEliminar"
        >
            Se eliminará permanentemente el archivo:

            <p class="mt-2 break-all font-semibold text-slate-900">
                {{ backupSeleccionado?.name }}
            </p>

            <p class="mt-2 text-sm text-slate-500">
                Esta acción no se puede deshacer.
            </p>
        </VConfirm>

    </AppLayout>
</template>

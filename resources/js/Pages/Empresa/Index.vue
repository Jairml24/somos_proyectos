<script setup>
    import { useForm } from "@inertiajs/vue3";
    import AppLayout from "@/Layouts/AppLayout.vue";
    import VButton from "@/Components/VButton.vue";
    import VForm from "@/Components/VForm.vue";
    import VInput from "@/Components/VInput.vue";
    import { usePermisos } from "@/composables/usePermisos";
    import VImagen from "@/Components/VImagen.vue";

    const props = defineProps({ empresa: { type: Object, default: null } });
    const { can } = usePermisos();

    const secciones = [
        {
            titulo: "Datos de la empresa",
            imagen: { name: "logo", label: "Logo" },
            campos: [
                { name: "ruc", label: "RUC", rules: "required|digits:11", digitos: 11 },
                { name: "razon_social", label: "Razón social", rules: "required|max:200" },
                { name: "nombre_comercial", label: "Nombre comercial (opcional)", rules: "max:200" },
                { name: "direccion", label: "Dirección fiscal", rules: "required|max:255" },
                { name: "distrito", label: "Distrito", rules: "required|max:100" },
                { name: "provincia", label: "Provincia", rules: "required|max:100" },
                { name: "departamento", label: "Departamento", rules: "required|max:100" },
                { name: "telefono", label: "Teléfono (opcional)", rules: "digits:9", digitos: 9 },
                { name: "email", label: "Correo (opcional)", rules: "email" },
                { name: "web", label: "Página web (opcional)", rules: "max:255" },
            ],
        },
        {
            titulo: "Representante legal",
            imagen: { name: "representante_foto", label: "Foto" },
            campos: [
                { name: "representante_dni", label: "DNI", rules: "required|digits:8", digitos: 8 },
                { name: "representante_nombre", label: "Nombres y apellidos", rules: "required|max:200" },
                { name: "representante_cargo", label: "Cargo", rules: "required|max:100" },
                { name: "partida_registral", label: "Partida registral (opcional)", rules: "max:30" },
            ],
        },
    ];

    const form = useForm({
        ...Object.fromEntries(
            secciones.flatMap((s) => s.campos).map((c) => [c.name, props.empresa?.[c.name] ?? ""]),
        ),
        logo: null,
        representante_foto: null,
        quitar_logo: false,
        quitar_representante_foto: false,
    });

    // Con archivos se envía por POST simulando PUT
    const guardar = () =>
        form
            .transform((datos) => ({ ...datos, _method: "put" }))
            .post(route("empresa.update"), {
                preserveScroll: true,
                forceFormData: true,
                onSuccess: () => {
                    form.logo = null;
                    form.representante_foto = null;
                    form.quitar_logo = false;
                    form.quitar_representante_foto = false;
                },
    });
</script>

<template>
    <AppLayout title="Datos de la empresa">
        <VForm class="space-y-6" @submit="guardar">
            <section
                v-for="s in secciones"
                :key="s.titulo"
                class="rounded-2xl border border-slate-300 bg-white p-6 shadow-sm"
            >
                <h2 class="mb-4 text-base font-semibold text-slate-900">{{ s.titulo }}</h2>
                <VImagen
                    v-model="form[s.imagen.name]"
                    v-model:quitar="form[`quitar_${s.imagen.name}`]"
                    class="mb-5"
                    :label="s.imagen.label"
                    :url="empresa?.[`${s.imagen.name}_url`]"
                    :server-error="form.errors[s.imagen.name]"
                    :disabled="!can('empresa.editar')"
                />
                <div class="grid gap-4 sm:grid-cols-2">
                    <VInput
                        v-for="c in s.campos"
                        :key="c.name"
                        v-model="form[c.name]"
                        :name="c.name"
                        :label="c.label"
                        :rules="c.rules"
                        :solo-numeros="!!c.digitos"
                        :maxlength="c.digitos"
                        :server-error="form.errors[c.name]"
                    />
                </div>
            </section>

            <div v-if="can('empresa.editar')" class="flex justify-end">
                <VButton variant="success" type="submit" :disabled="form.processing">
                    Guardar cambios
                </VButton>
            </div>
        </VForm>
    </AppLayout>
</template>
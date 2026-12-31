<script setup>
    import { computed, ref, watch } from "vue";
    import { useForm } from "@inertiajs/vue3";
    import VButton from "@/Components/VButton.vue";
    import VInput from "@/Components/VInput.vue";
    import VSelect from "@/Components/VSelect.vue";
    import VForm from "@/Components/VForm.vue";
    import VModal from "@/Components/VModal.vue";
    import { useBuscarDni } from "@/composables/useBuscarDni";

    const props = defineProps({
        modelValue: { type: Boolean, default: false },
    });

    const emit = defineEmits(["update:modelValue", "creado"]);

    const tiposDocumento = [
        { value: "DNI", label: "DNI" },
        { value: "RUC", label: "RUC" },
        { value: "CE", label: "Carné de extranjería" },
    ];

    const form = useForm({
        tipo_documento: "DNI",
        numero_documento: "",
        nombre: "",
        telefono: "",
        email: "",
        direccion: "",
    });

    const { mensaje: mensajeDni } = useBuscarDni(form); // solo actúa con tipo DNI

    const formKey = ref(0);
    const digitos = computed(() => ({ DNI: 8, RUC: 11 })[form.tipo_documento]);

    // Cada vez que se abre, empieza limpio
    watch(
        () => props.modelValue,
        (abierto) => {
            if (!abierto) return;
            form.reset();
            form.clearErrors();
            formKey.value++;
        },
    );

    function guardar() {
        form.post(route("clientes.store"), {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                emit("creado", form.numero_documento.trim().toUpperCase());
                emit("update:modelValue", false);
            },
        });
    }
</script>

<template>
    <VModal :model-value="modelValue" size="lg" title="Nuevo cliente" @update:model-value="emit('update:modelValue', $event)">
        <VForm id="form-cliente-rapido" :key="formKey" class="grid gap-4 sm:grid-cols-2" @submit="guardar">
            <VSelect label="Tipo de documento" name="tipo_documento" rules="required" :options="tiposDocumento" v-model="form.tipo_documento" :server-error="form.errors.tipo_documento" />
            <div>
                <VInput
                    label="Número de documento"
                    name="numero_documento"
                    :rules="digitos ? `required|digits:${digitos}` : 'required'"
                    :solo-numeros="!!digitos"
                    :maxlength="digitos ?? 12"
                    v-model="form.numero_documento"
                    :server-error="form.errors.numero_documento"
                />
                <p v-if="mensajeDni" class="mt-1 text-xs text-slate-500">{{ mensajeDni }}</p>
            </div>
            <VInput class="sm:col-span-2" label="Nombre o razón social" name="nombre" rules="required|max:200" v-model="form.nombre" :server-error="form.errors.nombre" />
            <VInput label="Teléfono (opcional)" name="telefono" rules="digits:9" solo-numeros :maxlength="9" v-model="form.telefono" :server-error="form.errors.telefono" />
            <VInput label="Correo (opcional)" name="email" type="email" rules="email" v-model="form.email" :server-error="form.errors.email" />
            <VInput class="sm:col-span-2" label="Dirección (opcional)" name="direccion" rules="max:255" v-model="form.direccion" :server-error="form.errors.direccion" />
        </VForm>

        <template #footer>
            <VButton variant="secondary" @click="emit('update:modelValue', false)">Cancelar</VButton>
            <VButton variant="success" type="submit" form="form-cliente-rapido" :disabled="form.processing">Crear cliente</VButton>
        </template>
    </VModal>
</template>
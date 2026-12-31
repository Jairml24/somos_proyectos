<script setup>
import { ref, computed } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import { Menu, ChevronDown, User, LogOut } from "lucide-vue-next";
import { useClickOutside } from "@/composables/useClickOutside";
import NotificacionesReuniones from "@/Components/NotificacionesReuniones.vue";

defineEmits(["toggle-sidebar"]);

const page = usePage();
const user = computed(() => page.props.auth?.user);

const menuOpen = ref(false);
const menuRef = ref(null);
useClickOutside(menuRef, () => (menuOpen.value = false));

const initials = computed(() => {
    if (!user.value?.name) return "?";
    return user.value.name
        .split(" ")
        .slice(0, 2)
        .map((n) => n[0])
        .join("")
        .toUpperCase();
});

function logout() {
    router.post(route("logout"));
}
</script>

<template>
    <header
        class="sticky top-0 z-20 flex h-16 shrink-0 items-center justify-between border-b border-slate-200 bg-white px-4"
    >
        <div class="flex items-center gap-3">
            <button
                type="button"
                class="rounded p-2 text-slate-600 hover:bg-slate-100 hover:text-slate-900"
                aria-label="Mostrar u ocultar menú"
                @click="$emit('toggle-sidebar')"
            >
                <Menu :size="20" />
            </button>
            <!-- Título de la página actual (opcional, vía slot) -->
            <slot />
        </div>

        <div class="flex items-center gap-2">
            <NotificacionesReuniones />
            <div ref="menuRef" class="relative">
                <button
                    type="button"
                    class="flex items-center gap-2 rounded px-2 py-1.5 text-sm text-slate-700 hover:bg-slate-100"
                    @click="menuOpen = !menuOpen"
                >
                    <span
                        class="flex h-8 w-8 items-center justify-center bg-slate-900 text-xs font-semibold text-amber-400"
                    >
                        {{ initials }}
                    </span>
                    <span class="hidden sm:inline">{{
                        user?.name ?? "Mi cuenta"
                    }}</span>
                    <ChevronDown
                        :size="16"
                        class="transition-transform"
                        :class="{ 'rotate-180': menuOpen }"
                    />
                </button>

                <Transition
                    enter-active-class="transition duration-150 ease-out"
                    leave-active-class="transition duration-100 ease-in"
                    enter-from-class="scale-95 opacity-0"
                    leave-to-class="scale-95 opacity-0"
                >
                    <div
                        v-if="menuOpen"
                        class="absolute right-0 mt-2 w-44 overflow-hidden rounded border border-t-2 border-slate-200 border-t-amber-500 bg-white shadow-lg"
                    >
                        <Link
                            :href="route('profile.edit')"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50"
                            @click="menuOpen = false"
                        >
                            <User :size="16" /> Perfil
                        </Link>
                        <button
                            type="button"
                            class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-red-600 hover:bg-slate-50"
                            @click="logout"
                        >
                            <LogOut :size="16" /> Cerrar sesión
                        </button>
                    </div>
                </Transition>
            </div>
        </div>
    </header>
</template>

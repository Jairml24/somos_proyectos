import { CalendarDays, FolderOpen, LayoutDashboard, ShieldCheck,Building2 } from "lucide-vue-next";

    
// Un link normal:      { label, route, icon, permiso? }
// Un grupo con submenú: { label, icon, children: [{ label, route, permiso? }, ...] }
// `permiso` es opcional: si se indica, el ítem solo se muestra a quien tenga ese permiso.
// Un grupo sin hijos visibles se oculta solo.
export const navigation = [
    { label: "Inicio", route: "inicio", icon: LayoutDashboard },
    { label: "Agenda", route: "agenda.index", icon: CalendarDays, permiso: "agenda.ver" },
    {
        label: "Maestros",
        icon: FolderOpen,
        children: [
            { label: "Clientes", route: "clientes.index", permiso: "clientes.ver" },
            { label: "Canales de captación", route: "canales.index", permiso: "canales.ver" },
            { label: "Proveedores", route: "proveedores.index", permiso: "proveedores.ver" },
            { label: "Profesionales", route: "profesionales.index", permiso: "profesionales.ver" },
            { label: "Ubicaciones", route: "ubicaciones.index", permiso: "ubicaciones.ver" },
            { label: "Tipos de proyecto", route: "tipos_proyecto.index", permiso: "tipos_proyecto.ver" },
            { label: "Tipos de terreno", route: "tipos_terreno.index", permiso: "tipos_terreno.ver" },
            { label: "Formas de pago", route: "formas_pago.index", permiso: "formas_pago.ver" },
        ],
    },
    { label: "Empresa", route: "empresa.index", icon: Building2, permiso: "empresa.ver" },
    {
        label: "Seguridad",
        icon: ShieldCheck,
        children: [
            { label: "Usuarios", route: "usuarios.index", permiso: "usuarios.ver" },
            { label: "Roles", route: "roles.index", permiso: "roles.ver" },
            { label: "Backups", route: "backups.index", permiso: "backups.ver" },
        ],
    },
];
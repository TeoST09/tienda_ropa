<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Eye } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import Pagination from '@/components/Pagination.vue';
import type { PaginatedData } from '@/types/pagination';

type Usuario = {
    id: number;
    name: string;
};

type Pedido = {
    id: number;
    usuario_id: number;
    usuario?: Usuario | null;
    coste: number | string;
    estado: string;
    fecha: string | null;
    hora: string | null;
};

type LineaPedido = {
    id: number;
    pedido_id: number;
    producto_id: number;
    unidades: number;
    imagen: string | null;
    nombre?: string;
    producto?: {
        nombre: string;
    } | null;
};

const props = defineProps<{
    pedidos: PaginatedData<Pedido>;
    lineasPedidos: LineaPedido[];
}>();

const lineasDePedido = (pedidoId: number) =>
    props.lineasPedidos.filter((linea) => linea.pedido_id === pedidoId);

const estadoClase = (estado: string): string => {
    switch (estado.trim().toLowerCase()) {
        case 'pendiente':
            return 'border-yellow-300 bg-yellow-50 text-yellow-800 dark:border-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-300';
        case 'rechazada':
            return 'border-red-300 bg-red-50 text-red-800 dark:border-red-700 dark:bg-red-950/40 dark:text-red-300';
        case 'confirmada':
            return 'border-green-300 bg-green-50 text-green-800 dark:border-green-700 dark:bg-green-950/40 dark:text-green-300';
        default:
            return 'border-border bg-muted text-muted-foreground';
    }
};
</script>

<template>
    <Head title="Pedidos" />

    <div class="mx-auto flex h-full w-full max-w-7xl flex-1 flex-col gap-4 p-4">
        <div>
            <h1 class="text-2xl font-semibold">Pedidos</h1>
            <p class="mt-1 text-sm text-muted-foreground">
                Consulta los pedidos registrados.
            </p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-sidebar-border/70">
            <table class="w-full min-w-[640px] text-left">
                <thead class="border-b border-sidebar-border/70 bg-muted/40">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium">Pedido</th>
                        <th class="px-4 py-3 text-sm font-medium">Fecha</th>
                        <th class="px-4 py-3 text-sm font-medium">Productos</th>
                        <th class="px-4 py-3 text-sm font-medium">Estado</th>
                        <th class="px-4 py-3 text-right text-sm font-medium">
                            Total
                        </th>
                        <th class="px-4 py-3 text-right text-sm font-medium">
                            Acciones
                        </th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="pedido in pedidos.data"
                        :key="pedido.id"
                        class="border-b border-sidebar-border/70 last:border-b-0"
                    >
                        <td class="px-4 py-3 text-sm font-medium">
                            #{{ pedido.id }}
                        </td>
                        <td class="px-4 py-3 text-sm">
                            {{ pedido.fecha ?? '—' }}
                            <span
                                v-if="pedido.hora"
                                class="text-muted-foreground"
                            >
                                · {{ pedido.hora }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <ul
                                v-if="lineasDePedido(pedido.id).length > 0"
                                class="space-y-1"
                            >
                                <li
                                    v-for="linea in lineasDePedido(pedido.id)"
                                    :key="linea.id"
                                    class="flex items-center gap-3"
                                >
                                    <img
                                        v-if="linea.imagen"
                                        :src="`/imagenes/${linea.imagen}`"
                                        :alt="
                                            linea.producto?.nombre ??
                                            linea.nombre ??
                                            `Producto #${linea.producto_id}`
                                        "
                                        class="size-12 shrink-0 rounded-md object-cover"
                                    />
                                    <div
                                        v-else
                                        class="flex size-12 shrink-0 items-center justify-center rounded-md bg-muted text-xs text-muted-foreground"
                                    >
                                        Sin imagen
                                    </div>
                                    <div class="min-w-0">
                                        <p class="truncate">
                                            {{
                                                linea.producto?.nombre ??
                                                linea.nombre ??
                                                `Producto #${linea.producto_id}`
                                            }}
                                        </p>
                                        <p class="text-muted-foreground">
                                            × {{ linea.unidades }}
                                        </p>
                                    </div>
                                </li>
                            </ul>
                            <span v-else class="text-muted-foreground">
                                Sin productos
                            </span>
                        </td>
                        <td class="px-4 py-3 text-sm">
                            <span
                                class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium"
                                :class="estadoClase(pedido.estado)"
                            >
                                {{ pedido.estado }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium">
                            ${{ Number(pedido.coste).toFixed(2) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <Button
                                as-child
                                variant="outline"
                                size="icon"
                                :aria-label="`Ver pedido ${pedido.id}`"
                            >
                                <Link :href="`/pedidos/${pedido.id}`">
                                    <Eye class="size-4" />
                                </Link>
                            </Button>
                        </td>
                    </tr>
                    <tr v-if="pedidos.data.length === 0">
                        <td
                            colspan="6"
                            class="px-4 py-8 text-center text-sm text-muted-foreground"
                        >
                            No hay pedidos registrados.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <Pagination :links="pedidos.links" />
    </div>
</template>

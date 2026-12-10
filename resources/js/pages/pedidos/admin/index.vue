<script setup lang="ts">
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { watch } from 'vue';
import { Eye, Pencil, Search, Trash2 } from '@lucide/vue';
import { toast } from 'vue-sonner';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import type { FlashToast } from '@/types/ui';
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

defineProps<{
    pedidos: PaginatedData<Pedido>;
    search: string;
}>();

const page = usePage<{
    flash: {
        alert?: FlashToast;
    };
}>();

watch(
    () => page.flash.alert as FlashToast | undefined,
    (alert) => {
        if (alert) {
            if (alert.type === 'success') {
                toast.success(alert.message);
            } else if (alert.type === 'error') {
                toast.error(alert.message);
            } else if (alert.type === 'warning') {
                toast.warning(alert.message);
            } else {
                toast.info(alert.message);
            }
        }
    },
    { immediate: true },
);

const eliminarPedido = (pedido: Pedido) => {
    if (confirm(`¿Eliminar el pedido #${pedido.id}?`)) {
        router.delete(`/pedidos/admin/${pedido.id}`);
    } else {
        toast.info('No se eliminó el pedido.');
    }
};
</script>

<template>
    <Head title="Administrar pedidos" />

    <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
        <div
            class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between"
        >
            <div>
                <h1 class="text-2xl font-semibold">Pedidos</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Gestiona los pedidos registrados
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <form
                    method="get"
                    action="/pedidos/admin"
                    class="flex flex-1 gap-2 sm:flex-initial"
                >
                    <div class="relative w-full sm:w-64">
                        <Search
                            class="absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted-foreground"
                            aria-hidden="true"
                        />
                        <Input
                            type="search"
                            name="search"
                            :default-value="search"
                            placeholder="Buscar pedidos..."
                            aria-label="Buscar pedidos"
                            class="pl-9"
                        />
                    </div>

                    <Button type="submit" variant="outline">Buscar</Button>
                </form>

                <Button as-child>
                    <Link href="/pedidos/admin/crear">Crear pedido</Link>
                </Button>
            </div>
        </div>

        <div class="overflow-x-auto rounded-xl border border-sidebar-border/70">
            <table class="w-full min-w-[640px] text-left">
                <thead class="border-b border-sidebar-border/70 bg-muted/40">
                    <tr>
                        <th class="px-4 py-3 text-sm font-medium">Pedido</th>
                        <th class="px-4 py-3 text-sm font-medium">Cliente</th>
                        <th class="px-4 py-3 text-sm font-medium">Fecha</th>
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
                            {{
                                pedido.usuario?.name ??
                                `Usuario #${pedido.usuario_id}`
                            }}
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
                            <span
                                class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium"
                                :class="{
                                    'border-yellow-300 bg-yellow-50 text-yellow-800 dark:border-yellow-700 dark:bg-yellow-950/40 dark:text-yellow-300':
                                        pedido.estado.trim().toLowerCase() ===
                                        'pendiente',
                                    'border-red-300 bg-red-50 text-red-800 dark:border-red-700 dark:bg-red-950/40 dark:text-red-300':
                                        pedido.estado.trim().toLowerCase() ===
                                        'rechazada',
                                    'border-green-300 bg-green-50 text-green-800 dark:border-green-700 dark:bg-green-950/40 dark:text-green-300':
                                        pedido.estado.trim().toLowerCase() ===
                                        'confirmada',
                                    'border-border bg-muted text-muted-foreground':
                                        ![
                                            'pendiente',
                                            'rechazada',
                                            'confirmada',
                                        ].includes(
                                            pedido.estado.trim().toLowerCase(),
                                        ),
                                }"
                            >
                                {{ pedido.estado }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-right text-sm font-medium">
                            ${{ Number(pedido.coste).toFixed(2) }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <Button
                                    as-child
                                    variant="outline"
                                    size="icon"
                                    :aria-label="`Ver pedido ${pedido.id}`"
                                >
                                    <Link :href="`/pedidos/admin/${pedido.id}`">
                                        <Eye class="size-4" />
                                    </Link>
                                </Button>
                                <Button
                                    as-child
                                    variant="outline"
                                    size="icon"
                                    :aria-label="`Editar pedido ${pedido.id}`"
                                >
                                    <Link
                                        :href="`/pedidos/admin/${pedido.id}/editar`"
                                    >
                                        <Pencil class="size-4" />
                                    </Link>
                                </Button>
                                <Button
                                    type="button"
                                    variant="destructive"
                                    size="icon"
                                    :aria-label="`Eliminar pedido ${pedido.id}`"
                                    @click="eliminarPedido(pedido)"
                                >
                                    <Trash2 class="size-4" />
                                </Button>
                            </div>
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

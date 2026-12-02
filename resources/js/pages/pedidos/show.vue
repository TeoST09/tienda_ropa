<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';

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

type Usuario = {
    id: number;
    name: string;
    email?: string;
};

type LineaPedido = {
    id: number;
    producto_id: number;
    unidades: number;
    nombre: string;
    imagen: string | null;
};

type Pedido = {
    id: number;
    usuario_id: number;
    usuario?: Usuario | null;
    provincia: string;
    localidad: string;
    direccion: string;
    coste: number | string;
    estado: string;
    fecha: string | null;
    hora: string | null;
};

defineProps<{
    pedido: Pedido;
    lineasPedidos: LineaPedido[];
}>();
</script>

<template>
    <Head :title="`Pedido #${pedido.id}`" />

    <div class="mx-auto flex h-full w-full max-w-4xl flex-1 flex-col gap-6 p-4">
        <div class="flex items-center gap-3">
            <Button as-child variant="outline" size="icon" aria-label="Volver">
                <Link href="/pedidos">
                    <ArrowLeft class="size-4" />
                </Link>
            </Button>
            <div>
                <h1 class="text-2xl font-semibold">Pedido #{{ pedido.id }}</h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Detalle del pedido
                </p>
            </div>
        </div>

        <section
            class="grid gap-6 rounded-xl border border-sidebar-border/70 p-6 sm:grid-cols-2"
        >
            <div>
                <h2 class="text-sm text-muted-foreground">Cliente</h2>
                <p class="font-medium">
                    {{ pedido.usuario?.name ?? `Usuario #${pedido.usuario_id}` }}
                </p>
                <p
                    v-if="pedido.usuario?.email"
                    class="text-sm text-muted-foreground"
                >
                    {{ pedido.usuario.email }}
                </p>
            </div>
            <div>
                <h2 class="text-sm text-muted-foreground">Estado</h2>
                <span
                    class="inline-flex rounded-full border px-2.5 py-1 text-xs font-medium"
                    :class="estadoClase(pedido.estado)"
                >
                    {{ pedido.estado }}
                </span>
            </div>
            <div>
                <h2 class="text-sm text-muted-foreground">Fecha y hora</h2>
                <p class="font-medium">
                    {{ pedido.fecha ?? '—' }}
                    <span v-if="pedido.hora">· {{ pedido.hora }}</span>
                </p>
            </div>
            <div>
                <h2 class="text-sm text-muted-foreground">Dirección de entrega</h2>
                <p class="font-medium">{{ pedido.direccion }}</p>
                <p class="text-sm text-muted-foreground">
                    {{ pedido.localidad }}, {{ pedido.provincia }}
                </p>
            </div>
        </section>

        <section class="overflow-hidden rounded-xl border border-sidebar-border/70">
            <div class="border-b border-sidebar-border/70 px-4 py-3">
                <h2 class="font-semibold">Productos del pedido</h2>
            </div>
            <div
                v-if="lineasPedidos.length > 0"
                class="divide-y divide-sidebar-border/70"
            >
                <div
                    v-for="linea in lineasPedidos"
                    :key="linea.id"
                    class="flex items-center justify-between gap-4 px-4 py-3"
                >
                    <div class="flex min-w-0 items-center gap-3">
                        <img
                            v-if="linea.imagen"
                            :src="`/imagenes/${linea.imagen}`"
                            :alt="linea.nombre"
                            class="size-14 shrink-0 rounded-md object-cover"
                        />
                        <div
                            v-else
                            class="flex size-14 shrink-0 items-center justify-center rounded-md bg-muted text-xs text-muted-foreground"
                        >
                            Sin imagen
                        </div>
                        <div class="min-w-0">
                        <p class="font-medium">
                            {{ linea.nombre }}
                        </p>
                        <p class="text-sm text-muted-foreground">
                            Producto #{{ linea.producto_id }}
                        </p>
                        </div>
                    </div>
                    <p class="text-sm font-medium">
                        {{ linea.unidades }} unidades
                    </p>
                </div>
            </div>
            <p
                v-else
                class="px-4 py-6 text-center text-sm text-muted-foreground"
            >
                No hay productos asociados a este pedido.
            </p>
            <div
                class="flex items-center justify-between border-t border-sidebar-border/70 px-4 py-4"
            >
                <span class="font-semibold">Total</span>
                <span class="text-lg font-bold">
                    ${{ Number(pedido.coste).toFixed(2) }}
                </span>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from '@lucide/vue';
import { Button } from '@/components/ui/button';
import InputError from '@/components/InputError.vue';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Usuario = {
    id: number;
    name: string;
    email?: string;
};

type Pedido = {
    id: number;
    usuario_id: number;
    provincia: string;
    localidad: string;
    direccion: string;
    coste: number | string;
    estado: string;
    fecha: string | null;
    hora: string | null;
};

const props = defineProps<{
    pedido: Pedido;
    usuarios: Usuario[];
}>();

const form = useForm({
    usuario_id: props.pedido.usuario_id,
    provincia: props.pedido.provincia,
    localidad: props.pedido.localidad,
    direccion: props.pedido.direccion,
    coste: String(props.pedido.coste),
    estado: props.pedido.estado,
    fecha: props.pedido.fecha ?? '',
    hora: props.pedido.hora?.slice(0, 5) ?? '',
});

const submit = () => {
    form.put(`/pedidos/admin/${props.pedido.id}`);
};
</script>

<template>
    <Head title="Editar pedido" />

    <div
        class="mx-auto flex h-full w-full max-w-3xl flex-1 flex-col items-center gap-6 p-4"
    >
        <div class="flex w-full items-center gap-3">
            <Button as-child variant="outline" size="icon" aria-label="Volver">
                <Link href="/pedidos/admin">
                    <ArrowLeft class="size-4" />
                </Link>
            </Button>
            <div>
                <h1 class="text-2xl font-semibold">
                    Editar pedido #{{ pedido.id }}
                </h1>
                <p class="mt-1 text-sm text-muted-foreground">
                    Modifica la información del pedido
                </p>
            </div>
        </div>

        <form
            class="w-full space-y-6 rounded-xl border border-sidebar-border/70 p-6"
            @submit.prevent="submit"
        >
            <div class="grid gap-6 sm:grid-cols-2">
                <div class="space-y-2 sm:col-span-2">
                    <Label for="usuario_id">Cliente</Label>
                    <select
                        id="usuario_id"
                        v-model="form.usuario_id"
                        name="usuario_id"
                        class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm text-foreground [color-scheme:light] shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 dark:bg-input/30 dark:[color-scheme:dark]"
                    >
                        <option
                            v-for="usuario in usuarios"
                            :key="usuario.id"
                            :value="usuario.id"
                            class="bg-popover text-popover-foreground"
                        >
                            {{ usuario.name
                            }}{{ usuario.email ? ` (${usuario.email})` : '' }}
                        </option>
                    </select>
                    <InputError :message="form.errors.usuario_id" />
                </div>

                <div class="space-y-2">
                    <Label for="provincia">Provincia</Label>
                    <Input
                        id="provincia"
                        v-model="form.provincia"
                        name="provincia"
                        autocomplete="address-level1"
                    />
                    <InputError :message="form.errors.provincia" />
                </div>

                <div class="space-y-2">
                    <Label for="localidad">Localidad</Label>
                    <Input
                        id="localidad"
                        v-model="form.localidad"
                        name="localidad"
                        autocomplete="address-level2"
                    />
                    <InputError :message="form.errors.localidad" />
                </div>

                <div class="space-y-2 sm:col-span-2">
                    <Label for="direccion">Dirección</Label>
                    <Input
                        id="direccion"
                        v-model="form.direccion"
                        name="direccion"
                        autocomplete="street-address"
                    />
                    <InputError :message="form.errors.direccion" />
                </div>

                <div class="space-y-2">
                    <Label for="coste">Total</Label>
                    <Input
                        id="coste"
                        v-model="form.coste"
                        name="coste"
                        type="number"
                        min="0"
                        step="0.01"
                    />
                    <InputError :message="form.errors.coste" />
                </div>

                <div class="space-y-2">
                    <Label for="estado">Estado</Label>
                    <select
                        id="estado"
                        v-model="form.estado"
                        name="estado"
                        class="h-9 w-full rounded-md border border-input bg-background px-3 py-1 text-sm text-foreground [color-scheme:light] shadow-xs outline-none focus-visible:border-ring focus-visible:ring-[3px] focus-visible:ring-ring/50 dark:bg-input/30 dark:[color-scheme:dark]"
                    >
                        <option value="pendiente">Pendiente</option>
                        <option value="confirmada">Confirmada</option>
                        <option value="rechazada">Rechazada</option>
                    </select>
                    <InputError :message="form.errors.estado" />
                </div>

                <div class="space-y-2">
                    <Label for="fecha">Fecha</Label>
                    <Input
                        id="fecha"
                        v-model="form.fecha"
                        name="fecha"
                        type="date"
                    />
                    <InputError :message="form.errors.fecha" />
                </div>

                <div class="space-y-2">
                    <Label for="hora">Hora</Label>
                    <Input
                        id="hora"
                        v-model="form.hora"
                        name="hora"
                        type="time"
                    />
                    <InputError :message="form.errors.hora" />
                </div>
            </div>

            <div class="flex items-center gap-3">
                <Button type="submit" :disabled="form.processing">
                    Guardar cambios
                </Button>
                <Button as-child variant="outline">
                    <Link href="/pedidos/admin">Cancelar</Link>
                </Button>
            </div>
        </form>
    </div>
</template>

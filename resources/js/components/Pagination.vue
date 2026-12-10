<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { PaginationLink } from '@/types/pagination';

defineProps<{
    links: PaginationLink[];
}>();

const label = (value: string): string =>
    value
        .replace('&laquo;', '')
        .replace('&raquo;', '')
        .replace('Previous', 'Anterior')
        .replace('Next', 'Siguiente')
        .trim();
</script>

<template>
    <nav
        v-if="links.length > 3"
        role="navigation"
        aria-label="Paginación"
        class="flex flex-wrap justify-center gap-1 pt-4"
    >
        <template
            v-for="(link, index) in links"
            :key="`${index}-${link.label}`"
        >
            <Link
                v-if="link.url"
                :href="link.url"
                preserve-scroll
                :aria-current="link.active ? 'page' : undefined"
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border px-3 text-sm transition-colors"
                :class="
                    link.active
                        ? 'border-primary bg-primary text-primary-foreground'
                        : 'border-input bg-background hover:bg-accent hover:text-accent-foreground'
                "
            >
                {{ label(link.label) }}
            </Link>
            <span
                v-else
                class="inline-flex h-9 min-w-9 items-center justify-center rounded-md border border-input px-3 text-sm text-muted-foreground opacity-50"
            >
                {{ label(link.label) }}
            </span>
        </template>
    </nav>
</template>

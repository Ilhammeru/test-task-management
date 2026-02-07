<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Moon, Sun } from 'lucide-vue-next';
import { useAppearance } from '@/composables/useAppearance';
import { login } from '@/routes';

withDefaults(
    defineProps<{
        canRegister: boolean;
    }>(),
    {
        canRegister: true,
    },
);

const { resolvedAppearance, updateAppearance } = useAppearance();

const toggleTheme = () => {
    const newTheme = resolvedAppearance.value === 'dark' ? 'light' : 'dark';
    updateAppearance(newTheme);
};
</script>

<template>
    <Head title="Welcome" />
    
    <div
        class="flex min-h-screen flex-col bg-background text-foreground transition-colors duration-300"
    >
        <!-- Header -->
        <header
            class="flex w-full items-center justify-between border-b border-border bg-card px-6 py-4 shadow-sm"
        >
            <div class="flex items-center gap-4">
                <h1 class="text-xl font-semibold text-primary">
                    Task Management
                </h1>
            </div>

            <nav class="flex items-center gap-4">
                <!-- Theme Toggle Button -->
                <button
                    @click="toggleTheme"
                    class="inline-flex items-center justify-center rounded-md border border-border bg-background px-3 py-2 text-sm transition-colors hover:bg-accent hover:text-accent-foreground"
                    :title="`Switch to ${resolvedAppearance === 'dark' ? 'light' : 'dark'} mode`"
                >
                    <Sun
                        v-if="resolvedAppearance === 'dark'"
                        class="h-5 w-5"
                    />
                    <Moon v-else class="h-5 w-5" />
                </button>

                <!-- Auth Links -->
                <Link
                    v-if="$page.props.auth.user"
                    :href="'#'"
                    class="inline-block rounded-md border border-primary bg-primary px-5 py-2 text-sm font-medium leading-normal text-primary-foreground transition-colors hover:bg-primary/90"
                >
                    Dashboard
                </Link>
                <template v-else>
                    <Link
                        :href="login()"
                        class="inline-block rounded-md border border-border bg-background px-5 py-2 text-sm leading-normal text-foreground transition-colors hover:bg-accent hover:text-accent-foreground"
                    >
                        Log in
                    </Link>
                </template>
            </nav>
        </header>

        <!-- Main Content -->
        <div class="flex flex-1 items-center justify-center px-6 py-12">
            <main
                class="flex w-full max-w-2xl flex-col items-center justify-center text-center"
            >
                <div
                    class="rounded-lg border border-border bg-card p-12 shadow-lg transition-all duration-300 hover:shadow-xl"
                >
                    <h1 class="text-4xl font-bold text-foreground">
                        Hello my name is Ilham
                    </h1>
                </div>
            </main>
        </div>
    </div>
</template>

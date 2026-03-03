<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { useDisplay } from 'vuetify';

const drawer = ref(false);
const page = usePage();
const display = useDisplay();
const user = computed(() => page.props.auth.user);
const isAdmin = computed(() => user.value?.role === 'admin');
const activeRoute = computed(() => {
    const current = route().current();
    if (current?.startsWith('courses.')) {
        return 'courses.index';
    }
    if (current?.startsWith('rounds.')) {
        return 'rounds.index';
    }
    if (current?.startsWith('admin.courses.')) {
        return 'admin.courses.index';
    }
    return current;
});

const navItems = computed(() => {
    const items = [
        {
            label: 'Dashboard',
            href: route('dashboard'),
            routeName: 'dashboard',
            icon: 'mdi-view-dashboard',
        },
        {
            label: 'Courses',
            href: route('courses.index'),
            routeName: 'courses.index',
            icon: 'mdi-golf',
        },
        {
            label: 'My Rounds',
            href: route('rounds.index'),
            routeName: 'rounds.index',
            icon: 'mdi-clipboard-list',
        },
    ];

    if (isAdmin.value) {
        items.push({
            label: 'Admin',
            href: route('admin.courses.index'),
            routeName: 'admin.courses.index',
            icon: 'mdi-shield-account',
        });
    }

    return items;
});

const navigate = (href) => {
    drawer.value = false;
    router.visit(href);
};

const logout = () => {
    router.post(route('logout'));
};
</script>

<template>
    <v-app>
            <v-app-bar color="primary" density="comfortable" flat>
                <v-app-bar-nav-icon @click="drawer = !drawer" />
                <v-toolbar-title class="text-white">
                    Disc Golf Tracker
                </v-toolbar-title>
                <v-spacer />

            <div v-if="display.mdAndUp" class="hidden md:flex gap-2">
                <v-btn
                    v-for="item in navItems"
                    :key="item.href"
                    variant="text"
                    class="text-white"
                    @click="navigate(item.href)"
                >
                    {{ item.label }}
                </v-btn>
            </div>

            <v-menu location="bottom end">
                <template #activator="{ props }">
                    <v-btn v-bind="props" variant="text" class="text-white">
                        {{ user?.name || 'Account' }}
                        <v-icon end>mdi-chevron-down</v-icon>
                    </v-btn>
                </template>
                <v-list density="comfortable">
                    <v-list-item @click="navigate(route('profile.edit'))">
                        <v-list-item-title>Profile</v-list-item-title>
                    </v-list-item>
                    <v-list-item @click="logout">
                        <v-list-item-title>Log out</v-list-item-title>
                    </v-list-item>
                </v-list>
            </v-menu>
        </v-app-bar>

        <v-navigation-drawer v-model="drawer" temporary>
            <v-list density="comfortable">
                <v-list-item
                    v-for="item in navItems"
                    :key="item.href"
                    @click="navigate(item.href)"
                >
                    <v-list-item-title>{{ item.label }}</v-list-item-title>
                </v-list-item>
            </v-list>
        </v-navigation-drawer>

        <v-main class="bg-grey-lighten-4" :class="{ 'pb-16': display.smAndDown }">
            <v-container class="py-6">
                <div v-if="$slots.header" class="mb-6">
                    <slot name="header" />
                </div>
                <slot />
            </v-container>
        </v-main>

        <v-bottom-navigation
            v-if="display.smAndDown"
            :model-value="activeRoute"
            color="primary"
            grow
        >
            <v-btn
                v-for="item in navItems"
                :key="item.href"
                :value="item.routeName"
                @click="navigate(item.href)"
            >
                <v-icon>{{ item.icon }}</v-icon>
                <span>{{ item.label }}</span>
            </v-btn>
        </v-bottom-navigation>
    </v-app>
</template>

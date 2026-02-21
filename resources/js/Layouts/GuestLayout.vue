<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { router } from '@inertiajs/vue3';

const goHome = () => router.visit('/');
</script>

<template>
    <v-app>
        <v-main class="bg-grey-lighten-4">
            <v-container class="fill-height" fluid>
                <v-row align="center" justify="center">
                    <v-col cols="12" sm="8" md="5" lg="4">
                        <v-card class="pa-6" elevation="8">
                            <div class="d-flex justify-center mb-6">
                                <v-btn variant="text" @click="goHome">
                                    <ApplicationLogo class="h-16 w-16" />
                                </v-btn>
                            </div>
                            <slot />
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </v-main>
    </v-app>
</template>

<script setup>
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});

const go = (href) => router.visit(href);
</script>

<template>
    <Head title="Welcome" />

    <v-app>
        <v-main class="bg-grey-lighten-4">
            <v-container class="py-10">
                <v-row align="center" class="mb-10">
                    <v-col cols="12" md="7">
                        <div class="text-overline text-medium-emphasis">
                            Disc Golf Tracker
                        </div>
                        <h1 class="text-h3 font-weight-bold mb-4">
                            Track your rounds. Know your game.
                        </h1>
                        <p class="text-body-1 text-medium-emphasis mb-6">
                            Manage courses, start scorecards, and keep your disc
                            golf stats in one place.
                        </p>
                        <div class="d-flex flex-wrap gap-3">
                            <v-btn
                                v-if="props.canLogin"
                                color="primary"
                                size="large"
                                @click="go(route('login'))"
                            >
                                Log in
                            </v-btn>
                            <v-btn
                                v-if="props.canRegister"
                                variant="outlined"
                                size="large"
                                @click="go(route('register'))"
                            >
                                Create account
                            </v-btn>
                        </div>
                    </v-col>
                    <v-col cols="12" md="5">
                        <v-card class="pa-6" elevation="4">
                            <div class="text-overline text-medium-emphasis">
                                Features
                            </div>
                            <v-list density="comfortable">
                                <v-list-item>
                                    <v-list-item-title>
                                        Admin course management
                                    </v-list-item-title>
                                </v-list-item>
                                <v-list-item>
                                    <v-list-item-title>
                                        Live score tracking by hole
                                    </v-list-item-title>
                                </v-list-item>
                                <v-list-item>
                                    <v-list-item-title>
                                        Round summaries and totals
                                    </v-list-item-title>
                                </v-list-item>
                                <v-list-item>
                                    <v-list-item-title>
                                        Read-only offline browsing (PWA)
                                    </v-list-item-title>
                                </v-list-item>
                            </v-list>
                        </v-card>
                    </v-col>
                </v-row>
            </v-container>
        </v-main>
    </v-app>
</template>

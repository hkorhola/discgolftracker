<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { useDisplay } from 'vuetify';

const props = defineProps({
    recentRounds: Array,
    courseCount: Number,
});

const display = useDisplay();

const goToCourses = () => router.visit(route('courses.index'));
const goToRounds = () => router.visit(route('rounds.index'));
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <v-row align="center" justify="space-between">
                <v-col cols="12" md="8">
                    <h2 class="text-h5 font-weight-medium">Dashboard</h2>
                    <p class="text-body-2 text-medium-emphasis">
                        Track your rounds and manage courses.
                    </p>
                </v-col>
                <v-col cols="12" md="4" class="text-right">
                    <div v-if="display.smAndDown" class="d-grid gap-2">
                        <v-btn color="primary" size="large" block @click="goToCourses">
                            Browse Courses
                        </v-btn>
                        <v-btn variant="outlined" size="large" block @click="goToRounds">
                            My Rounds
                        </v-btn>
                    </div>
                    <div v-else>
                        <v-btn color="primary" class="mr-2" @click="goToCourses">
                            Browse Courses
                        </v-btn>
                        <v-btn variant="outlined" @click="goToRounds">
                            My Rounds
                        </v-btn>
                    </div>
                </v-col>
            </v-row>
        </template>

        <v-row>
            <v-col cols="12" md="4">
                <v-card elevation="2" class="pa-4">
                    <div class="text-overline text-medium-emphasis">
                        Active Courses
                    </div>
                    <div class="text-h4 font-weight-bold">
                        {{ props.courseCount ?? 0 }}
                    </div>
                    <div class="text-body-2 text-medium-emphasis">
                        Ready for play.
                    </div>
                </v-card>
            </v-col>
            <v-col cols="12" md="8">
                <v-card elevation="2" class="pa-4">
                    <div class="d-flex align-center justify-space-between mb-4">
                        <div>
                            <div class="text-overline text-medium-emphasis">
                                Recent Rounds
                            </div>
                            <div class="text-h6">Your latest scorecards</div>
                        </div>
                        <v-btn variant="text" color="primary" @click="goToRounds">
                            View all
                        </v-btn>
                    </div>
                    <v-table v-if="props.recentRounds?.length">
                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Started</th>
                                <th>Status</th>
                                <th class="text-right">Score</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="round in props.recentRounds" :key="round.id">
                                <td>{{ round.course?.name }}</td>
                                <td>{{ new Date(round.started_at).toLocaleDateString() }}</td>
                                <td class="text-capitalize">{{ round.status }}</td>
                                <td class="text-right">
                                    {{ round.total_strokes }} / {{ round.total_par }}
                                </td>
                            </tr>
                        </tbody>
                    </v-table>
                    <div v-else class="text-body-2 text-medium-emphasis">
                        No rounds yet. Start one from the courses list.
                    </div>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

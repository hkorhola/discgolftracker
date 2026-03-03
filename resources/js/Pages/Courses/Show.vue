<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { useDisplay } from 'vuetify';

const { course } = defineProps({
    course: Object,
});

const display = useDisplay();

const startRound = () => {
    router.post(route('rounds.store'), { course_id: course.id });
};
</script>

<template>
    <Head :title="course.name" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-h5 font-weight-medium">{{ course.name }}</h2>
                <p class="text-body-2 text-medium-emphasis" v-if="course.location">
                    {{ course.location }}
                </p>
            </div>
        </template>

        <v-row>
            <v-col cols="12" md="8">
                <v-card elevation="2" class="mb-6">
                    <v-card-text>
                        <p v-if="course.description" class="text-body-1">
                            {{ course.description }}
                        </p>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            <v-chip color="primary" variant="tonal">
                                {{ course.holes_count }} holes
                            </v-chip>
                            <v-chip color="secondary" variant="tonal">
                                Par {{ course.par_total }}
                            </v-chip>
                        </div>
                    </v-card-text>
                </v-card>

                <v-card elevation="2">
                    <v-card-title>Holes</v-card-title>
                    <v-table v-if="display.mdAndUp">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Par</th>
                                <th>Distance (m)</th>
                                <th>Label</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="hole in course.holes" :key="hole.id">
                                <td>{{ hole.number }}</td>
                                <td>{{ hole.par }}</td>
                                <td>{{ hole.distance_meters ?? '-' }}</td>
                                <td>{{ hole.label ?? '-' }}</td>
                            </tr>
                        </tbody>
                    </v-table>
                    <v-list v-else density="comfortable">
                        <v-list-item v-for="hole in course.holes" :key="hole.id">
                            <v-list-item-title>
                                Hole {{ hole.number }} · Par {{ hole.par }}
                            </v-list-item-title>
                            <v-list-item-subtitle>
                                {{ hole.distance_meters ? `${hole.distance_meters} m` : 'Distance unknown' }}
                                <span v-if="hole.label"> · {{ hole.label }}</span>
                            </v-list-item-subtitle>
                        </v-list-item>
                    </v-list>
                </v-card>
            </v-col>
            <v-col cols="12" md="4">
                <v-card elevation="2" class="pa-4">
                    <div class="text-overline text-medium-emphasis">Ready to play?</div>
                    <div class="text-h6 mb-3">Start a new round</div>
                    <v-btn color="primary" size="large" block @click="startRound">
                        Start Round
                    </v-btn>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

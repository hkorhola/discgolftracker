<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed } from 'vue';

const { round, course, scores } = defineProps({
    round: Object,
    course: Object,
    scores: Array,
});

const form = useForm({
    scores: scores.map((score) => ({
        id: score.id,
        hole: score.hole,
        strokes: score.strokes,
    })),
    complete: round.status === 'completed',
});

const totalPar = computed(() =>
    form.scores.reduce((sum, score) => sum + (score.hole?.par ?? 0), 0),
);

const totalStrokes = computed(() =>
    form.scores.reduce(
        (sum, score) => sum + (parseInt(score.strokes, 10) || 0),
        0,
    ),
);

const submit = () => {
    form.transform((data) => ({
        ...data,
        scores: data.scores.map(({ id, strokes }) => ({ id, strokes })),
    })).put(route('rounds.update', round.id));
};

const backToRounds = () => router.visit(route('rounds.index'));
</script>

<template>
    <Head :title="`Scorecard · ${course.name}`" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-h5 font-weight-medium">
                    {{ course.name }} · Scorecard
                </h2>
                <p class="text-body-2 text-medium-emphasis">
                    Enter throws per hole.
                </p>
            </div>
        </template>

        <v-row>
            <v-col cols="12" lg="8">
                <v-card elevation="2" class="pa-4">
                    <v-form @submit.prevent="submit">
                        <v-table>
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Par</th>
                                    <th>Distance (m)</th>
                                    <th>Throws</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="score in form.scores" :key="score.id">
                                    <td>{{ score.hole?.number }}</td>
                                    <td>{{ score.hole?.par }}</td>
                                    <td>{{ score.hole?.distance_meters ?? '-' }}</td>
                                    <td style="width: 140px;">
                                        <v-text-field
                                            v-model="score.strokes"
                                            type="number"
                                            density="compact"
                                            hide-details
                                        />
                                    </td>
                                </tr>
                            </tbody>
                        </v-table>

                        <div class="d-flex align-center justify-space-between mt-4">
                            <v-switch
                                v-model="form.complete"
                                label="Mark round as complete"
                            />
                            <div class="text-body-1 font-weight-medium">
                                Total: {{ totalStrokes }} / {{ totalPar }}
                            </div>
                        </div>

                        <div class="d-flex justify-end gap-3 mt-6">
                            <v-btn variant="text" @click="backToRounds">Back</v-btn>
                            <v-btn
                                color="primary"
                                type="submit"
                                :loading="form.processing"
                            >
                                Save Scorecard
                            </v-btn>
                        </div>
                    </v-form>
                </v-card>
            </v-col>
            <v-col cols="12" lg="4">
                <v-card elevation="2" class="pa-4">
                    <div class="text-overline text-medium-emphasis">Round summary</div>
                    <div class="text-h6">{{ course.name }}</div>
                    <div class="text-body-2 text-medium-emphasis mb-3">
                        Started {{ new Date(round.started_at).toLocaleString() }}
                    </div>
                    <v-divider class="mb-3" />
                    <div class="text-body-1">
                        Par total: {{ totalPar }}
                    </div>
                    <div class="text-body-1">
                        Current strokes: {{ totalStrokes }}
                    </div>
                    <div class="text-body-1">
                        Status: <span class="text-capitalize">{{ round.status }}</span>
                    </div>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useDisplay } from 'vuetify';

const { round } = defineProps({
    round: Object,
});

const display = useDisplay();

const scores = computed(() =>
    [...(round.scores || [])].sort(
        (a, b) => (a.hole?.number ?? 0) - (b.hole?.number ?? 0),
    ),
);

const scoreToPar = computed(() => round.total_strokes - round.total_par);

const backToRounds = () => router.visit(route('rounds.index'));
const editRound = () => router.visit(route('rounds.edit', round.id));
</script>

<template>
    <Head :title="`Round · ${round.course?.name ?? ''}`" />

    <AuthenticatedLayout>
        <template #header>
            <div>
                <h2 class="text-h5 font-weight-medium">Round Summary</h2>
                <p class="text-body-2 text-medium-emphasis">
                    {{ round.course?.name }}
                </p>
            </div>
        </template>

        <v-row>
            <v-col cols="12" lg="4">
                <v-card elevation="2" class="pa-4 mb-4">
                    <div class="text-overline text-medium-emphasis">Score</div>
                    <div class="text-h4 font-weight-bold">
                        {{ round.total_strokes }} / {{ round.total_par }}
                    </div>
                    <div class="text-body-1">
                        To par: {{ scoreToPar > 0 ? '+' : '' }}{{ scoreToPar }}
                    </div>
                    <div class="text-body-2 text-medium-emphasis mt-2">
                        Status: <span class="text-capitalize">{{ round.status }}</span>
                    </div>
                </v-card>

                <v-card elevation="2" class="pa-4">
                    <div class="text-overline text-medium-emphasis">Actions</div>
                    <v-btn variant="text" block @click="backToRounds">Back</v-btn>
                    <v-btn
                        v-if="round.status === 'in_progress'"
                        color="primary"
                        size="large"
                        block
                        @click="editRound"
                    >
                        Continue scoring
                    </v-btn>
                </v-card>
            </v-col>
            <v-col cols="12" lg="8">
                <v-card elevation="2">
                    <v-card-title>Hole Scores</v-card-title>
                    <v-table v-if="display.mdAndUp">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Par</th>
                                <th>Throws</th>
                                <th>To par</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="score in scores" :key="score.id">
                                <td>{{ score.hole?.number }}</td>
                                <td>{{ score.hole?.par }}</td>
                                <td>{{ score.strokes ?? '-' }}</td>
                                <td>
                                    <span v-if="score.strokes !== null">
                                        {{ score.strokes - (score.hole?.par ?? 0) > 0 ? '+' : '' }}
                                        {{ score.strokes - (score.hole?.par ?? 0) }}
                                    </span>
                                    <span v-else>-</span>
                                </td>
                            </tr>
                        </tbody>
                    </v-table>
                    <v-list v-else density="comfortable">
                        <v-list-item v-for="score in scores" :key="score.id">
                            <v-list-item-title>
                                Hole {{ score.hole?.number }} · Par {{ score.hole?.par }}
                            </v-list-item-title>
                            <v-list-item-subtitle>
                                Throws: {{ score.strokes ?? '-' }}
                                <span v-if="score.strokes !== null">
                                    · To par
                                    {{ score.strokes - (score.hole?.par ?? 0) > 0 ? '+' : '' }}
                                    {{ score.strokes - (score.hole?.par ?? 0) }}
                                </span>
                            </v-list-item-subtitle>
                        </v-list-item>
                    </v-list>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

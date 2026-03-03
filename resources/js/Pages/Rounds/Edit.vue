<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { useDisplay } from 'vuetify';

const { round, course, scores } = defineProps({
    round: Object,
    course: Object,
    scores: Array,
});

const display = useDisplay();
const padOpen = ref(false);
const padScore = ref(null);
const keypad = [1, 2, 3, 4, 5, 6, 7, 8, 9];
const customStrokes = ref('');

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

const openPad = (score) => {
    padScore.value = score;
    customStrokes.value = score.strokes ?? '';
    padOpen.value = true;
};

const setStrokes = (value) => {
    if (!padScore.value) {
        return;
    }
    padScore.value.strokes = value;
    padOpen.value = false;
};

const clearStrokes = () => {
    if (!padScore.value) {
        return;
    }
    padScore.value.strokes = null;
    padOpen.value = false;
};

const applyCustom = () => {
    const value = parseInt(customStrokes.value, 10);
    if (Number.isFinite(value) && value > 0) {
        setStrokes(value);
    }
};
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
                        <div v-if="display.smAndDown">
                            <v-card
                                v-for="score in form.scores"
                                :key="score.id"
                                class="mb-3"
                                elevation="1"
                            >
                                <v-card-text class="d-flex align-center justify-space-between">
                                    <div>
                                        <div class="text-subtitle-1 font-weight-medium">
                                            Hole {{ score.hole?.number }}
                                        </div>
                                        <div class="text-body-2 text-medium-emphasis">
                                            Par {{ score.hole?.par }}
                                            <span v-if="score.hole?.distance_meters">
                                                · {{ score.hole?.distance_meters }} m
                                            </span>
                                        </div>
                                    </div>
                                    <v-btn
                                        color="primary"
                                        variant="tonal"
                                        size="x-large"
                                        class="px-6"
                                        @click="openPad(score)"
                                    >
                                        {{ score.strokes ?? '-' }}
                                    </v-btn>
                                </v-card-text>
                            </v-card>
                        </div>

                        <v-table v-else>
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

                        <div
                            class="d-flex justify-end gap-3 mt-6"
                            :class="{ 'flex-column': display.smAndDown }"
                        >
                            <v-btn
                                variant="text"
                                :block="display.smAndDown"
                                @click="backToRounds"
                            >
                                Back
                            </v-btn>
                            <v-btn
                                color="primary"
                                type="submit"
                                size="large"
                                :block="display.smAndDown"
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

        <v-dialog v-model="padOpen" max-width="320">
            <v-card>
                <v-card-title class="text-h6">
                    Hole {{ padScore?.hole?.number }} throws
                </v-card-title>
                <v-card-text>
                    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px;">
                        <v-btn
                            v-for="value in keypad"
                            :key="value"
                            color="primary"
                            variant="tonal"
                            size="x-large"
                            @click="setStrokes(value)"
                        >
                            {{ value }}
                        </v-btn>
                    </div>
                    <div class="mt-4">
                        <v-text-field
                            v-model="customStrokes"
                            type="number"
                            label="Custom throws"
                            hide-details
                        />
                        <v-btn
                            class="mt-2"
                            block
                            color="primary"
                            variant="outlined"
                            @click="applyCustom"
                        >
                            Set custom value
                        </v-btn>
                    </div>
                </v-card-text>
                <v-card-actions class="justify-space-between px-4 pb-4">
                    <v-btn variant="text" @click="padOpen = false">Cancel</v-btn>
                    <v-btn variant="outlined" color="error" @click="clearStrokes">
                        Clear
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </AuthenticatedLayout>
</template>

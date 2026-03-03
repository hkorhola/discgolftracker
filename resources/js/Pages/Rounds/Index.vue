<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { useDisplay } from 'vuetify';

const props = defineProps({
    rounds: Array,
});

const display = useDisplay();

const viewRound = (roundId) => {
    router.visit(route('rounds.show', roundId));
};

const editRound = (roundId) => {
    router.visit(route('rounds.edit', roundId));
};
</script>

<template>
    <Head title="My Rounds" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-h5 font-weight-medium">My Rounds</h2>
        </template>

        <v-card v-if="display.mdAndUp" elevation="2">
            <v-table>
                <thead>
                    <tr>
                        <th>Course</th>
                        <th>Started</th>
                        <th>Status</th>
                        <th class="text-right">Score</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="round in props.rounds" :key="round.id">
                        <td>{{ round.course?.name }}</td>
                        <td>{{ new Date(round.started_at).toLocaleDateString() }}</td>
                        <td class="text-capitalize">{{ round.status }}</td>
                        <td class="text-right">
                            {{ round.total_strokes }} / {{ round.total_par }}
                        </td>
                        <td class="text-right">
                            <v-btn
                                v-if="round.status === 'in_progress'"
                                variant="text"
                                @click="editRound(round.id)"
                            >
                                Continue
                            </v-btn>
                            <v-btn variant="text" @click="viewRound(round.id)">
                                View
                            </v-btn>
                        </td>
                    </tr>
                </tbody>
            </v-table>
            <v-card-text v-if="!props.rounds.length" class="text-body-2 text-medium-emphasis">
                No rounds yet. Start one from the courses list.
            </v-card-text>
        </v-card>

        <v-row v-else>
            <v-col cols="12" v-for="round in props.rounds" :key="round.id">
                <v-card elevation="2" class="pa-4">
                    <div class="text-overline text-medium-emphasis">
                        {{ new Date(round.started_at).toLocaleDateString() }}
                    </div>
                    <div class="text-h6 mb-1">{{ round.course?.name }}</div>
                    <div class="text-body-2 text-medium-emphasis mb-3">
                        Status: <span class="text-capitalize">{{ round.status }}</span>
                    </div>
                    <div class="text-body-1 font-weight-medium mb-4">
                        Score: {{ round.total_strokes }} / {{ round.total_par }}
                    </div>
                    <v-btn
                        v-if="round.status === 'in_progress'"
                        color="primary"
                        block
                        size="large"
                        class="mb-2"
                        @click="editRound(round.id)"
                    >
                        Continue scoring
                    </v-btn>
                    <v-btn variant="outlined" block @click="viewRound(round.id)">
                        View summary
                    </v-btn>
                </v-card>
            </v-col>
            <v-col cols="12" v-if="!props.rounds.length">
                <v-card class="pa-4 text-body-2 text-medium-emphasis">
                    No rounds yet. Start one from the courses list.
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

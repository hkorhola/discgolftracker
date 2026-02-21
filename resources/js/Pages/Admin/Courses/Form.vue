<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';

const props = defineProps({
    course: Object,
    holes: Array,
});

const form = useForm({
    name: props.course?.name ?? '',
    location: props.course?.location ?? '',
    description: props.course?.description ?? '',
    is_active: props.course?.is_active ?? true,
    holes: props.holes?.map((hole) => ({
        id: hole.id,
        number: hole.number,
        par: hole.par,
        distance_meters: hole.distance_meters,
        label: hole.label,
    })) ?? [
        { number: 1, par: 3, distance_meters: null, label: '' },
        { number: 2, par: 3, distance_meters: null, label: '' },
        { number: 3, par: 3, distance_meters: null, label: '' },
        { number: 4, par: 3, distance_meters: null, label: '' },
        { number: 5, par: 3, distance_meters: null, label: '' },
        { number: 6, par: 3, distance_meters: null, label: '' },
        { number: 7, par: 3, distance_meters: null, label: '' },
        { number: 8, par: 3, distance_meters: null, label: '' },
        { number: 9, par: 3, distance_meters: null, label: '' },
    ],
});

const addHole = () => {
    form.holes.push({
        number: form.holes.length + 1,
        par: 3,
        distance_meters: null,
        label: '',
    });
};

const removeHole = (index) => {
    if (form.holes.length <= 1) {
        return;
    }
    form.holes.splice(index, 1);
};

const submit = () => {
    if (props.course) {
        form.put(route('admin.courses.update', props.course.id));
    } else {
        form.post(route('admin.courses.store'));
    }
};
</script>

<template>
    <Head :title="props.course ? 'Edit Course' : 'New Course'" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-h5 font-weight-medium">
                {{ props.course ? 'Edit Course' : 'Create Course' }}
            </h2>
        </template>

        <v-card elevation="2" class="pa-6">
            <v-form @submit.prevent="submit">
                <v-row>
                    <v-col cols="12" md="6">
                        <v-text-field
                            v-model="form.name"
                            label="Course name"
                            :error-messages="form.errors.name"
                            required
                        />
                    </v-col>
                    <v-col cols="12" md="6">
                        <v-text-field
                            v-model="form.location"
                            label="Location"
                            :error-messages="form.errors.location"
                        />
                    </v-col>
                    <v-col cols="12">
                        <v-textarea
                            v-model="form.description"
                            label="Description"
                            :error-messages="form.errors.description"
                            rows="3"
                        />
                    </v-col>
                    <v-col cols="12">
                        <v-switch v-model="form.is_active" label="Active" />
                    </v-col>
                </v-row>

                <div class="d-flex align-center justify-space-between mt-6 mb-3">
                    <div>
                        <div class="text-overline text-medium-emphasis">
                            Holes
                        </div>
                        <div class="text-body-2 text-medium-emphasis">
                            Define hole numbers, par, and distance.
                        </div>
                    </div>
                    <v-btn variant="outlined" @click="addHole">
                        Add Hole
                    </v-btn>
                </div>

                <v-table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Par</th>
                            <th>Distance (m)</th>
                            <th>Label</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="(hole, index) in form.holes" :key="index">
                            <td style="width: 90px;">
                                <v-text-field
                                    v-model="hole.number"
                                    type="number"
                                    density="compact"
                                    hide-details
                                />
                            </td>
                            <td style="width: 90px;">
                                <v-text-field
                                    v-model="hole.par"
                                    type="number"
                                    density="compact"
                                    hide-details
                                />
                            </td>
                            <td style="width: 140px;">
                                <v-text-field
                                    v-model="hole.distance_meters"
                                    type="number"
                                    density="compact"
                                    hide-details
                                />
                            </td>
                            <td>
                                <v-text-field
                                    v-model="hole.label"
                                    density="compact"
                                    hide-details
                                />
                            </td>
                            <td class="text-right" style="width: 80px;">
                                <v-btn
                                    icon="mdi-delete"
                                    variant="text"
                                    color="error"
                                    @click="removeHole(index)"
                                />
                            </td>
                        </tr>
                    </tbody>
                </v-table>

                <v-alert
                    v-if="Object.keys(form.errors).length"
                    type="error"
                    variant="tonal"
                    class="mt-4"
                >
                    Please fix the highlighted fields before saving.
                </v-alert>

                <div class="d-flex justify-end mt-6">
                    <v-btn
                        color="primary"
                        type="submit"
                        :loading="form.processing"
                    >
                        Save Course
                    </v-btn>
                </div>
            </v-form>
        </v-card>
    </AuthenticatedLayout>
</template>

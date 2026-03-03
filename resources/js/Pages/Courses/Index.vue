<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    courses: Array,
});

const startRound = (courseId) => {
    router.post(route('rounds.store'), { course_id: courseId });
};

const viewCourse = (courseId) => {
    router.visit(route('courses.show', courseId));
};
</script>

<template>
    <Head title="Courses" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-h5 font-weight-medium">Courses</h2>
        </template>

        <v-row>
            <v-col
                v-for="course in props.courses"
                :key="course.id"
                cols="12"
                md="6"
                lg="4"
            >
                <v-card elevation="2" class="h-100 d-flex flex-column">
                    <v-card-title class="text-h6">
                        {{ course.name }}
                    </v-card-title>
                    <v-card-subtitle v-if="course.location">
                        {{ course.location }}
                    </v-card-subtitle>
                    <v-card-text>
                        <v-chip class="mr-2" size="small" color="primary" variant="tonal">
                            {{ course.holes_count }} holes
                        </v-chip>
                        <v-chip size="small" color="secondary" variant="tonal">
                            Par {{ course.par_total }}
                        </v-chip>
                    </v-card-text>
                    <v-card-actions class="mt-auto flex-column align-stretch">
                        <v-btn
                            variant="text"
                            color="primary"
                            block
                            @click="viewCourse(course.id)"
                        >
                            View course
                        </v-btn>
                        <v-btn color="primary" size="large" block @click="startRound(course.id)">
                            Start round
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-col>
        </v-row>
    </AuthenticatedLayout>
</template>

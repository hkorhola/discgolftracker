<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, router } from '@inertiajs/vue3';

const props = defineProps({
    courses: Array,
});

const createCourse = () => {
    router.visit(route('admin.courses.create'));
};

const editCourse = (courseId) => {
    router.visit(route('admin.courses.edit', courseId));
};

const deleteCourse = (courseId) => {
    if (confirm('Delete this course?')) {
        router.delete(route('admin.courses.destroy', courseId));
    }
};
</script>

<template>
    <Head title="Admin Courses" />

    <AuthenticatedLayout>
        <template #header>
            <v-row align="center" justify="space-between">
                <v-col cols="12" md="8">
                    <h2 class="text-h5 font-weight-medium">Admin · Courses</h2>
                    <p class="text-body-2 text-medium-emphasis">
                        Create and manage courses available to players.
                    </p>
                </v-col>
                <v-col cols="12" md="4" class="text-right">
                    <v-btn color="primary" @click="createCourse">
                        New Course
                    </v-btn>
                </v-col>
            </v-row>
        </template>

        <v-card elevation="2">
            <v-table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Location</th>
                        <th>Holes</th>
                        <th>Par</th>
                        <th>Status</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="course in props.courses" :key="course.id">
                        <td>{{ course.name }}</td>
                        <td>{{ course.location ?? '-' }}</td>
                        <td>{{ course.holes_count }}</td>
                        <td>{{ course.par_total }}</td>
                        <td>
                            <v-chip
                                size="small"
                                :color="course.is_active ? 'primary' : 'grey'"
                                variant="tonal"
                            >
                                {{ course.is_active ? 'Active' : 'Inactive' }}
                            </v-chip>
                        </td>
                        <td class="text-right">
                            <v-btn variant="text" @click="editCourse(course.id)">
                                Edit
                            </v-btn>
                            <v-btn variant="text" color="error" @click="deleteCourse(course.id)">
                                Delete
                            </v-btn>
                        </td>
                    </tr>
                </tbody>
            </v-table>
        </v-card>
    </AuthenticatedLayout>
</template>

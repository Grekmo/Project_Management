<template>
    <div class="main-layout">
        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">
                    <i class="bi bi-journal-text text-primary me-2"></i>
                    Log Details
                </h2>

                <RouterLink :to="{ name: 'admin.logs' }" class="btn btn-secondary">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </RouterLink>
            </div>

            <!-- Loading -->
            <div v-if="loading" class="text-center py-5">
                <div
                    class="spinner-border text-primary"
                    role="status"
                ></div>
            </div>

            <!-- Log Details -->
            <div v-else-if="log" class="card border-0 shadow rounded-4">
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- ID -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                ID
                            </label>

                            <div class="fs-5">
                                {{ log.id }}
                            </div>
                        </div>


                        <!-- User -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-person-fill text-primary me-1"></i>
                                User
                            </label>

                            <div class="fs-5">
                                <span v-if="log.user">
                                    {{ log.user.name }}
                                </span>

                                <span
                                    v-else
                                    class="text-muted"
                                >
                                    Deleted User
                                </span>
                            </div>
                        </div>


                        <!-- Action -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-lightning-fill text-warning me-1"></i>
                                Action
                            </label>

                            <div class="mt-1">
                                <span
                                    v-if="log.action === 'created'"
                                    class="badge bg-success px-3 py-2"
                                >
                                    Created
                                </span>
                                <span
                                    v-else-if="log.action === 'updated'"
                                    class="badge bg-warning text-dark px-3 py-2"
                                >
                                    Updated
                                </span>
                                <span
                                    v-else-if="log.action === 'deleted'"
                                    class="badge bg-danger px-3 py-2"
                                >
                                    Deleted
                                </span>
                                <span
                                    v-else
                                    class="badge bg-primary px-3 py-2"
                                >
                                    {{ log.action }}
                                </span>
                            </div>
                        </div>

                        <!-- Model -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-box-fill text-info me-1"></i>
                                Model
                            </label>

                            <div class="fs-5 fw-semibold">
                                {{ log.model ?? '-' }}
                            </div>
                        </div>


                        <!-- Model ID -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-hash text-secondary me-1"></i>
                                Model ID
                            </label>

                            <div class="fs-5">
                                {{ log.model_id ?? '-' }}
                            </div>
                        </div>


                        <!-- IP Address -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-globe text-danger me-1"></i>
                                IP Address
                            </label>
                            <div>
                                <code>
                                    {{ log.ip_address ?? '-' }}
                                </code>
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="col-12">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-chat-left-text-fill text-success me-1"></i>
                                Description
                            </label>

                            <div class="mt-1">
                                {{ log.description ?? '-' }}
                            </div>
                        </div>

                        <!-- User Agent -->
                        <div class="col-12">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-browser-chrome text-primary me-1"></i>
                                User Agent
                            </label>

                            <div class="text-break">
                                {{ log.user_agent ?? '-' }}
                            </div>
                        </div>

                        <!-- Data -->
                        <div class="col-12">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-database text-info me-1"></i>
                                Data
                            </label>
                            <pre
                                v-if="log.data"
                                class="bg-light p-3 rounded-3 mt-2"
                            >{{ JSON.stringify(log.data, null, 4) }}</pre>

                            <div
                                v-else
                                class="text-muted mt-1"
                            >
                                No additional data
                            </div>
                        </div>

                        <!-- Created At -->
                        <div class="col-md-6">
                            <label class="fw-bold text-muted">
                                <i class="bi bi-calendar-event text-primary me-1"></i>
                                Action Created At
                            </label>
                            <div>
                                {{ formatDate(log.created_at) }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Not Found -->
            <div
                v-else
                class="alert alert-danger rounded-4"
            >
                Log not found.
            </div>
        </div>
    </div>
</template>


<script>
    import api from '@/services/axios';

    export default {

        data() {
            return {
                log: null,
                loading: true,
            }
        },

        mounted() {
            this.getLog();
        },

        methods: {

            getLog() {
                const id = this.$route.params.id;
                api.get(`/system-logs/${id}`)
                    .then((res) => {
                        console.log(res.data);
                        this.log = res.data.log;
                    })
                    .catch((error) => {
                        console.log(error);
                        this.log = null;
                    })
                    .finally(() => {
                        this.loading = false;
                    });
            },

            formatDate(date) {
                if (!date) {
                    return '-';
                }
                return new Date(date).toLocaleString();
            }
        }
    }
</script>
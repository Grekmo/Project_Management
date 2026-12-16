<template>
    <div class="main-layout">
        <div class="container py-4">

            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">
                    <i class="bi bi-journal-text text-primary me-2"></i>
                    System Logs
                </h2>
            </div>

            <!-- Search -->
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search text-muted"></i>
                        </span>

                        <input
                            type="text"
                            class="form-control"
                            placeholder="Search by user, action, model, description..."
                            v-model="searchQuery"
                            @input="getLogs(1)"
                        >
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="card border-0 shadow rounded-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>
                                        <i class="bi bi-person-fill text-primary me-1"></i>
                                        User
                                    </th>

                                    <th>
                                        <i class="bi bi-lightning-fill text-warning me-1"></i>
                                        Action
                                    </th>

                                    <th>
                                        <i class="bi bi-box-fill text-info me-1"></i>
                                        Model
                                    </th>

                                    <th>
                                        <i class="bi bi-hash text-secondary me-1"></i>
                                        Model ID
                                    </th>

                                    <th>
                                        <i class="bi bi-chat-left-text-fill text-success me-1"></i>
                                        Description
                                    </th>

                                    <th>
                                        <i class="bi bi-globe text-danger me-1"></i>
                                        IP Address
                                    </th>

                                    <th class="text-center">
                                        Actions
                                    </th>
                                </tr>
                            </thead>

                            <tbody>
                                <tr
                                    v-for="log in logs"
                                    :key="log.id"
                                >

                                    <!-- ID -->
                                    <td class="fw-bold">
                                        {{ log.id }}
                                    </td>

                                    <!-- User -->
                                    <td>
                                        <span v-if="log.user">
                                            {{ log.user.name }}
                                        </span>

                                        <span
                                            v-else
                                            class="text-muted"
                                        >
                                            Unknown
                                        </span>
                                    </td>

                                    <!-- Action -->
                                    <td>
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
                                    </td>

                                    <!-- Model -->
                                    <td class="fw-semibold">
                                        {{ log.model }}
                                    </td>

                                    <!-- Model ID -->
                                    <td>
                                        {{ log.model_id ?? '-' }}
                                    </td>

                                    <!-- Description -->
                                    <td>
                                        {{ log.description ?? '-' }}
                                    </td>

                                    <!-- IP Address -->
                                    <td>
                                        <code>
                                            {{ log.ip_address ?? '-' }}
                                        </code>
                                    </td>

                                    <!-- Actions -->
                                    <td>
                                        <div
                                            class="d-flex justify-content-center gap-2"
                                        >
                                            <RouterLink
                                                :to="{ name: 'admin.show.systemlogs', params: { id: log.id }}"
                                                class="btn btn-info btn-sm"
                                            >
                                                <i class="bi bi-eye-fill"></i>
                                            </RouterLink>

                                        </div>
                                    </td>

                                </tr>

                                <!-- No logs -->
                                <tr v-if="logs.length === 0">
                                    <td
                                        colspan="8"
                                        class="text-center py-4 text-muted"
                                    >
                                        No system logs found.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <div class="d-flex justify-content-center py-3">
                            <nav>
                                <ul class="pagination mb-0">
                                    <li
                                        class="page-item"
                                        :class="{ disabled: currentPage === 1 }"
                                    >
                                        <button
                                            class="page-link"
                                            @click="getLogs(currentPage - 1)"
                                            :disabled="currentPage === 1"
                                        >
                                            Previous
                                        </button>
                                    </li>

                                    <li
                                        v-for="page in lastPage"
                                        :key="page"
                                        class="page-item"
                                        :class="{ active: currentPage === page }"
                                    >
                                        <button
                                            class="page-link"
                                            @click="getLogs(page)"
                                        >
                                            {{ page }}
                                        </button>
                                    </li>

                                    <li
                                        class="page-item"
                                        :class="{ disabled: currentPage === lastPage }"
                                    >
                                        <button
                                            class="page-link"
                                            @click="getLogs(currentPage + 1)"
                                            :disabled="currentPage === lastPage"
                                        >
                                            Next
                                        </button>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>


<script>
    import api from '@/services/axios';

    export default {

        data() {
            return {
                logs: [],
                currentPage: 1,
                lastPage: 1,
                searchQuery: '',
            }
        },

        mounted() {
            this.getLogs();
        },

        methods: {

            getLogs(page = 1) {
                api.get('/system-logs', {
                    params: {
                        page: page,
                        search: this.searchQuery
                    }
                })
                .then((res) => {
                    this.logs = res.data.logs.data;
                    this.currentPage = res.data.logs.current_page;
                    this.lastPage = res.data.logs.last_page;
                })
                .catch((error) => {
                    console.log(error);
                });
            },
        }

    }
</script>

<template>
    <div class="ticket-detail">
        <div class="flex justify-between items-center">
            <h2 class="page-title">🎫 Ticket Detail</h2>
        </div>

        <!-- Ticket Card -->
        <div v-if="ticket" class="card">
            <!-- Ticket Info -->
            <div>
                <p class="info">
                    <strong>Subject:</strong> {{ ticket.subject }}
                </p>
                <p class="info"><strong>Body:</strong> {{ ticket.body }}</p>
            </div>

            <!-- Editable Fields -->
            <div class="form-group">
                <label>Status:</label>
                <select
                    v-model="ticket.status"
                    @change="updateTicket('status')"
                    class="input"
                >
                    <option value="open">Open</option>
                    <option value="in_progress">In Progress</option>
                    <option value="closed">Closed</option>
                </select>
            </div>

            <div class="form-group">
                <label>Category:</label>
                <select
                    v-model="ticket.category"
                    @change="updateTicket('category')"
                    class="input"
                >
                    <option value="">-- Select --</option>
                    <option value="bug">Bug</option>
                    <option value="feature">Feature</option>
                    <option value="support">Support</option>
                </select>
            </div>

            <div class="form-group">
                <label>Internal Note:</label>
                <textarea
                    v-model="ticket.note"
                    @blur="updateTicket('note')"
                    class="textarea"
                ></textarea>
            </div>

            <!-- AI Info -->
            <div class="ai-section">
                <p>
                    <strong>🤖 AI Confidence:</strong>
                    {{ ticket.confidence ?? "N/A" }}
                </p>
                <p>
                    <strong>📝 AI Explanation:</strong>
                    {{ ticket.explanation ?? "N/A" }}
                </p>
            </div>

            <!-- Actions -->
            <div class="flex">
                <button @click="runClassification" class="btn-primary">
                    🔍 Run Classification
                </button>
            </div>
        </div>

        <div v-else class="loading">Loading...</div>
    </div>
</template>

<script>
import api from "../axios";

export default {
    data() {
        return {
            ticket: null,
        };
    },
    mounted() {
        this.fetchTicket();
    },
    methods: {
        async fetchTicket() {
            const id = this.$route.params.id;
            const res = await api.get(`/tickets/${id}`);
            this.ticket = res.data;
        },
        async updateTicket(field) {
            const id = this.ticket.id;
            await api.patch(`/tickets/${id}`, { [field]: this.ticket[field] });
        },
        async runClassification() {
            const id = this.ticket.id;
            await api.post(`/tickets/${id}/classify`);
            alert("Classification queued!");
            this.fetchTicket();
        },
    },
};
</script>

<style scoped>
.page-title {
    font-size: 1.5rem;
    font-weight: 700;
    display: block;
    width: 100%;
    color: var(--primary, #3b82f6);
}

h3 {
    font-size: 1.2rem;
    color: var(--primary, #3b82f6);
    text-transform: capitalize;
}

.card {
    background: #ffffff;
    border-radius: 12px;
    padding: 1.5rem 2rem;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.08);
}

.info {
    margin-bottom: 0.5rem;
    font-size: 1rem;
    color: #334155;
}

.form-group {
    margin-bottom: 1rem;
}

label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.3rem;
    color: #475569;
}

.input,
.textarea {
    width: 100%;
    border: 1px solid #cbd5e1;
    border-radius: 8px;
    padding: 0.6rem 0.8rem;
    font-size: 0.95rem;
    color: #1e293b;
    transition: border 0.2s ease;
}

.input:focus,
.textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.2);
}

.textarea {
    min-height: 100px;
    resize: vertical;
}

.ai-section {
    font-size: 0.95rem;
    color: #334155;
    border-left: 4px solid #3b82f6;
}

.btn-primary {
    background: #3b82f6;
    color: white;
    padding: 0.6rem 1.2rem;
    border-radius: 8px;
    font-weight: 600;
    transition: background 0.2s ease;
}

.btn-primary:hover {
    background: #2563eb;
}

.loading {
    font-size: 1.2rem;
    color: #475569;
}
</style>

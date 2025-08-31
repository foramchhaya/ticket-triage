<template>
    <div class="tickets-page">
        <div>
            <h2 class="page-title">🎫 Tickets</h2>

            <div class="flex justify-space-between align-items-center">
                <div>
                    <input
                        v-model="search"
                        placeholder="🔍 Search tickets..."
                        class="search-input mr-2"
                        @input="fetchTickets"
                    />
                    <button
                        class="btn primary"
                        @click="showNewTicketForm = true"
                    >
                        + New Ticket
                    </button>
                </div>
                <button class="btn secondary" @click="exportCSV">
                    ⬇ Export CSV
                </button>
            </div>
        </div>

        <!-- New Ticket Modal -->
        <div v-if="showNewTicketForm" class="modal-overlay">
            <div class="modal card">
                <h3>Create New Ticket</h3>
                <input
                    v-model="newTicketSubject"
                    placeholder="Subject"
                    class="modal-input"
                />
                <textarea
                    v-model="newTicketBody"
                    placeholder="Body"
                    class="modal-input"
                ></textarea>
                <div class="flex justify-end mt-4">
                    <button
                        class="btn secondary"
                        @click="showNewTicketForm = false"
                    >
                        Cancel
                    </button>
                    <button class="btn primary" @click="createTicket">
                        Create
                    </button>
                </div>
            </div>
        </div>

        <!-- Tickets Table -->
        <div class="overflow-x-auto">
            <table class="tickets-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Category</th>
                        <th>Confidence</th>
                        <th>Note</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="ticket in tickets" :key="ticket.id">
                        <td>{{ ticket.id.slice(0, 8) }}</td>
                        <td>
                            <router-link
                                :to="`/tickets/${ticket.id}`"
                                class="link"
                            >
                                {{ ticket.subject }}
                            </router-link>
                        </td>
                        <td>
                            <span
                                :class="['badge', statusClass(ticket.status)]"
                            >
                                {{ ticket.status }}
                            </span>
                        </td>
                        <td>
                            <span v-if="ticket.category" class="badge blue">
                                {{ ticket.category }}
                            </span>
                            <span v-else class="badge gray">-</span>
                        </td>
                        <td>
                            <span
                                v-if="ticket.confidence"
                                class="tooltip"
                                :title="ticket.explanation || 'No explanation'"
                            >
                                {{ (ticket.confidence * 100).toFixed(0) }}%
                            </span>
                            <span v-else>-</span>
                        </td>
                        <td>
                            <span v-if="ticket.note" class="badge green"
                                >📝</span
                            >
                            <span v-else>-</span>
                        </td>
                        <td>
                            <button
                                class="btn small primary"
                                @click="classifyTicket(ticket.id)"
                            >
                                Classify
                            </button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="flex justify-center">
            <button
                v-if="meta.prev_page_url"
                class="btn secondary mr-2"
                @click="fetchTickets(meta.current_page - 1)"
            >
                ⬅ Prev
            </button>
            <button
                v-if="meta.next_page_url"
                class="btn secondary"
                @click="fetchTickets(meta.current_page + 1)"
            >
                Next ➡
            </button>
        </div>
    </div>
</template>

<script>
import api from "../axios";

export default {
    data() {
        return {
            tickets: [],
            meta: {},
            search: "",
            showNewTicketForm: false,
            newTicketSubject: "",
            newTicketBody: "",
        };
    },
    mounted() {
        this.fetchTickets();
    },
    methods: {
        async fetchTickets(page = 1) {
            const res = await api.get("/tickets", {
                params: { search: this.search, page },
            });
            this.tickets = res.data.data;
            this.meta = {
                current_page: res.data.current_page,
                prev_page_url: res.data.prev_page_url,
                next_page_url: res.data.next_page_url,
            };
        },
        async createTicket() {
            if (!this.newTicketSubject || !this.newTicketBody) return;
            await api.post("/tickets", {
                subject: this.newTicketSubject,
                body: this.newTicketBody,
            });
            this.newTicketSubject = "";
            this.newTicketBody = "";
            this.showNewTicketForm = false;
            this.fetchTickets();
        },
        async classifyTicket(ticketId) {
            await api.post(`/tickets/${ticketId}/classify`);
            alert("Classification queued!");
            this.fetchTickets();
        },
        exportCSV() {
            const headers = [
                "ID",
                "Subject",
                "Body",
                "Status",
                "Category",
                "Note",
                "Confidence",
            ];
            const rows = this.tickets.map((t) => [
                t.id,
                t.subject,
                t.body,
                t.status,
                t.category || "",
                t.note || "",
                t.confidence ?? "",
            ]);

            let csvContent =
                "data:text/csv;charset=utf-8," +
                [headers, ...rows].map((e) => e.join(",")).join("\n");

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", "tickets.csv");
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        },
        statusClass(status) {
            if (status === "open") return "green";
            if (status === "closed") return "red";
            return "yellow";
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

.search-input {
    padding: 0.5rem 1rem;
    border: 1px solid #d0d0d0;
    border-radius: 8px;
    min-width: 220px;
    margin-right: 5px;
}

h3 {
    font-size: 1.2rem;
    color: var(--primary, #3b82f6);
    text-transform: capitalize;
}

.btn {
    border: none;
    border-radius: 8px;
    padding: 0.5rem 1rem;
    cursor: pointer;
    font-weight: 500;
    transition: 0.2s;
}
.btn.primary {
    background: var(--primary, #3b82f6);
    color: white;
}
.btn.secondary {
    background: #e0f2fe;
    color: #0369a1;
}
.btn.small {
    padding: 0.25rem 0.5rem;
    font-size: 0.85rem;
}
.btn:hover {
    opacity: 0.9;
}

.tickets-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0 8px;
}
.tickets-table th {
    text-align: left;
    color: #64748b;
    font-weight: 600;
    padding: 0.75rem;
}
.tickets-table td {
    /* background: white; */
    padding: 0.75rem;
    border-radius: 6px;
    font-size: 0.95rem;
    vertical-align: middle;
}

.badge {
    padding: 0.3rem 0.6rem;
    border-radius: 12px;
    font-size: 0.8rem;
    font-weight: 600;
}
.badge.green {
    background: #d1fae5;
    color: #065f46;
}
.badge.red {
    background: #fee2e2;
    color: #991b1b;
}
.badge.yellow {
    background: #fef9c3;
    color: #854d0e;
}
.badge.blue {
    background: #dbeafe;
    color: #1e3a8a;
}
.badge.gray {
    background: #f3f4f6;
    color: #374151;
}

.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
}
.modal {
    width: 400px;
}
.modal-input {
    width: 90%;
    margin-bottom: 0.8rem;
    padding: 0.5rem 0.8rem;
    border: 1px solid #d0d0d0;
    border-radius: 6px;
}
</style>

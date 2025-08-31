<template>
    <div class="dashboard">
        <div class="flex justify-between items-center">
            <h2 class="page-title">📊 Dashboard</h2>
        </div>

        <!-- Stats Cards -->
        <div class="grid-4">
            <div
                v-for="(count, status) in stats.by_status"
                :key="status"
                class="card stat-card"
            >
                <h3>{{ status }}</h3>
                <p class="stat-value">{{ count }}</p>
            </div>
            <div class="card stat-card">
                <h3>Categories</h3>
                <p class="stat-value">
                    {{ Object.keys(stats.by_category).length }}
                </p>
            </div>
        </div>

        <!-- Charts -->
        <div class="grid-2">
            <!-- Tickets by Category -->
            <div class="card">
                <h3>Tickets by Category</h3>
                <canvas id="categoryChart"></canvas>
            </div>

            <!-- Tickets by Status -->
            <div class="card">
                <h3>Tickets by Status</h3>
                <canvas id="statusChart"></canvas>
            </div>
        </div>
    </div>
</template>

<script>
import api from "../axios";
import { Chart, registerables } from "chart.js";
Chart.register(...registerables);

export default {
    data() {
        return {
            stats: {
                by_status: {},
                by_category: {},
            },
            categoryChart: null,
            statusChart: null,
        };
    },
    async mounted() {
        await this.fetchStats();
        this.renderCharts();
    },
    methods: {
        async fetchStats() {
            const res = await api.get("/stats");
            this.stats = res.data;
        },
        renderCharts() {
            if (this.categoryChart) this.categoryChart.destroy();
            if (this.statusChart) this.statusChart.destroy();

            const ctx1 = document.getElementById("categoryChart");
            this.categoryChart = new Chart(ctx1, {
                type: "doughnut",
                data: {
                    labels: Object.keys(this.stats.by_category),
                    datasets: [
                        {
                            data: Object.values(this.stats.by_category),
                            backgroundColor: [
                                "#3b82f6",
                                "#10b981",
                                "#f59e0b",
                                "#ef4444",
                                "#8b5cf6",
                                "#14b8a6",
                            ],
                            borderWidth: 2,
                            borderColor: "#fff",
                        },
                    ],
                },
                options: {
                    responsive: true,
                    cutout: "70%",
                    plugins: {
                        legend: {
                            position: "bottom",
                            labels: {
                                font: { size: 13 },
                                color: "#334155",
                            },
                        },
                    },
                },
            });

            // Status chart
            const ctx2 = document.getElementById("statusChart");
            this.statusChart = new Chart(ctx2, {
                type: "bar",
                data: {
                    labels: Object.keys(this.stats.by_status),
                    datasets: [
                        {
                            label: "Tickets",
                            data: Object.values(this.stats.by_status),
                            backgroundColor: ["#10b981", "#ef4444", "#3b82f6"],
                            borderRadius: 8,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: { display: false },
                    },
                    scales: {
                        x: {
                            ticks: { color: "#334155", font: { size: 13 } },
                            grid: { display: false },
                        },
                        y: {
                            ticks: { color: "#334155", font: { size: 13 } },
                            grid: { color: "#f1f5f9" },
                        },
                    },
                },
            });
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

.card {
    background: white;
    border-radius: 12px;
    padding: 1.5rem;
    box-shadow: 0 3px 6px rgba(0, 0, 0, 0.08);
    transition: transform 0.2s ease;
}
.card:hover {
    transform: translateY(-3px);
}
h3 {
    font-size: 1.2rem;
    color: var(--primary, #3b82f6);
    text-transform: capitalize;
}
.stat-value {
    font-size: 2rem;
    font-weight: 700;
    margin-top: 0.5rem;
    color: var(--primary, #3b82f6);
}
</style>

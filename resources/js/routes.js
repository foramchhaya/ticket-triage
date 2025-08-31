import TicketsPage from "./pages/TicketsPage.vue";
import TicketDetail from "./pages/TicketDetail.vue";
import DashboardPage from "./pages/DashboardPage.vue";

export default [
    { path: "/tickets", component: TicketsPage },
    { path: "/tickets/:id", component: TicketDetail, props: true },
    { path: "/dashboard", component: DashboardPage },
    { path: "/", redirect: "/tickets" },
];

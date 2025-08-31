<template>
    <div :class="theme">
        <header class="app-header">
            <div class="app-header__logo">
                <h1>Smart Ticket Triage</h1>
            </div>

            <nav class="app-header__nav">
                <router-link
                    to="/tickets"
                    class="app-header__link"
                    :class="{
                        'app-header__link--active': isActive('/tickets'),
                    }"
                    >Tickets</router-link
                >

                <router-link
                    to="/dashboard"
                    class="app-header__link"
                    :class="{
                        'app-header__link--active': isActive('/dashboard'),
                    }"
                    >Dashboard</router-link
                >
            </nav>

            <button class="app-header__theme-btn" @click="toggleTheme">
                {{ theme === "light" ? "🌙 Dark Mode" : "☀️ Light Mode" }}
            </button>
        </header>

        <router-view />
    </div>
</template>

<script>
export default {
    data() {
        return {
            theme: "light", // default theme
        };
    },
    mounted() {
        const savedTheme = localStorage.getItem("theme");
        if (savedTheme) this.theme = savedTheme;
    },
    methods: {
        toggleTheme() {
            this.theme = this.theme === "light" ? "dark" : "light";
            localStorage.setItem("theme", this.theme);
        },
        isActive(path) {
            return this.$route.path.startsWith(path);
        },
    },
};
</script>

<style>
.light {
    --bg-color: #f5f6fa;
    --text-color: #333;
    --card-bg: #ffffff;
}

.dark {
    --bg-color: #1e1e2f;
    --text-color: #eee;
    --card-bg: #2c2c3c;
}

body,
.light,
.dark {
    background-color: var(--bg-color);
    color: var(--text-color);
    font-family: "Segoe UI", sans-serif;
    margin: 0;
    padding: 0;
}

.app-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 2rem;
    background-color: var(--card-bg);
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}

.dark .app-header {
    background-color: var(--bg-color);
    box-shadow: 0 2px 8px rgb(209 203 203 / 10%);
}

.app-header__logo h1 {
    margin: 0;
    font-size: 1.5rem;
    color: #0277bd;
}

.app-header__nav {
    display: flex;
    gap: 1rem;
}

.app-header__link {
    text-decoration: none;
    color: var(--text-color);
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    transition: 0.3s;
}

.app-header__link:hover {
    letter-spacing: 1px;
}

.app-header__link--active {
    color: black;

    background-color: #b2ebf2;
}

.app-header__theme-btn {
    padding: 0.5rem 1rem;
    border: none;
    background-color: #29b6f6;
    color: white;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s;
}

.app-header__theme-btn:hover {
    background-color: #0288d1;
}
</style>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { Head, Link, usePage, useForm, router } from '@inertiajs/vue3'

const page = usePage()
const user = computed(() => page.props.auth?.user)

defineProps({
    canLogin: { type: Boolean, default: true },
    canRegister: { type: Boolean, default: false },
    news: { type: Array, default: () => [] },
    events: { type: Array, default: () => [] },
    galleries: { type: Array, default: () => [] },
})

const selectedNews = ref(null)
const selectedGallery = ref(null)
const showLoginDropdown = ref(false)

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
})

const submitLogin = () => {
    loginForm.post(route('login'), {
        onFinish: () => loginForm.reset('password'),
        onSuccess: () => {
            showLoginDropdown.value = false
        },
    })
}

const formatDate = (dateString) => {
    if (!dateString) return ''
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    })
}

// ==========================================
// AUTO LOGOUT INACTIVITY TIMER (5 MENIT)
// ==========================================
let inactivityTimer = null
const INACTIVITY_LIMIT = 5 * 60 * 1000 // 5 Menit

const resetInactivityTimer = () => {
    if (inactivityTimer) clearTimeout(inactivityTimer)

    if (user.value) {
        inactivityTimer = setTimeout(() => {
            alert('Sesi lu udah habis karena 5 menit nggak ada aktivitas. Silakan login kembali!')
            router.post(route('logout'))
        }, INACTIVITY_LIMIT)
    }
}

onMounted(() => {
    if (user.value) {
        window.addEventListener('mousemove', resetInactivityTimer)
        window.addEventListener('keydown', resetInactivityTimer)
        window.addEventListener('click', resetInactivityTimer)
        window.addEventListener('scroll', resetInactivityTimer)
        resetInactivityTimer()
    }
})

onBeforeUnmount(() => {
    if (inactivityTimer) clearTimeout(inactivityTimer)
    window.removeEventListener('mousemove', resetInactivityTimer)
    window.removeEventListener('keydown', resetInactivityTimer)
    window.removeEventListener('click', resetInactivityTimer)
    window.removeEventListener('scroll', resetInactivityTimer)
})
</script>

<template>
    <Head title="HIMATIKA UUI" />

    <main class="welcome-page">
        <!-- ================= HERO ================= -->
        <section class="hero">
            <!-- Background gedung UUI -->
            <div class="hero-background"></div>
            <div class="hero-overlay"></div>

            <!-- Burgundy diagonal kanan -->
            <div class="burgundy-shape"></div>
            <div class="burgundy-inner-shape"></div>
            <div class="burgundy-bottom-shape"></div>

            <!-- Header -->
            <header class="hero-header">
                <Link :href="route('home')" class="brand">
                    <div class="brand-logos">
                        <img
                            src="/images/logo-uui.png"
                            alt="Logo Universitas Ubudiyah Indonesia"
                            class="logo-uui"
                        />
                        <img
                            src="/images/logo-himatika.png"
                            alt="Logo HIMATIKA"
                            class="logo-himatika"
                        />
                    </div>

                    <div class="brand-name">
                        <span>HIMATIKA</span>
                        <small>INFORMATIKA UUI</small>
                    </div>
                </Link>

                <!-- HEADER RIGHT: SLIDE DOWN LOGIN PANEL -->
                <div class="header-right">
                    <div class="login-wrapper">
                        <button
                            type="button"
                            @click="showLoginDropdown = !showLoginDropdown"
                            class="header-login-btn"
                        >
                            <span>Login</span>
                            <span class="cta-arrow" :class="{ 'rotate-arrow': showLoginDropdown }">▼</span>
                        </button>

                        <!-- PANEL FORM LOGIN SLIDE DOWN -->
                        <transition name="slide-down">
                            <div v-if="showLoginDropdown" class="login-dropdown-panel">
                                <div class="dropdown-header">
                                    <h4>Masuk Akun HUS</h4>
                                    <span class="dropdown-sub">HIMATIKA UUI</span>
                                </div>

                                <!-- Jika user sedang login -->
                                <div v-if="user" class="logged-in-box">
                                    <p class="user-greeting">Halo, <strong>{{ user.name }}</strong>!</p>
                                    <p class="user-role">Role: {{ user.role || 'Mahasiswa' }}</p>
                                    
                                    <Link :href="route('dashboard')" class="dropdown-submit-btn text-center block" style="text-decoration:none; margin-bottom: 8px;">
                                        Ke Dashboard ↗
                                    </Link>

                                    <Link :href="route('logout')" method="post" as="button" class="logout-link-btn">
                                        Logout / Keluar
                                    </Link>
                                </div>

                                <!-- Form Login Utama jika belum login -->
                                <form v-else @submit.prevent="submitLogin" class="dropdown-form">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input
                                            v-model="loginForm.email"
                                            type="email"
                                            required
                                            placeholder="nama@himatika.uui.ac.id"
                                            class="form-input"
                                        />
                                        <span v-if="loginForm.errors.email" class="form-error">
                                            {{ loginForm.errors.email }}
                                        </span>
                                    </div>

                                    <div class="form-group">
                                        <label>Password</label>
                                        <input
                                            v-model="loginForm.password"
                                            type="password"
                                            required
                                            placeholder="••••••••"
                                            class="form-input"
                                        />
                                        <span v-if="loginForm.errors.password" class="form-error">
                                            {{ loginForm.errors.password }}
                                        </span>
                                    </div>

                                    <button
                                        type="submit"
                                        :disabled="loginForm.processing"
                                        class="dropdown-submit-btn"
                                    >
                                        <span v-if="loginForm.processing">Proses...</span>
                                        <span v-else>Masuk Sekarang ↗</span>
                                    </button>
                                </form>
                            </div>
                        </transition>
                    </div>
                </div>
            </header>

            <!-- Hero content -->
            <div class="hero-content">
                <div class="hero-label">
                    <span class="label-line"></span>
                    <span>SELAMAT DATANG DI</span>
                    <span class="label-line"></span>
                </div>

                <h1>
                    HIMATIKA
                    <span class="hero-star">✧</span>
                </h1>

                <div class="hero-subtitle">
                    <span>Bersama Membangun Inovasi</span>
                    <span>di Dunia Teknologi.</span>
                </div>

                <!-- Nilai HIMATIKA -->
                <div class="hero-values">
                    <div class="value-item">
                        <span class="value-symbol">♙</span>
                        <span>Informatika</span>
                    </div>

                    <div class="value-item">
                        <span class="value-symbol">♧</span>
                        <span>Kolaborasi</span>
                    </div>

                    <div class="value-item">
                        <span class="value-symbol">✧</span>
                        <span>Inovasi</span>
                    </div>

                    <div class="value-item">
                        <span class="value-symbol">↗</span>
                        <span>Berkarya</span>
                    </div>
                </div>
            </div>

            <!-- Footer hero -->
            <div class="hero-footer">
                <span>© 2026 HIMATIKA UUI</span>
                <span>INFORMATIKA · KOLABORASI · INOVASI</span>
            </div>

            <div class="hero-decoration">H</div>
        </section>

        <!-- ================= PROFIL ================= -->
        <section id="profil" class="content-section profile-section">
            <div class="section-heading">
                <span class="section-label">WHO WE ARE</span>
                <h2>Profil & Visi Misi</h2>
                <p>Membangun mahasiswa Informatika yang berdaya saing dan berintegritas.</p>
            </div>

            <div class="profile-grid">
                <article class="profile-card">
                    <div class="card-number">01 / VISI</div>
                    <h3>✧ Visi</h3>
                    <p>Menjadi himpunan mahasiswa yang solutif, inovatif, serta unggul dalam bidang teknologi informasi di tingkat nasional maupun internasional.</p>
                </article>

                <article class="profile-card">
                    <div class="card-number">02 / MISI</div>
                    <h3>↗ Misi</h3>
                    <ul>
                        <li>Menyelenggarakan kegiatan pengembangan skill koding dan riset.</li>
                        <li>Mempererat rasa kekeluargaan antar mahasiswa Informatika.</li>
                        <li>Membangun jaringan kemitraan dengan industri TI.</li>
                    </ul>
                </article>
            </div>
        </section>

        <!-- ================= BERITA ================= -->
        <section id="berita" class="content-section news-section">
            <div class="section-heading section-heading-left">
                <span class="section-label">LATEST UPDATES</span>
                <h2>Berita & Informasi</h2>
                <p>Kabar terbaru seputar HIMATIKA dan teknologi.</p>
            </div>

            <div v-if="news.length > 0" class="news-grid">
                <article
                    v-for="item in news"
                    :key="item.id"
                    class="news-card"
                    @click="selectedNews = item"
                >
                    <div class="news-image">
                        <img
                            v-if="item.thumbnail"
                            :src="`/storage/${item.thumbnail}`"
                            :alt="item.title"
                        />
                        <span v-else>HIMATIKA UUI</span>
                    </div>

                    <div class="news-body">
                        <span class="news-category">{{ item.category }}</span>
                        <h3>{{ item.title }}</h3>
                        <p>{{ item.content }}</p>

                        <div class="news-meta">
                            <span>{{ item.author?.name || 'Admin' }}</span>
                            <span>{{ formatDate(item.published_at) }}</span>
                        </div>
                    </div>
                </article>
            </div>

            <div v-else class="empty-state">
                Belum ada berita yang dipublikasikan.
            </div>
        </section>

        <!-- ================= AGENDA ================= -->
        <section id="agenda" class="content-section agenda-section">
            <div class="section-heading section-heading-left">
                <span class="section-label">UPCOMING ACTIVITIES</span>
                <h2>Event & Agenda</h2>
                <p>Jadwal kegiatan dan acara mahasiswa mendatang.</p>
            </div>

            <div v-if="events.length > 0" class="event-grid">
                <article
                    v-for="event in events"
                    :key="event.id"
                    class="event-card"
                >
                    <div class="event-top">
                        <span class="event-status">{{ event.status }}</span>
                        <span class="event-date">{{ formatDate(event.event_date) }}</span>
                    </div>

                    <h3>{{ event.title }}</h3>
                    <p>{{ event.description }}</p>

                    <div class="event-bottom">
                        <span>📍 {{ event.location }}</span>
                        <span class="event-arrow">↗</span>
                    </div>
                </article>
            </div>

            <div v-else class="empty-state">
                Belum ada agenda mendatang.
            </div>
        </section>

        <!-- ================= GALERI ================= -->
        <section id="galeri" class="content-section gallery-section">
            <div class="section-heading section-heading-left">
                <span class="section-label">OUR MEMORIES</span>
                <h2>Dokumentasi Kegiatan</h2>
                <p>Kumpulan momen workshop, lomba, dan pengabdian.</p>
            </div>

            <div v-if="galleries.length > 0" class="gallery-grid">
                <article
                    v-for="gallery in galleries"
                    :key="gallery.id"
                    class="gallery-card"
                    @click="selectedGallery = gallery"
                >
                    <img
                        :src="`/storage/${gallery.image_path}`"
                        :alt="gallery.title"
                    />

                    <div class="gallery-overlay">
                        <span>{{ gallery.activity_name || 'KEGIATAN' }}</span>
                        <h3>{{ gallery.title }}</h3>
                    </div>
                </article>
            </div>

            <div v-else class="empty-state">
                Belum ada foto kegiatan di galeri.
            </div>
        </section>

        <!-- ================= FOOTER ================= -->
        <footer class="site-footer">
            <div class="footer-brand">
                <img src="/images/logo-himatika.png" alt="HIMATIKA" />
                <span>HIMATIKA UUI</span>
            </div>

            <p>© 2026 HIMATIKA UUI. All rights reserved.</p>
            <span class="footer-tagline">BUILT WITH INFORMATICS</span>
        </footer>
    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap');

:root {
    --burgundy: #790d35;
    --burgundy-dark: #4b061e;
    --burgundy-deep: #300313;
    --burgundy-light: #f5dce7;
    --text-dark: #29151f;
    --text-muted: #897680;
}

* { box-sizing: border-box; }
html { scroll-behavior: smooth; }
body { margin: 0; }

.welcome-page {
    font-family: 'Inter', sans-serif;
    color: var(--text-dark);
    background: #fffafc;
}

/* HERO */
.hero {
    position: relative;
    min-height: 100vh;
    min-height: 760px;
    overflow: hidden;
    isolation: isolate;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    padding: 35px 5%;
    color: white;
}

.hero-background {
    position: absolute;
    inset: 0;
    z-index: -5;
    background-image: url('/images/welcome-campus.jpg');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    transform: scale(1.03);
}

.hero-overlay {
    position: absolute;
    inset: 0;
    z-index: -4;
    background: linear-gradient(100deg, rgba(42, 4, 20, .72) 0%, rgba(65, 5, 29, .48) 48%, rgba(42, 4, 20, .25) 100%);
}

.burgundy-shape {
    position: absolute;
    inset: 0;
    z-index: -3;
    pointer-events: none;
    background: rgba(138, 23, 67, .55);
    clip-path: polygon(83% 0, 100% 0, 100% 100%, 62% 100%);
}

.burgundy-inner-shape {
    position: absolute;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    background: rgba(65, 5, 27, .88);
    clip-path: polygon(94% 0, 100% 0, 100% 100%, 78% 100%);
}

.burgundy-bottom-shape {
    position: absolute;
    left: -5%;
    bottom: -1%;
    width: 60%;
    height: 18%;
    z-index: -1;
    background: rgba(121, 13, 53, .45);
    clip-path: polygon(0 0, 100% 45%, 100% 100%, 0 65%);
    pointer-events: none;
}

/* HEADER & SLIDE DOWN */
.hero-header {
    position: relative;
    z-index: 5;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 18px;
    text-decoration: none;
    color: white;
}

.brand-logos { display: flex; align-items: center; gap: 12px; }
.logo-uui { width: 46px; height: 46px; object-fit: contain; }
.logo-himatika { width: 53px; height: 53px; object-fit: contain; }
.brand-name { display: flex; flex-direction: column; gap: 5px; }
.brand-name span { font-size: 21px; font-weight: 800; letter-spacing: 2px; }
.brand-name small { font-size: 9px; letter-spacing: 2px; opacity: .75; }

.header-right { position: relative; display: flex; align-items: center; }
.login-wrapper { position: relative; }

.header-login-btn {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 22px;
    border-radius: 8px;
    background: rgba(148, 27, 75, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.2);
    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    backdrop-filter: blur(8px);
    transition: all 0.25s ease;
}

.header-login-btn:hover {
    background: rgba(170, 40, 92, 0.95);
    border-color: rgba(255, 255, 255, 0.4);
    transform: translateY(-2px);
}

.rotate-arrow { transform: rotate(180deg); }

.login-dropdown-panel {
    position: absolute;
    top: calc(100% + 14px);
    right: 0;
    width: 310px;
    padding: 24px;
    border-radius: 16px;
    background: rgba(48, 3, 19, 0.96);
    border: 1px solid rgba(245, 220, 231, 0.25);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(12px);
    z-index: 100;
}

.dropdown-header { margin-bottom: 16px; padding-bottom: 10px; border-bottom: 1px solid rgba(255, 255, 255, 0.1); }
.dropdown-header h4 { margin: 0; font-size: 16px; font-weight: 800; color: #fff; }
.dropdown-sub { font-size: 10px; letter-spacing: 1px; color: #f5c5d9; }

.logged-in-box { display: flex; flex-direction: column; gap: 6px; color: white; }
.user-greeting { margin: 0; font-size: 13px; }
.user-role { margin: 0 0 10px; font-size: 10px; color: #f5c5d9; letter-spacing: 1px; }

.logout-link-btn {
    width: 100%; padding: 10px; border: 1px solid rgba(255, 123, 156, 0.3);
    border-radius: 8px; background: rgba(217, 37, 80, 0.2); color: #ff7b9c;
    font-family: inherit; font-size: 11px; font-weight: 700; cursor: pointer; transition: background 0.2s;
}

.logout-link-btn:hover { background: rgba(217, 37, 80, 0.4); }

.dropdown-form { display: flex; flex-direction: column; gap: 14px; }
.form-group { display: flex; flex-direction: column; gap: 5px; }
.form-group label { font-size: 10px; font-weight: 700; letter-spacing: 1px; text-transform: uppercase; color: #f5c5d9; }
.form-input {
    width: 100%; padding: 10px 14px; border-radius: 8px; border: 1px solid rgba(245, 220, 231, 0.2);
    background: rgba(255, 255, 255, 0.08); font-family: inherit; font-size: 12px; color: white; outline: none; transition: border-color .2s;
}
.form-input:focus { border-color: #f5c5d9; background: rgba(255, 255, 255, 0.15); }
.form-error { font-size: 10px; color: #ff7b9c; }

.dropdown-submit-btn {
    width: 100%; padding: 12px; margin-top: 4px; border: none; border-radius: 8px;
    background: linear-gradient(110deg, #941b4b, #650b2a); color: white; font-family: inherit;
    font-size: 12px; font-weight: 700; cursor: pointer; transition: transform .2s, background .2s;
}
.dropdown-submit-btn:hover:not(:disabled) { transform: translateY(-2px); background: linear-gradient(110deg, #aa285c, #790d35); }
.dropdown-submit-btn:disabled { opacity: .6; cursor: not-allowed; }

.slide-down-enter-active, .slide-down-leave-active { transition: all 0.25s cubic-bezier(0.16, 1, 0.3, 1); }
.slide-down-enter-from, .slide-down-leave-to { opacity: 0; transform: translateY(-12px); }

/* HERO CONTENT */
.hero-content {
    position: relative; z-index: 2; width: 100%; max-width: 1200px; margin: auto 0;
    padding: 80px 0 60px; animation: heroFade .9s ease both;
}

.hero-label { display: flex; align-items: center; gap: 17px; width: fit-content; color: #f5c5d9; font-size: 11px; font-weight: 700; letter-spacing: 2px; }
.label-line { display: block; width: 45px; height: 1px; background: #d78ba9; }

.hero-content h1 {
    position: relative; width: fit-content; margin: 25px 0 8px; font-size: clamp(65px, 9vw, 145px);
    line-height: .95; font-weight: 900; letter-spacing: -7px; color: #fff7fb; text-shadow: 0 8px 30px rgba(35, 0, 15, .25);
}

.hero-star { position: absolute; right: -55px; top: 0; font-size: 32px; font-weight: 400; color: #f2b6cf; }
.hero-subtitle { display: flex; flex-direction: column; margin-top: 22px; font-family: Georgia, serif; font-size: clamp(25px, 3.4vw, 48px); font-style: italic; font-weight: 700; line-height: 1.15; color: #f7dce8; }

.hero-values { display: flex; flex-wrap: wrap; width: fit-content; margin-top: 55px; border-top: 1px solid rgba(255, 255, 255, .35); padding-top: 20px; }
.value-item { display: flex; flex-direction: column; align-items: center; gap: 12px; min-width: 125px; padding: 0 25px; border-right: 1px solid rgba(255, 255, 255, .35); font-size: 11px; color: rgba(255, 255, 255, .85); }
.value-item:first-child { padding-left: 0; }
.value-item:last-child { border-right: none; }
.value-symbol { display: flex; align-items: center; justify-content: center; width: 46px; height: 46px; border: 1px solid rgba(255, 255, 255, .55); border-radius: 50%; color: #f5c5d9; font-size: 20px; transition: .3s; }

.hero-footer { position: relative; z-index: 2; display: flex; justify-content: space-between; gap: 20px; border-top: 1px solid rgba(255, 255, 255, .2); padding-top: 20px; font-size: 9px; letter-spacing: 1px; color: rgba(255, 255, 255, .65); }
.hero-decoration { position: absolute; right: 7%; bottom: 8%; font-size: 300px; font-weight: 900; line-height: 1; color: rgba(255, 255, 255, .035); pointer-events: none; z-index: -1; }

/* SECTIONS */
.content-section { padding: 100px 7%; }
.profile-section, .agenda-section { background: #fff5f9; }
.news-section, .gallery-section { background: #fff; }
.section-heading { text-align: center; max-width: 650px; margin: 0 auto 55px; }
.section-heading-left { text-align: left; margin-left: 0; }
.section-label { color: #941b4b; font-size: 10px; font-weight: 800; letter-spacing: 3px; }
.section-heading h2 { margin: 15px 0 12px; font-size: clamp(30px, 4vw, 44px); letter-spacing: -1.5px; font-weight: 800; color: #30111f; }
.section-heading p { margin: 0; color: #927e89; font-size: 13px; line-height: 1.8; }

.profile-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 25px; max-width: 1150px; margin: auto; }
.profile-card { padding: 35px; border: 1px solid #f0dce5; border-radius: 18px; background: white; box-shadow: 0 12px 35px rgba(92, 8, 43, .04); transition: .3s; }
.card-number { font-size: 10px; letter-spacing: 2px; color: #b48b9e; font-weight: 700; }
.profile-card h3 { margin: 25px 0 15px; font-size: 23px; color: #941b4b; }
.profile-card p, .profile-card li { font-size: 13px; line-height: 2; color: #78646e; }
.profile-card ul { padding-left: 18px; }

.news-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 25px; }
.news-card { display: flex; flex-direction: column; overflow: hidden; border: 1px solid #f0dce5; border-radius: 16px; background: white; cursor: pointer; transition: .3s; }
.news-image { height: 220px; background: #f5e4ec; display: flex; align-items: center; justify-content: center; overflow: hidden; color: #a87b92; font-size: 12px; }
.news-body { display: flex; flex-direction: column; flex: 1; padding: 25px; }
.news-category { color: #941b4b; font-size: 10px; font-weight: 800; letter-spacing: 1.5px; text-transform: uppercase; }
.news-body h3 { margin: 12px 0; font-size: 19px; line-height: 1.5; color: #351322; }
.news-body p { margin: 0 0 25px; color: #8c7983; font-size: 12px; line-height: 1.9; }
.news-meta { display: flex; justify-content: space-between; gap: 10px; margin-top: auto; padding-top: 18px; border-top: 1px solid #f4e7ed; font-size: 10px; color: #a18b96; }

.event-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
.event-card { padding: 30px; border: 1px solid #efdce5; border-radius: 16px; background: white; transition: .3s; }
.event-top, .event-bottom { display: flex; justify-content: space-between; align-items: center; gap: 15px; }
.event-status { padding: 7px 12px; border-radius: 30px; background: #f8e7ef; color: #941b4b; font-size: 10px; font-weight: 700; }
.event-date { color: #9d8993; font-size: 11px; }
.event-card h3 { margin: 25px 0 10px; color: #351322; font-size: 20px; }
.event-card p { color: #8b7782; font-size: 13px; line-height: 1.8; }
.event-bottom { margin-top: 25px; padding-top: 18px; border-top: 1px solid #f3e5ec; color: #9b8591; font-size: 11px; }
.event-arrow { color: #941b4b; font-size: 20px; }

.gallery-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 18px; }
.gallery-card { position: relative; height: 300px; overflow: hidden; border-radius: 15px; background: #4b061e; cursor: pointer; }
.gallery-overlay { position: absolute; inset: 0; display: flex; flex-direction: column; justify-content: flex-end; padding: 22px; background: linear-gradient(to top, rgba(48, 3, 19, .9), transparent 70%); }
.gallery-overlay span { color: #f0b9d0; font-size: 9px; letter-spacing: 2px; font-weight: 700; }
.gallery-overlay h3 { margin: 8px 0 0; color: white; font-size: 15px; }

.empty-state { padding: 45px; border: 1px dashed #e6c8d7; border-radius: 15px; color: #a38b97; text-align: center; font-size: 13px; }

.site-footer { display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 20px; padding: 25px 7%; background: #4b061e; color: rgba(255, 255, 255, .65); font-size: 10px; }
.footer-brand { display: flex; align-items: center; gap: 10px; color: white; font-size: 12px; font-weight: 800; letter-spacing: 1px; }
.footer-brand img { width: 35px; height: 35px; object-fit: contain; }

@keyframes heroFade { from { opacity: 0; transform: translateY(25px); } to { opacity: 1; transform: translateY(0); } }

@media (max-width: 768px) {
    .profile-grid, .event-grid, .news-grid, .gallery-grid { grid-template-columns: 1fr; }
}
</style>
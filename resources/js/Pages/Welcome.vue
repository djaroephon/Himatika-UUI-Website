
<script setup>
import { ref, computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'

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

const formatDate = (dateString) => {
    if (!dateString) return ''
    return new Date(dateString).toLocaleDateString('id-ID', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    })
}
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
                <Link :href="route('landing')" class="brand">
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

                <div class="header-right">
                    <span class="header-status">
                        <span class="status-dot"></span>
                        INFORMATICS COMMUNITY
                    </span>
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

                <!-- Hanya satu tombol -->
                <div class="hero-actions">
                    <Link
                        v-if="canLogin && !user"
                        :href="route('login')"
                        class="login-cta"
                    >
                        <span>Login</span>
                        <span class="cta-arrow">↗</span>
                    </Link>

                    <Link
                        v-else-if="user"
                        :href="route('dashboard')"
                        class="login-cta"
                    >
                        <span>Dashboard</span>
                        <span class="cta-arrow">↗</span>
                    </Link>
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
                <p>
                    Membangun mahasiswa Informatika yang berdaya saing
                    dan berintegritas.
                </p>
            </div>

            <div class="profile-grid">
                <article class="profile-card">
                    <div class="card-number">01 / VISI</div>
                    <h3>✧ Visi</h3>
                    <p>
                        Menjadi himpunan mahasiswa yang solutif, inovatif,
                        serta unggul dalam bidang teknologi informasi
                        di tingkat nasional maupun internasional.
                    </p>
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

        <!-- ================= MODAL BERITA ================= -->
        <div
            v-if="selectedNews"
            class="modal-backdrop"
            @click.self="selectedNews = null"
        >
            <div class="news-modal">
                <button
                    class="modal-close"
                    @click="selectedNews = null"
                >
                    ×
                </button>

                <img
                    v-if="selectedNews.thumbnail"
                    :src="`/storage/${selectedNews.thumbnail}`"
                    class="modal-image"
                />

                <div class="modal-body">
                    <span class="news-category">{{ selectedNews.category }}</span>

                    <h2>{{ selectedNews.title }}</h2>

                    <div class="modal-meta">
                        {{ selectedNews.author?.name || 'Admin' }}
                        ·
                        {{ formatDate(selectedNews.published_at) }}
                    </div>

                    <p>{{ selectedNews.content }}</p>
                </div>
            </div>
        </div>

        <!-- ================= MODAL GALERI ================= -->
        <div
            v-if="selectedGallery"
            class="modal-backdrop gallery-modal-backdrop"
            @click="selectedGallery = null"
        >
            <div class="gallery-modal" @click.stop>
                <button
                    class="modal-close"
                    @click="selectedGallery = null"
                >
                    ×
                </button>

                <img
                    :src="`/storage/${selectedGallery.image_path}`"
                    :alt="selectedGallery.title"
                />

                <div class="gallery-modal-caption">
                    <span>{{ selectedGallery.activity_name || 'Dokumentasi' }}</span>
                    <h3>{{ selectedGallery.title }}</h3>
                    <small>{{ formatDate(selectedGallery.created_at) }}</small>
                </div>
            </div>
        </div>
    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');
:root {
    --burgundy: #790d35;
    --burgundy-dark: #4b061e;
    --burgundy-deep: #300313;
    --burgundy-light: #f5dce7;
    --text-dark: #29151f;
    --text-muted: #897680;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
}

.welcome-page {
    font-family: 'Inter', sans-serif;
    color: var(--text-dark);
    background: #fffafc;
}

/* ================= HERO ================= */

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

    /* GANTI FOTO GEDUNG UUI NANTI DI SINI */
    background-image: url('/images/welcome-campus.jpg');

    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;
    transform: scale(1.03);
}

/* Overlay foto */
.hero-overlay {
    position: absolute;
    inset: 0;
    z-index: -4;
    background:
        linear-gradient(
            100deg,
            rgba(42, 4, 20, .72) 0%,
            rgba(65, 5, 29, .48) 48%,
            rgba(42, 4, 20, .25) 100%
        );
}

/* Burgundy transparan kanan */
.burgundy-shape {
    position: absolute;
    inset: 0;
    z-index: -3;
    pointer-events: none;
    background: rgba(138, 23, 67, .55);
    clip-path: polygon(
        83% 0,
        100% 0,
        100% 100%,
        62% 100%
    );
}

/* Burgundy gelap kanan */
.burgundy-inner-shape {
    position: absolute;
    inset: 0;
    z-index: -2;
    pointer-events: none;
    background: rgba(65, 5, 27, .88);
    clip-path: polygon(
        94% 0,
        100% 0,
        100% 100%,
        78% 100%
    );
}

/* Burgundy dekorasi bawah */
.burgundy-bottom-shape {
    position: absolute;
    left: -5%;
    bottom: -1%;
    width: 60%;
    height: 18%;
    z-index: -1;
    background: rgba(121, 13, 53, .45);
    clip-path: polygon(
        0 0,
        100% 45%,
        100% 100%,
        0 65%
    );
    pointer-events: none;
}

/* ================= HEADER ================= */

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

.brand-logos {
    display: flex;
    align-items: center;
    gap: 12px;
}

.logo-uui {
    width: 46px;
    height: 46px;
    object-fit: contain;
}

.logo-himatika {
    width: 53px;
    height: 53px;
    object-fit: contain;
}

.brand-name {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.brand-name span {
    font-size: 21px;
    font-weight: 800;
    letter-spacing: 2px;
}

.brand-name small {
    font-size: 9px;
    letter-spacing: 2px;
    opacity: .75;
}

.header-status {
    display: flex;
    align-items: center;
    gap: 9px;
    font-size: 9px;
    font-weight: 600;
    letter-spacing: 2px;
    color: rgba(255, 255, 255, .75);
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #e9a8c4;
    box-shadow: 0 0 12px #e9a8c4;
}

/* ================= HERO CONTENT ================= */

.hero-content {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 1200px;
    margin: auto 0;
    padding: 80px 0 60px;
    animation: heroFade .9s ease both;
}

.hero-label {
    display: flex;
    align-items: center;
    gap: 17px;
    width: fit-content;
    color: #f5c5d9;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 2px;
}

.label-line {
    display: block;
    width: 45px;
    height: 1px;
    background: #d78ba9;
}

.hero-content h1 {
    position: relative;
    width: fit-content;
    margin: 25px 0 8px;
    font-size: clamp(65px, 9vw, 145px);
    line-height: .95;
    font-weight: 900;
    letter-spacing: -7px;
    color: #fff7fb;
    text-shadow: 0 8px 30px rgba(35, 0, 15, .25);
}

.hero-star {
    position: absolute;
    right: -55px;
    top: 0;
    font-size: 32px;
    font-weight: 400;
    color: #f2b6cf;
    animation: starFloat 4s ease-in-out infinite;
}

.hero-subtitle {
    display: flex;
    flex-direction: column;
    margin-top: 22px;
    font-family: Georgia, serif;
    font-size: clamp(25px, 3.4vw, 48px);
    font-style: italic;
    font-weight: 700;
    line-height: 1.15;
    color: #f7dce8;
}

.hero-description {
    max-width: 490px;
    margin-top: 24px;
    font-size: 14px;
    line-height: 1.9;
    color: rgba(255, 255, 255, .83);
}

/* LOGIN BUTTON */
.hero-actions {
    display: flex;
    margin-top: 35px;
}

.login-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 45px;
    min-width: 155px;
    padding: 16px 20px;
    border-radius: 10px;
    background: linear-gradient(110deg, #941b4b, #650b2a);
    border: 1px solid rgba(255, 255, 255, .15);
    color: white;
    text-decoration: none;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 12px 30px rgba(40, 0, 18, .25);
    transition: .25s ease;
}

.login-cta:hover {
    transform: translateY(-4px);
    box-shadow: 0 18px 35px rgba(40, 0, 18, .35);
    background: linear-gradient(110deg, #aa285c, #790d35);
}

.cta-arrow {
    font-size: 20px;
    transition: transform .25s;
}

.login-cta:hover .cta-arrow {
    transform: translate(3px, -3px);
}

/* VALUES */
.hero-values {
    display: flex;
    flex-wrap: wrap;
    width: fit-content;
    margin-top: 55px;
    border-top: 1px solid rgba(255, 255, 255, .35);
    padding-top: 20px;
}

.value-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;
    min-width: 125px;
    padding: 0 25px;
    border-right: 1px solid rgba(255, 255, 255, .35);
    font-size: 11px;
    color: rgba(255, 255, 255, .85);
}

.value-item:first-child {
    padding-left: 0;
}

.value-item:last-child {
    border-right: none;
}

.value-symbol {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 46px;
    height: 46px;
    border: 1px solid rgba(255, 255, 255, .55);
    border-radius: 50%;
    color: #f5c5d9;
    font-size: 20px;
    transition: .3s;
}

.value-item:hover .value-symbol {
    background: rgba(121, 13, 53, .6);
    transform: translateY(-4px);
}

/* HERO FOOTER */
.hero-footer {
    position: relative;
    z-index: 2;
    display: flex;
    justify-content: space-between;
    gap: 20px;
    border-top: 1px solid rgba(255, 255, 255, .2);
    padding-top: 20px;
    font-size: 9px;
    letter-spacing: 1px;
    color: rgba(255, 255, 255, .65);
}

.hero-decoration {
    position: absolute;
    right: 7%;
    bottom: 8%;
    font-size: 300px;
    font-weight: 900;
    line-height: 1;
    color: rgba(255, 255, 255, .035);
    pointer-events: none;
    z-index: -1;
}

/* ================= CONTENT ================= */

.content-section {
    padding: 100px 7%;
}

.profile-section,
.agenda-section {
    background: #fff5f9;
}

.news-section,
.gallery-section {
    background: #fff;
}

.section-heading {
    text-align: center;
    max-width: 650px;
    margin: 0 auto 55px;
}

.section-heading-left {
    text-align: left;
    margin-left: 0;
}

.section-label {
    color: #941b4b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 3px;
}

.section-heading h2 {
    margin: 15px 0 12px;
    font-size: clamp(30px, 4vw, 44px);
    letter-spacing: -1.5px;
    font-weight: 800;
    color: #30111f;
}

.section-heading p {
    margin: 0;
    color: #927e89;
    font-size: 13px;
    line-height: 1.8;
}

/* PROFILE */
.profile-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 25px;
    max-width: 1150px;
    margin: auto;
}

.profile-card {
    padding: 35px;
    border: 1px solid #f0dce5;
    border-radius: 18px;
    background: white;
    box-shadow: 0 12px 35px rgba(92, 8, 43, .04);
    transition: .3s;
}

.profile-card:hover {
    transform: translateY(-5px);
    border-color: #d7a0b8;
}

.card-number {
    font-size: 10px;
    letter-spacing: 2px;
    color: #b48b9e;
    font-weight: 700;
}

.profile-card h3 {
    margin: 25px 0 15px;
    font-size: 23px;
    color: #941b4b;
}

.profile-card p,
.profile-card li {
    font-size: 13px;
    line-height: 2;
    color: #78646e;
}

.profile-card ul {
    padding-left: 18px;
}

/* NEWS */
.news-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 25px;
}

.news-card {
    display: flex;
    flex-direction: column;
    overflow: hidden;
    border: 1px solid #f0dce5;
    border-radius: 16px;
    background: white;
    cursor: pointer;
    transition: .3s;
}

.news-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 18px 40px rgba(92, 8, 43, .09);
}

.news-image {
    height: 220px;
    background: #f5e4ec;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    color: #a87b92;
    font-size: 12px;
}

.news-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.news-card:hover .news-image img {
    transform: scale(1.06);
}

.news-body {
    display: flex;
    flex-direction: column;
    flex: 1;
    padding: 25px;
}

.news-category {
    color: #941b4b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
    text-transform: uppercase;
}

.news-body h3 {
    margin: 12px 0;
    font-size: 19px;
    line-height: 1.5;
    color: #351322;
}

.news-body p {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
    margin: 0 0 25px;
    color: #8c7983;
    font-size: 12px;
    line-height: 1.9;
}

.news-meta {
    display: flex;
    justify-content: space-between;
    gap: 10px;
    margin-top: auto;
    padding-top: 18px;
    border-top: 1px solid #f4e7ed;
    font-size: 10px;
    color: #a18b96;
}

/* EVENT */
.event-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 20px;
}

.event-card {
    padding: 30px;
    border: 1px solid #efdce5;
    border-radius: 16px;
    background: white;
    transition: .3s;
}

.event-card:hover {
    border-color: #d4a0b7;
    transform: translateY(-4px);
}

.event-top,
.event-bottom {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
}

.event-status {
    padding: 7px 12px;
    border-radius: 30px;
    background: #f8e7ef;
    color: #941b4b;
    font-size: 10px;
    font-weight: 700;
}

.event-date {
    color: #9d8993;
    font-size: 11px;
}

.event-card h3 {
    margin: 25px 0 10px;
    color: #351322;
    font-size: 20px;
}

.event-card p {
    color: #8b7782;
    font-size: 13px;
    line-height: 1.8;
}

.event-bottom {
    margin-top: 25px;
    padding-top: 18px;
    border-top: 1px solid #f3e5ec;
    color: #9b8591;
    font-size: 11px;
}

.event-arrow {
    color: #941b4b;
    font-size: 20px;
}

/* GALLERY */
.gallery-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
}

.gallery-card {
    position: relative;
    height: 300px;
    overflow: hidden;
    border-radius: 15px;
    background: #4b061e;
    cursor: pointer;
}

.gallery-card img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.gallery-card:hover img {
    transform: scale(1.08);
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
    padding: 22px;
    background: linear-gradient(
        to top,
        rgba(48, 3, 19, .9),
        transparent 70%
    );
}

.gallery-overlay span {
    color: #f0b9d0;
    font-size: 9px;
    letter-spacing: 2px;
    font-weight: 700;
}

.gallery-overlay h3 {
    margin: 8px 0 0;
    color: white;
    font-size: 15px;
}

/* EMPTY */
.empty-state {
    padding: 45px;
    border: 1px dashed #e6c8d7;
    border-radius: 15px;
    color: #a38b97;
    text-align: center;
    font-size: 13px;
}

/* FOOTER */
.site-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    padding: 25px 7%;
    background: #4b061e;
    color: rgba(255, 255, 255, .65);
    font-size: 10px;
}

.footer-brand {
    display: flex;
    align-items: center;
    gap: 10px;
    color: white;
    font-size: 12px;
    font-weight: 800;
    letter-spacing: 1px;
}

.footer-brand img {
    width: 35px;
    height: 35px;
    object-fit: contain;
}

.site-footer p {
    margin: 0;
}

.footer-tagline {
    letter-spacing: 2px;
}

/* MODAL */
.modal-backdrop {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    background: rgba(30, 3, 15, .8);
    backdrop-filter: blur(8px);
}

.news-modal {
    position: relative;
    width: 100%;
    max-width: 850px;
    max-height: 90vh;
    overflow: auto;
    border-radius: 20px;
    background: white;
    animation: modalFade .3s ease;
}

.modal-close {
    position: absolute;
    top: 15px;
    right: 15px;
    z-index: 5;
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 50%;
    background: rgba(48, 3, 19, .75);
    color: white;
    font-size: 25px;
    cursor: pointer;
}

.modal-image {
    width: 100%;
    max-height: 350px;
    object-fit: cover;
}

.modal-body {
    padding: 35px;
}

.modal-body h2 {
    margin: 15px 0;
    color: #351322;
    font-size: 28px;
}

.modal-meta {
    margin-bottom: 25px;
    padding-bottom: 20px;
    border-bottom: 1px solid #f0dce5;
    color: #9b8591;
    font-size: 12px;
}

.modal-body p {
    color: #725e69;
    line-height: 2;
    font-size: 14px;
    white-space: pre-line;
}

.gallery-modal {
    position: relative;
    max-width: 1000px;
    width: 100%;
    text-align: center;
    animation: modalFade .3s ease;
}

.gallery-modal > img {
    max-width: 100%;
    max-height: 75vh;
    border-radius: 12px;
    object-fit: contain;
}

.gallery-modal-caption {
    display: inline-block;
    margin-top: 20px;
    padding: 20px 35px;
    border-radius: 15px;
    background: rgba(75, 6, 30, .92);
    color: white;
}

.gallery-modal-caption span {
    color: #f0b9d0;
    font-size: 10px;
    letter-spacing: 2px;
}

.gallery-modal-caption h3 {
    margin: 10px 0;
}

.gallery-modal-caption small {
    color: rgba(255, 255, 255, .6);
}

/* ANIMATION */
@keyframes heroFade {
    from {
        opacity: 0;
        transform: translateY(25px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes starFloat {
    0%, 100% {
        transform: translateY(0) rotate(0);
    }
    50% {
        transform: translateY(-10px) rotate(15deg);
    }
}

@keyframes modalFade {
    from {
        opacity: 0;
        transform: translateY(15px) scale(.98);
    }
    to {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
}

/* ================= RESPONSIVE ================= */

@media (max-width: 1024px) {
    .hero {
        padding: 30px 5%;
    }

    .hero-content h1 {
        font-size: 90px;
    }

    .gallery-grid {
        grid-template-columns: repeat(3, 1fr);
    }

    .burgundy-shape {
        clip-path: polygon(90% 0, 100% 0, 100% 100%, 70% 100%);
    }
}

@media (max-width: 768px) {
    .hero {
        min-height: 100vh;
        min-height: 720px;
        padding: 25px 6%;
    }

    .header-status {
        display: none;
    }

    .brand {
        gap: 12px;
    }

    .logo-uui {
        width: 35px;
        height: 35px;
    }

    .logo-himatika {
        width: 42px;
        height: 42px;
    }

    .brand-logos {
        gap: 7px;
    }

    .brand-name span {
        font-size: 17px;
    }

    .brand-name small {
        font-size: 8px;
    }

    .hero-content {
        padding: 70px 0;
    }

    .hero-content h1 {
        font-size: clamp(55px, 13vw, 85px);
        letter-spacing: -4px;
    }

    .hero-star {
        right: -30px;
        font-size: 22px;
    }

    .hero-subtitle {
        font-size: clamp(24px, 6vw, 38px);
    }

    .hero-description {
        max-width: 90%;
        font-size: 12px;
    }

    .hero-values {
        margin-top: 40px;
        width: 100%;
        justify-content: space-between;
    }

    .value-item {
        min-width: 0;
        padding: 0 12px;
        font-size: 9px;
    }

    .value-item:first-child {
        padding-left: 0;
    }

    .value-symbol {
        width: 38px;
        height: 38px;
    }

    .hero-footer {
        font-size: 8px;
    }

    .hero-footer span:last-child {
        display: none;
    }

    .burgundy-shape {
        clip-path: polygon(92% 0, 100% 0, 100% 100%, 70% 100%);
    }

    .burgundy-inner-shape {
        clip-path: polygon(97% 0, 100% 0, 100% 100%, 86% 100%);
    }

    .content-section {
        padding: 70px 6%;
    }

    .profile-grid,
    .event-grid {
        grid-template-columns: 1fr;
    }

    .news-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .gallery-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .gallery-card {
        height: 250px;
    }

    .site-footer {
        flex-direction: column;
        text-align: center;
    }
}

@media (max-width: 480px) {
    .hero {
        min-height: 760px;
    }

    .hero-content h1 {
        font-size: 58px;
    }

    .hero-label {
        font-size: 9px;
        gap: 10px;
    }

    .label-line {
        width: 25px;
    }

    .hero-values {
        gap: 12px;
    }

    .value-item {
        border-right: none;
        padding: 0;
    }

    .value-item span:last-child {
        font-size: 8px;
    }

    .news-grid,
    .gallery-grid {
        grid-template-columns: 1fr;
    }

    .gallery-card {
        height: 280px;
    }

    .profile-card {
        padding: 25px;
    }

    .modal-body {
        padding: 25px;
    }

    .modal-body h2 {
        font-size: 22px;
    }
}
</style>

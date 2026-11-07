
<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'

const page = usePage()

const showPassword = ref(false)
const showLogin = ref(false)

const form = useForm({
    email: '',
    password: '',
    remember: false,
})

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    })
}

const openLogin = () => {
    showLogin.value = true
}

const closeLogin = () => {
    if (!form.processing) {
        showLogin.value = false
        showPassword.value = false
    }
}
</script>

<template>
    <Head title="HIMATIKA UUI" />

    <main class="landing-page">

        <!-- ================= BACKGROUND ================= -->
        <div class="campus-background"></div>
        <div class="campus-overlay"></div>

        <!-- ================= BURGUNDY SHAPES ================= -->
        <div class="burgundy-shape"></div>
        <div class="burgundy-inner-shape"></div>
        <div class="burgundy-bottom-shape"></div>

        <!-- ================= DECORATIONS ================= -->
        <div class="decor decor-top">✧</div>
        <div class="decor decor-left">✦</div>
        <div class="decor decor-right">✧</div>

        <!-- ================= HEADER ================= -->
        <header class="landing-header">

            <div class="brand">
                <div class="brand-logos">
                    <img
                        src="/images/logo-uui.png"
                        alt="Logo UUI"
                        class="logo-uui"
                    />

                    <img
                        src="/images/logo-himatika.png"
                        alt="Logo HIMATIKA"
                        class="logo-himatika"
                    />
                </div>

                <div class="brand-text">
                    <h3>HIMATIKA</h3>
                    <p>INFORMATIKA UUI</p>
                </div>
            </div>

            <div class="header-status">
                <span class="status-dot"></span>
                <span>INFORMATICS COMMUNITY</span>
            </div>

        </header>

        <!-- ================= HERO ================= -->
        <section class="hero-content">

            <div class="hero-copy">

                <div class="welcome-line">
                    <span>SELAMAT DATANG DI</span>
                    <div></div>
                </div>

                <h1>
                    HIMATIKA
                    <span class="hero-star">✧</span>
                </h1>

                <h2>
                    Bersama Membangun Inovasi
                    <br />
                    <span>di Dunia Teknologi.</span>
                </h2>

                <div class="star-divider">
                    <span></span>
                    ✦
                    <span></span>
                </div>

                <!-- LOGIN CTA -->
                <button
                    class="login-cta"
                    @click="openLogin"
                >
                    <span>Login Anggota</span>

                    <span class="cta-icon">
                        <svg viewBox="0 0 24 24" fill="none">
                            <path
                                d="M5 12h14m-6-6 6 6-6 6"
                                stroke="currentColor"
                                stroke-width="1.8"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                            />
                        </svg>
                    </span>
                </button>

            </div>

            <!-- ================= VALUES ================= -->
            <div class="values">

                <div class="value-item">
                    <div class="value-icon">♙</div>
                    <span>Informatika</span>
                </div>

                <div class="value-item">
                    <div class="value-icon">♧</div>
                    <span>Kolaborasi</span>
                </div>

                <div class="value-item">
                    <div class="value-icon">✧</div>
                    <span>Inovasi</span>
                </div>

                <div class="value-item">
                    <div class="value-icon">↗</div>
                    <span>Berkarya</span>
                </div>

            </div>

        </section>

        <!-- ================= FOOTER ================= -->
        <footer class="landing-footer">
            <span>© 2026 HIMATIKA UUI</span>

            <div class="footer-line"></div>

            <span>INFORMATICS · COLLABORATION · INNOVATION</span>
        </footer>

        <!-- ================= LOGIN OVERLAY ================= -->
        <Transition name="login-overlay">

            <div
                v-if="showLogin"
                class="login-overlay"
                @click.self="closeLogin"
            >

                <!-- BACKDROP -->
                <div class="login-backdrop"></div>

                <!-- CLOSE BUTTON -->
                <button
                    class="close-login"
                    type="button"
                    @click="closeLogin"
                    aria-label="Tutup login"
                >
                    <svg viewBox="0 0 24 24" fill="none">
                        <path
                            d="M6 6l12 12M18 6L6 18"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                        />
                    </svg>
                </button>

                <!-- LOGIN CARD -->
                <section class="login-card">

                    <!-- CARD LOGO -->
                    <div class="card-brand">
                        <div class="card-logo-wrapper">
                            <img
                                src="/images/logo-himatika.png"
                                alt="Logo HIMATIKA"
                            />
                        </div>

                        <h2>HIMATIKA</h2>
                        <p>Himpunan Mahasiswa Informatika</p>
                    </div>

                    <!-- HEADING -->
                    <div class="card-heading">
                        <span class="card-eyebrow">MEMBER ACCESS</span>
                        <h3>Login Anggota</h3>
                        <p>Selamat datang kembali di HIMATIKA.</p>
                    </div>

                    <!-- FORM -->
                    <form @submit.prevent="submit">

                        <!-- EMAIL / NIM -->
                        <label class="field-label">
                            NIM / Email
                        </label>

                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                />
                                <circle
                                    cx="12"
                                    cy="7"
                                    r="4"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                            </svg>

                            <input
                                v-model="form.email"
                                type="text"
                                placeholder="Masukkan NIM atau email"
                                autocomplete="username"
                                required
                            />
                        </div>

                        <div
                            v-if="form.errors.email"
                            class="error-message"
                        >
                            {{ form.errors.email }}
                        </div>

                        <!-- PASSWORD -->
                        <label class="field-label">
                            Password
                        </label>

                        <div class="input-wrapper">
                            <svg viewBox="0 0 24 24" fill="none">
                                <rect
                                    x="4"
                                    y="10"
                                    width="16"
                                    height="11"
                                    rx="2"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                                <path
                                    d="M8 10V7a4 4 0 0 1 8 0v3"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                />
                            </svg>

                            <input
                                v-model="form.password"
                                :type="showPassword ? 'text' : 'password'"
                                placeholder="Masukkan password"
                                autocomplete="current-password"
                                required
                            />

                            <button
                                type="button"
                                class="password-toggle"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                            >
                                <svg viewBox="0 0 24 24" fill="none">
                                    <path
                                        d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />
                                    <circle
                                        cx="12"
                                        cy="12"
                                        r="3"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />
                                    <path
                                        v-if="!showPassword"
                                        d="M3 3l18 18"
                                        stroke="currentColor"
                                        stroke-width="1.7"
                                    />
                                </svg>
                            </button>
                        </div>

                        <div
                            v-if="form.errors.password"
                            class="error-message"
                        >
                            {{ form.errors.password }}
                        </div>

                        <!-- OPTIONS -->
                        <div class="form-options">

                            <label class="remember">
                                <input
                                    v-model="form.remember"
                                    type="checkbox"
                                />

                                <span>Ingat saya</span>
                            </label>

                            <Link
                                v-if="page.props.canResetPassword"
                                :href="route('password.request')"
                                class="forgot-link"
                            >
                                Lupa password?
                            </Link>

                        </div>

                        <!-- SUBMIT -->
                        <button
                            type="submit"
                            class="login-button"
                            :disabled="form.processing"
                        >

                            <span>
                                {{ form.processing ? 'Memproses...' : 'Masuk' }}
                            </span>

                            <svg viewBox="0 0 24 24" fill="none">
                                <path
                                    d="M5 12h14m-6-6 6 6-6 6"
                                    stroke="currentColor"
                                    stroke-width="1.8"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>

                        </button>

                    </form>

                    <!-- CARD FOOTER -->
                    <div class="card-footer">
                        <span class="card-footer-dot"></span>
                        HIMATIKA UUI · MEMBER PORTAL
                    </div>

                </section>

            </div>

        </Transition>

    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,600;1,700&display=swap');

* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    padding: 0;
    min-height: 100%;
}

body {
    font-family: 'Inter', sans-serif;
}

/* =========================================
   LANDING PAGE
========================================= */

.landing-page {
    --burgundy: #790d35;
    --burgundy-dark: #4b061e;
    --burgundy-deep: #300313;
    --pink: #f5dce7;

    position: relative;
    min-height: 100vh;
    min-height: 100svh;
    display: flex;
    flex-direction: column;
    justify-content: space-between;

    overflow: hidden;
    isolation: isolate;

    color: white;
    font-family: 'Inter', sans-serif;
    background: #4b061e;
}

/* =========================================
   CAMPUS BACKGROUND
========================================= */

.campus-background {
    position: absolute;
    inset: 0;
    z-index: -6;

    /*
       NANTI FOTO GEDUNG UUI:
       public/images/login-campus.jpg
    */

    background-image: url('/images/login-campus.jpg');
    background-position: center;
    background-size: cover;
    background-repeat: no-repeat;

    transform: scale(1.03);
    animation: campusZoom 20s ease-in-out infinite alternate;
}

.campus-overlay {
    position: absolute;
    inset: 0;
    z-index: -5;

    background:
        linear-gradient(
            90deg,
            rgba(45, 3, 19, .72) 0%,
            rgba(65, 5, 29, .52) 48%,
            rgba(42, 4, 20, .38) 100%
        ),
        linear-gradient(
            0deg,
            rgba(35, 2, 15, .60),
            transparent 60%
        );
}

/* =========================================
   BURGUNDY DIAGONAL
========================================= */

.burgundy-shape {
    position: absolute;
    inset: 0;
    z-index: -4;
    pointer-events: none;

    background: linear-gradient(
        135deg,
        rgba(138, 23, 67, .52),
        rgba(80, 7, 33, .66)
    );

    clip-path: polygon(
        83% 0,
        100% 0,
        100% 100%,
        62% 100%
    );
}

.burgundy-inner-shape {
    position: absolute;
    inset: 0;
    z-index: -3;
    pointer-events: none;

    background: rgba(55, 4, 24, .78);

    clip-path: polygon(
        94% 0,
        100% 0,
        100% 100%,
        78% 100%
    );
}

.burgundy-bottom-shape {
    position: absolute;
    left: -5%;
    bottom: -1%;
    width: 60%;
    height: 18%;
    z-index: -2;
    pointer-events: none;

    background: rgba(121, 13, 53, .32);

    clip-path: polygon(
        0 0,
        100% 45%,
        100% 100%,
        0 65%
    );
}

/* =========================================
   HEADER
========================================= */

.landing-header {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 20px;
    padding: 32px 6%;
}

.brand {
    display: flex;
    align-items: center;
    gap: 15px;
}

.brand-logos {
    display: flex;
    align-items: center;
    gap: 10px;
}

.logo-uui {
    width: 48px;
    height: 48px;
    object-fit: contain;
}

.logo-himatika {
    width: 55px;
    height: 55px;
    object-fit: contain;
}

.brand-text {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.brand-text h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 900;
    letter-spacing: 2px;
}

.brand-text p {
    margin: 0;
    font-size: 9px;
    font-weight: 500;
    letter-spacing: 2px;
    color: rgba(255, 255, 255, .72);
}

.header-status {
    display: flex;
    align-items: center;
    gap: 10px;

    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    color: rgba(255, 255, 255, .78);
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;

    background: #f0b8d0;
    box-shadow: 0 0 12px #f0b8d0;

    animation: statusPulse 2s ease infinite;
}

/* =========================================
   HERO CONTENT
========================================= */

.hero-content {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 1450px;

    margin: auto;
    padding: 50px 8% 65px;

    display: flex;
    flex-direction: column;
    justify-content: center;
}

.hero-copy {
    max-width: 800px;
    animation: heroReveal 1s ease both;
}

/* WELCOME LABEL */

.welcome-line {
    display: flex;
    align-items: center;
    gap: 18px;
}

.welcome-line span {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 3px;
    color: #f3c3d8;
}

.welcome-line div {
    width: 70px;
    height: 1px;
    background: #d68ba9;
}

/* MAIN TITLE */

.hero-copy h1 {
    position: relative;
    width: fit-content;

    margin: 25px 0 15px;

    font-family: 'Inter', sans-serif;
    font-size: clamp(75px, 10vw, 145px);
    font-weight: 900;
    line-height: .92;
    letter-spacing: -8px;

    color: #fff8fb;

    text-shadow: 0 10px 40px rgba(30, 0, 12, .25);
}

.hero-star {
    position: absolute;
    right: -50px;
    top: -5px;

    font-size: 35px;
    font-weight: 400;
    color: #f0b8d0;

    animation: starFloat 4s ease-in-out infinite;
}

/* SUBTITLE */

.hero-copy h2 {
    margin: 25px 0 0;

    font-family: 'Inter', sans-serif;
    font-size: clamp(25px, 3.5vw, 46px);
    font-weight: 700;
    line-height: 1.3;

    color: rgba(255, 255, 255, .94);
}

.hero-copy h2 span {
    font-family: 'Playfair Display', serif;
    font-style: italic;
    font-weight: 600;
    color: #f4c7db;
}

/* DIVIDER */

.star-divider {
    display: flex;
    align-items: center;
    gap: 15px;

    width: 180px;
    margin-top: 28px;

    color: #f0b8d0;
    font-size: 20px;
}

.star-divider span {
    flex: 1;
    height: 1px;
    background: rgba(240, 184, 208, .55);
}

/* =========================================
   LOGIN CTA
========================================= */

.login-cta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 35px;

    width: 210px;
    height: 58px;

    margin-top: 35px;
    padding: 0 20px;

    border: 1px solid rgba(255, 255, 255, .18);
    border-radius: 12px;

    background: linear-gradient(
        110deg,
        #941b4b,
        #650b2a
    );

    color: white;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;

    cursor: pointer;

    box-shadow: 0 12px 35px rgba(35, 0, 15, .3);

    transition:
        transform .3s ease,
        box-shadow .3s ease,
        background .3s ease;
}

.login-cta:hover {
    transform: translateY(-4px);
    box-shadow: 0 20px 45px rgba(35, 0, 15, .4);

    background: linear-gradient(
        110deg,
        #aa285c,
        #790d35
    );
}

.cta-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;

    border-radius: 8px;
    background: rgba(255, 255, 255, .12);
}

.cta-icon svg {
    width: 19px;
    height: 19px;

    transition: transform .3s ease;
}

.login-cta:hover .cta-icon svg {
    transform: translate(3px, -3px);
}

/* =========================================
   VALUES
========================================= */

.values {
    display: flex;
    align-items: center;

    width: fit-content;
    margin-top: 65px;

    border-top: 1px solid rgba(255, 255, 255, .3);
    padding-top: 22px;

    animation: heroReveal 1.2s ease both;
}

.value-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 12px;

    min-width: 125px;
    padding: 0 22px;

    border-right: 1px solid rgba(255, 255, 255, .25);

    font-size: 10px;
    color: rgba(255, 255, 255, .8);
}

.value-item:first-child {
    padding-left: 0;
}

.value-item:last-child {
    border-right: none;
}

.value-icon {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 45px;
    height: 45px;

    border: 1px solid rgba(255, 255, 255, .45);
    border-radius: 50%;

    font-size: 20px;
    color: #f4c7db;

    background: rgba(255, 255, 255, .04);

    transition: .3s;
}

.value-item:hover .value-icon {
    transform: translateY(-5px);
    background: rgba(121, 13, 53, .5);
    border-color: #f0b8d0;
}

/* =========================================
   DECORATIONS
========================================= */

.decor {
    position: absolute;
    z-index: 1;

    pointer-events: none;
    color: rgba(245, 190, 215, .6);
}

.decor-top {
    right: 29%;
    top: 24%;

    font-size: 45px;

    animation: starFloat 5s ease-in-out infinite;
}

.decor-left {
    left: 4%;
    bottom: 25%;

    font-size: 30px;

    animation: starFloat 6s ease-in-out infinite reverse;
}

.decor-right {
    right: 9%;
    bottom: 23%;

    font-size: 38px;

    animation: starFloat 4s ease-in-out infinite;
}

/* =========================================
   FOOTER
========================================= */

.landing-footer {
    position: relative;
    z-index: 2;

    display: flex;
    align-items: center;
    gap: 25px;

    padding: 20px 6%;

    border-top: 1px solid rgba(255, 255, 255, .18);

    color: rgba(255, 255, 255, .65);
    font-size: 9px;
    letter-spacing: 1px;
}

.footer-line {
    flex: 1;
    height: 1px;
    background: rgba(255, 255, 255, .2);
}

/* =========================================
   LOGIN OVERLAY
========================================= */

.login-overlay {
    position: fixed;
    inset: 0;
    z-index: 100;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 30px;

    overflow-y: auto;
}

/* BACKDROP */

.login-backdrop {
    position: absolute;
    inset: 0;

    background: rgba(31, 2, 15, .67);
    backdrop-filter: blur(9px);
}

/* CLOSE */

.close-login {
    position: absolute;
    top: 28px;
    right: 35px;
    z-index: 5;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 45px;
    height: 45px;

    border: 1px solid rgba(255, 255, 255, .3);
    border-radius: 50%;

    background: rgba(255, 255, 255, .08);
    color: white;

    cursor: pointer;

    transition: .3s;
}

.close-login svg {
    width: 22px;
    height: 22px;
}

.close-login:hover {
    background: #790d35;
    transform: rotate(90deg);
}

/* =========================================
   LOGIN CARD
========================================= */

.login-card {
    position: relative;
    z-index: 2;

    width: 100%;
    max-width: 440px;

    padding: 35px;

    border: 1px solid rgba(255, 255, 255, .85);
    border-radius: 27px;

    background: rgba(255, 250, 252, .94);

    box-shadow:
        0 35px 100px rgba(25, 0, 12, .4),
        0 5px 25px rgba(101, 11, 43, .1);

    backdrop-filter: blur(25px);

    animation: cardFloat 4s ease-in-out infinite;
}

/* CARD BRAND */

.card-brand {
    display: flex;
    flex-direction: column;
    align-items: center;

    text-align: center;
}

.card-logo-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 88px;
    height: 88px;

    border-radius: 23px;

    background: linear-gradient(
        135deg,
        #fff0f6,
        #f4dce8
    );

    box-shadow: 0 10px 25px rgba(101, 11, 43, .08);
}

.card-logo-wrapper img {
    width: 68px;
    height: 68px;

    object-fit: contain;
}

.card-brand h2 {
    margin: 17px 0 0;

    font-family: 'Inter', sans-serif;
    font-size: 25px;
    font-weight: 900;
    letter-spacing: 2px;

    color: #650b2b;
}

.card-brand p {
    margin: 6px 0 0;

    font-size: 11px;
    color: #9b7587;
}

/* CARD HEADING */

.card-heading {
    margin: 30px 0 25px;
    text-align: center;
}

.card-eyebrow {
    display: block;
    margin-bottom: 10px;

    color: #b27b94;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

.card-heading h3 {
    margin: 0;

    font-size: 24px;
    font-weight: 800;

    color: #351322;
}

.card-heading p {
    margin: 9px 0 0;

    font-size: 12px;
    color: #967987;
}

/* LABEL */

.field-label {
    display: block;
    margin: 0 0 9px;

    font-size: 11px;
    font-weight: 700;
    color: #6b2944;
}

/* INPUT */

.input-wrapper {
    display: flex;
    align-items: center;
    gap: 13px;

    width: 100%;
    height: 53px;

    margin-bottom: 16px;
    padding: 0 15px;

    border: 1px solid #e8d0db;
    border-radius: 12px;

    background: #fffafd;

    transition:
        border-color .25s,
        box-shadow .25s;
}

.input-wrapper:focus-within {
    border-color: #8c214a;

    box-shadow:
        0 0 0 4px rgba(120, 15, 55, .07);
}

.input-wrapper > svg {
    width: 20px;
    height: 20px;
    flex-shrink: 0;

    color: #9a617b;
}

.input-wrapper input {
    width: 100%;
    min-width: 0;

    border: none;
    outline: none;

    background: transparent;

    font-family: inherit;
    font-size: 13px;

    color: #650b2b;
}

.input-wrapper input::placeholder {
    color: #b49aa6;
}

/* PASSWORD TOGGLE */

.password-toggle {
    display: flex;
    align-items: center;
    justify-content: center;

    padding: 3px;

    border: none;
    background: transparent;

    color: #8b4563;
    cursor: pointer;
}

.password-toggle svg {
    width: 19px;
    height: 19px;
}

/* ERRORS */

.error-message {
    margin: -8px 0 14px;

    font-size: 11px;
    color: #a20d39;
}

/* OPTIONS */

.form-options {
    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 10px;
    margin: 15px 0 24px;

    font-size: 11px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 8px;

    cursor: pointer;
    color: #8a6578;
}

.remember input {
    width: 16px;
    height: 16px;

    accent-color: #650b2b;
    cursor: pointer;
}

.forgot-link {
    color: #790d35;
    font-weight: 700;
    text-decoration: none;
}

.forgot-link:hover {
    text-decoration: underline;
}

/* SUBMIT */

.login-button {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    width: 100%;
    height: 52px;

    border: none;
    border-radius: 12px;

    background: linear-gradient(
        110deg,
        #941b4b,
        #500720
    );

    color: white;

    font-family: inherit;
    font-size: 14px;
    font-weight: 700;

    cursor: pointer;

    box-shadow: 0 10px 25px rgba(101, 11, 43, .15);

    transition: .25s;
}

.login-button svg {
    width: 20px;
    height: 20px;

    transition: transform .25s;
}

.login-button:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(101, 11, 43, .23);
}

.login-button:hover svg {
    transform: translateX(4px);
}

.login-button:disabled {
    opacity: .6;
    cursor: wait;
}

/* CARD FOOTER */

.card-footer {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    margin-top: 25px;
    padding-top: 18px;

    border-top: 1px solid #f0dce5;

    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.5px;

    color: #b39aa6;
}

.card-footer-dot {
    width: 5px;
    height: 5px;

    border-radius: 50%;
    background: #941b4b;
}

/* =========================================
   TRANSITION LOGIN
========================================= */

.login-overlay-enter-active,
.login-overlay-leave-active {
    transition: opacity .35s ease;
}

.login-overlay-enter-from,
.login-overlay-leave-to {
    opacity: 0;
}

.login-overlay-enter-active .login-card {
    animation: loginCardEnter .55s cubic-bezier(.2, .8, .2, 1) both;
}

.login-overlay-leave-active .login-card {
    animation: loginCardLeave .25s ease both;
}

/* =========================================
   ANIMATIONS
========================================= */

@keyframes heroReveal {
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

@keyframes cardFloat {
    0%, 100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(-7px);
    }
}

@keyframes loginCardEnter {
    from {
        opacity: 0;
        transform: translateX(70px) scale(.96);
    }

    to {
        opacity: 1;
        transform: translateX(0) scale(1);
    }
}

@keyframes loginCardLeave {
    from {
        opacity: 1;
        transform: translateX(0) scale(1);
    }

    to {
        opacity: 0;
        transform: translateX(35px) scale(.97);
    }
}

@keyframes campusZoom {
    from {
        transform: scale(1.03);
    }

    to {
        transform: scale(1.10);
    }
}

@keyframes statusPulse {
    0%, 100% {
        opacity: 1;
        box-shadow: 0 0 12px #f0b8d0;
    }

    50% {
        opacity: .5;
        box-shadow: 0 0 4px #f0b8d0;
    }
}

/* =========================================
   TABLET
========================================= */

@media (max-width: 900px) {
    .hero-content {
        padding-left: 7%;
        padding-right: 7%;
    }

    .hero-copy h1 {
        font-size: clamp(65px, 11vw, 105px);
    }

    .values {
        margin-top: 50px;
    }

    .value-item {
        min-width: 105px;
        padding: 0 15px;
    }

    .burgundy-shape {
        clip-path: polygon(
            90% 0,
            100% 0,
            100% 100%,
            70% 100%
        );
    }
}

/* =========================================
   MOBILE
========================================= */

@media (max-width: 600px) {
    .landing-page {
        min-height: 100svh;
    }

    .landing-header {
        padding: 25px 6%;
    }

    .brand {
        gap: 10px;
    }

    .brand-logos {
        gap: 6px;
    }

    .logo-uui {
        width: 36px;
        height: 36px;
    }

    .logo-himatika {
        width: 43px;
        height: 43px;
    }

    .brand-text h3 {
        font-size: 16px;
    }

    .brand-text p {
        font-size: 8px;
        letter-spacing: 1px;
    }

    .header-status {
        display: none;
    }

    .hero-content {
        padding: 45px 6% 55px;
    }

    .welcome-line span {
        font-size: 9px;
        letter-spacing: 2px;
    }

    .welcome-line div {
        width: 35px;
    }

    .hero-copy h1 {
        font-size: clamp(55px, 14vw, 85px);
        letter-spacing: -5px;
    }

    .hero-star {
        right: -30px;
        font-size: 23px;
    }

    .hero-copy h2 {
        font-size: clamp(23px, 6vw, 34px);
    }

    .login-cta {
        width: 190px;
        height: 54px;
    }

    .values {
        width: 100%;
        justify-content: space-between;
        margin-top: 45px;
    }

    .value-item {
        min-width: 0;
        padding: 0 10px;
        border-right: none;
        gap: 10px;
    }

    .value-item:first-child {
        padding-left: 0;
    }

    .value-icon {
        width: 38px;
        height: 38px;
        font-size: 17px;
    }

    .value-item span {
        font-size: 8px;
    }

    .landing-footer {
        padding: 18px 6%;
        font-size: 8px;
    }

    .landing-footer span:last-child {
        display: none;
    }

    .decor-top {
        right: 12%;
        top: 23%;
        font-size: 30px;
    }

    .decor-left {
        left: 3%;
        bottom: 30%;
        font-size: 22px;
    }

    .decor-right {
        right: 5%;
        bottom: 15%;
        font-size: 25px;
    }

    .burgundy-shape {
        clip-path: polygon(
            92% 0,
            100% 0,
            100% 100%,
            72% 100%
        );
    }

    .burgundy-inner-shape {
        clip-path: polygon(
            97% 0,
            100% 0,
            100% 100%,
            87% 100%
        );
    }

    /* LOGIN MOBILE */

    .login-overlay {
        align-items: center;
        padding: 20px 15px;
    }

    .close-login {
        top: 15px;
        right: 15px;
        width: 40px;
        height: 40px;
    }

    .login-card {
        max-width: 420px;
        padding: 28px 22px;
        border-radius: 22px;
    }

    .card-logo-wrapper {
        width: 70px;
        height: 70px;
        border-radius: 18px;
    }

    .card-logo-wrapper img {
        width: 55px;
        height: 55px;
    }

    .card-brand h2 {
        font-size: 22px;
    }

    .card-heading {
        margin: 25px 0 22px;
    }

    .card-heading h3 {
        font-size: 21px;
    }
}

/* =========================================
   SMALL MOBILE
========================================= */

@media (max-width: 380px) {
    .brand-text p {
        display: none;
    }

    .hero-copy h1 {
        font-size: 52px;
    }

    .hero-copy h2 {
        font-size: 22px;
    }

    .value-icon {
        width: 33px;
        height: 33px;
    }

    .value-item span {
        font-size: 7px;
    }

    .login-card {
        padding: 25px 18px;
    }

    .form-options {
        font-size: 10px;
    }
}

/* =========================================
   REDUCED MOTION
========================================= */

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
        scroll-behavior: auto !important;
    }
}
</style>


<script setup>
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import { ref } from 'vue'

const page = usePage()
const showPassword = ref(false)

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
</script>

<template>
    <Head title="Login HIMATIKA" />

    <main class="login-page">

        <!-- LEFT HERO -->
        <section class="hero">

            <div class="campus-background"></div>
            <div class="burgundy-shape"></div>
            <div class="decor decor-top">✧</div>
            <div class="decor decor-left">✦</div>

            <div class="hero-content">

                <!-- BRAND -->
                <div class="brand">
                    <img
                        src="/images/logo-himatika.png"
                        alt="Logo HIMATIKA"
                    />

                    <div>
                        <h3>HIMATIKA</h3>
                        <p>Himpunan Mahasiswa Informatika</p>
                    </div>
                </div>

                <!-- HERO TEXT -->
                <div class="hero-copy">

                    <div class="welcome-line">
                        <span>Selamat Datang di</span>
                        <div></div>
                    </div>

                    <h1>HIMATIKA</h1>

                    <h2>
                        Bersama Membangun Inovasi
                        <br />
                        di Dunia Teknologi
                    </h2>

                    <p class="hero-description">
                        Ruang untuk tumbuh, berkolaborasi, dan
                        menghadirkan perubahan melalui Informatika.
                    </p>

                    <div class="star-divider">
                        <span></span>
                        ✦
                        <span></span>
                    </div>

                </div>

                <!-- VALUES -->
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

            </div>

        </section>

        <!-- RIGHT LOGIN -->
        <section class="login-side">

            <div class="right-decoration decoration-one"></div>
            <div class="right-decoration decoration-two"></div>

            <div class="login-card">

                <!-- LOGO -->
                <div class="card-brand">

                    <img
                        src="/images/logo-himatika.png"
                        alt="Logo HIMATIKA"
                    />

                    <h2>HIMATIKA</h2>

                    <p>Himpunan Mahasiswa Informatika</p>

                </div>

                <!-- TITLE -->
                <div class="card-heading">
                    <h3>Login Anggota</h3>
                    <p>Masuk untuk mengakses akun Anda</p>
                </div>

                <!-- FORM -->
                <form @submit.prevent="submit">

                    <!-- EMAIL / NIM -->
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
                            placeholder="NIM / Email"
                            autocomplete="username"
                            required
                        />

                    </div>

                    <div v-if="form.errors.email" class="error-message">
                        {{ form.errors.email }}
                    </div>

                    <!-- PASSWORD -->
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
                                d="M8 10V7a4 4 0 1 1 8 0v3"
                                stroke="currentColor"
                                stroke-width="1.8"
                            />
                        </svg>

                        <input
                            v-model="form.password"
                            :type="showPassword ? 'text' : 'password'"
                            placeholder="Password"
                            autocomplete="current-password"
                            required
                        />

                        <button
                            type="button"
                            class="password-toggle"
                            @click="showPassword = !showPassword"
                            aria-label="Tampilkan password"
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

                    <div v-if="form.errors.password" class="error-message">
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

                <!-- DIVIDER -->
                <div class="or-divider">
                    <span></span>
                    <p>atau</p>
                    <span></span>
                </div>

                <!-- GOOGLE -->
                <button
                    type="button"
                    class="google-button"
                    title="Google Login belum diintegrasikan"
                >
                    <span class="google-logo">G</span>
                    Login dengan Google
                </button>

            </div>

        </section>

        <!-- FOOTER -->
        <footer class="page-footer">

            <p>© 2025 HIMATIKA. All rights reserved.</p>

            <div class="footer-line"></div>

            <div class="social-links">
                <a href="#" aria-label="Instagram">◎</a>
                <a href="#" aria-label="YouTube">▷</a>
                <a href="#" aria-label="Discord">♧</a>
            </div>

        </footer>

    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700;800&display=swap');

* {
    box-sizing: border-box;
}

body {
    margin: 0;
}

.login-page {
    --burgundy: #650b2a;
    --dark-burgundy: #4b061e;
    --light-pink: #fff3f6;

    min-height: 100vh;
    display: grid;
    grid-template-columns: 56% 44%;
    grid-template-rows: minmax(0, 1fr) 55px;
    background: var(--light-pink);
    font-family: 'Inter', sans-serif;
    color: var(--burgundy);
    overflow: hidden;
}

/* =================================
   HERO LEFT
================================= */

.hero {
    position: relative;
    min-height: 0;
    overflow: hidden;
    isolation: isolate;
}

.campus-background {
    position: absolute;
    inset: 0;
    z-index: -3;

    background:
        linear-gradient(
            110deg,
            rgba(255, 245, 247, .84),
            rgba(255, 232, 238, .57)
        ),
        url('/images/login-campus.jpg') center / cover no-repeat;
}

/* DIAGONAL BURGUNDY */
.burgundy-shape {
    position: absolute;
    inset: 0;
    z-index: -2;

    background: linear-gradient(
        135deg,
        #8a1743dc,
        #500721d6 80%
    );

    clip-path: polygon(
        78% 0,
        100% 0,
        100% 100%,
        58% 100%
    );

    opacity: .94;
}

/* BRAND */
.hero-content {
    height: 100%;
    min-height: 650px;
    padding: 35px 8.5% 30px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
}

.brand img {
    width: 58px;
    height: 58px;
    object-fit: contain;
}

.brand h3 {
    font-size: 26px;
    font-weight: 900;
    margin: 0;
    letter-spacing: -.7px;
}

.brand p {
    font-size: 12px;
    margin: 4px 0 0;
}

/* HERO COPY */
.hero-copy {
    margin-top: 35px;
    max-width: 650px;
}

.welcome-line {
    display: flex;
    align-items: center;
    gap: 20px;
}

.welcome-line span {
    border: 1px solid #b56d87;
    border-radius: 50px;
    padding: 11px 28px;
    font-size: 14px;
    font-weight: 700;
    background: rgba(255, 255, 255, .45);
}

.welcome-line div {
    height: 1px;
    width: 100px;
    background: #a94c6c;
}

.hero-copy h1 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(55px, 6.4vw, 105px);
    line-height: 1;
    letter-spacing: -3px;
    margin: 18px 0 12px;
    font-weight: 800;
}

.hero-copy h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(24px, 2.8vw, 43px);
    font-style: italic;
    line-height: 1.22;
    margin: 0;
    font-weight: 600;
    color:#1c0b11
}

.hero-description {
    font-size: 15px;
    line-height: 1.75;
    max-width: 420px;
    margin-top: 22px;
    color: #55142a;
}

.star-divider {
    display: flex;
    align-items: center;
    gap: 16px;
    width: 220px;
    margin-top: 27px;
    font-size: 24px;
}

.star-divider span {
    height: 1px;
    background: #9d3d5d;
    flex: 1;
}

/* VALUES */
.values {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    color: rgb(241, 72, 72);
}

.value-item {
    flex: 1;
    text-align: center;
    border-right: 1px solid rgba(255, 255, 255, 0.4);
}

.value-item:last-child {
    border-right: none;
}

.value-icon {
    width: 48px;
    height: 48px;
    margin: 0 auto 8px;
    border: 1px solid rgba(255,255,255,.4);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
    background: rgba(93, 14, 42, 0.189);
}

.value-item span {
    font-size: 11px;
}

/* DECOR */
.decor {
    position: absolute;
    color: rgb(255, 255, 255);
    pointer-events: none;
}

.decor-top {
    right: 18%;
    top: 23%;
    font-size: 45px;
}

.decor-left {
    left: 5%;
    bottom: 25%;
    font-size: 35px;
}

/* =================================
   LOGIN RIGHT
================================= */

.login-side {
    position: relative;
    min-width: 0;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 35px 7%;
    overflow: hidden;

    background:
        radial-gradient(
            circle at 100% 0%,
            #f0d4df,
            transparent 50%
        ),
        #fff5f7;
}

.right-decoration {
    position: absolute;
    border: 18px solid rgba(120, 25, 65, .07);
    transform: rotate(45deg);
    border-radius: 35px;
    pointer-events: none;
}

.decoration-one {
    width: 160px;
    height: 160px;
    right: -65px;
    top: 20px;
}

.decoration-two {
    width: 100px;
    height: 100px;
    left: -50px;
    bottom: 50px;
}

.login-card {
    position: relative;
    z-index: 2;
    width: 100%;
    max-width: 475px;
    padding: 34px 35px;

    border-radius: 27px;
    background: rgba(255, 255, 255, .78);
    border: 1px solid rgba(255,255,255,.9);

    box-shadow:
        0 20px 65px rgba(101, 11, 43, .12),
        0 2px 10px rgba(101, 11, 43, .04);

    backdrop-filter: blur(12px);
}

/* CARD BRAND */
.card-brand {
    text-align: center;
}

.card-brand img {
    width: 65px;
    height: 65px;
    object-fit: contain;
}

.card-brand h2 {
    font-family: 'Playfair Display', Georgia, serif;
    font-size: 28px;
    font-weight: 800;
    margin: 5px 0 0;
}

.card-brand p {
    font-size: 11px;
    margin: 3px 0;
}

/* CARD HEADING */
.card-heading {
    text-align: center;
    margin: 30px 0 25px;
}

.card-heading h3 {
    font-size: 22px;
    font-weight: 800;
    margin: 0;
}

.card-heading p {
    font-size: 13px;
    margin: 8px 0 0;
    color: #6e3349;
}

/* INPUT */
.input-wrapper {
    height: 52px;
    width: 100%;
    display: flex;
    align-items: center;
    gap: 13px;

    padding: 0 15px;
    border: 1px solid #e6cbd5;
    border-radius: 12px;
    background: rgba(255, 250, 252, .8);
    margin-bottom: 13px;

    transition: .2s;
}

.input-wrapper:focus-within {
    border-color: #8c214a;
    box-shadow: 0 0 0 3px rgba(120, 15, 55, .08);
}

.input-wrapper > svg {
    width: 21px;
    height: 21px;
    flex-shrink: 0;
}

.input-wrapper input {
    width: 100%;
    min-width: 0;
    border: none;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 14px;
    color: #650b2b;
}

.input-wrapper input::placeholder {
    color: #a98a97;
}

.password-toggle {
    border: none;
    background: transparent;
    color: #650b2b;
    cursor: pointer;
    display: flex;
    padding: 3px;
}

.password-toggle svg {
    width: 19px;
    height: 19px;
}

.error-message {
    color: #dc2626;
    font-size: 12px;
    margin: -7px 0 12px;
}

/* OPTIONS */
.form-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 18px 0 24px;
    font-size: 12px;
}

.remember {
    display: flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
}

.remember input {
    width: 17px;
    height: 17px;
    accent-color: #650b2b;
    cursor: pointer;
}

.forgot-link {
    color: #650b2b;
    font-weight: 700;
}

/* LOGIN BUTTON */
.login-button {
    width: 100%;
    height: 49px;
    border: none;
    border-radius: 12px;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    background: linear-gradient(100deg, #790c36, #500720);
    color: white;

    font-size: 15px;
    font-weight: 700;
    font-family: inherit;

    cursor: pointer;
    transition: .25s;
}

.login-button svg {
    width: 20px;
    height: 20px;
}

.login-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 22px rgba(101,11,43,.2);
}

.login-button:disabled {
    opacity: .6;
    cursor: wait;
}

/* DIVIDER */
.or-divider {
    display: flex;
    align-items: center;
    gap: 14px;
    margin: 23px 0;
}

.or-divider span {
    height: 1px;
    background: #dfc5ce;
    flex: 1;
}

.or-divider p {
    font-size: 12px;
    color: #a68b96;
    margin: 0;
}

/* GOOGLE */
.google-button {
    width: 100%;
    height: 46px;
    border: 1px solid #dfbdca;
    border-radius: 12px;
    background: transparent;

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 12px;

    color: #650b2b;
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;

    cursor: pointer;
}

.google-button:hover {
    background: #fff;
}

.google-logo {
    font-size: 21px;
    font-weight: 900;
    color: #7b1139;
}

/* =================================
   FOOTER
================================= */

.page-footer {
    grid-column: 1 / -1;
    background: linear-gradient(90deg, #650b2b, #4b061e);
    color: white;

    display: flex;
    align-items: center;
    gap: 25px;

    padding: 0 3%;
    font-size: 11px;
}

.page-footer p {
    white-space: nowrap;
}

.footer-line {
    height: 1px;
    flex: 1;
    background: rgba(255,255,255,.25);
}

.social-links {
    display: flex;
    align-items: center;
    gap: 20px;
}

.social-links a {
    color: white;
    font-size: 19px;
    text-decoration: none;
}

/* =================================
   RESPONSIVE
================================= */

@media (max-width: 1050px) {
    .login-page {
        grid-template-columns: 52% 48%;
    }

    .hero-content {
        padding-left: 6%;
        padding-right: 6%;
    }

    .login-side {
        padding: 25px;
    }

    .login-card {
        padding: 30px 25px;
    }

    .hero-copy h1 {
        font-size: 65px;
    }
}

@media (max-width: 800px) {
    .login-page {
        display: flex;
        flex-direction: column;
        overflow: visible;
    }

    .hero {
        min-height: 400px;
    }

    .hero-content {
        min-height: 400px;
        padding: 25px 6%;
    }

    .hero-copy {
        margin-top: 35px;
    }

    .hero-copy h1 {
        font-size: 58px;
    }

    .hero-copy h2 {
        font-size: 25px;
    }

    .hero-description {
        font-size: 13px;
    }

    .values {
        margin-top: 30px;
    }

    .login-side {
        padding: 35px 20px;
    }

    .login-card {
        max-width: 450px;
    }

    .page-footer {
        min-height: 55px;
        flex-wrap: wrap;
        gap: 12px;
        padding: 12px 5%;
    }
}

@media (max-width: 480px) {
    .hero {
        min-height: 360px;
    }

    .hero-content {
        min-height: 360px;
    }

    .brand img {
        width: 45px;
        height: 45px;
    }

    .brand h3 {
        font-size: 21px;
    }

    .brand p {
        font-size: 10px;
    }

    .hero-copy h1 {
        font-size: 48px;
    }

    .hero-copy h2 {
        font-size: 21px;
    }

    .welcome-line span {
        padding: 8px 18px;
        font-size: 12px;
    }

    .values {
        gap: 5px;
    }

    .value-icon {
        width: 38px;
        height: 38px;
        font-size: 18px;
    }

    .value-item span {
        font-size: 9px;
    }

    .login-card {
        padding: 28px 20px;
        border-radius: 22px;
    }

    .page-footer {
        font-size: 9px;
    }

    .social-links {
        gap: 12px;
    }
}
</style>

<script setup>
import { Head, router, useForm } from '@inertiajs/vue3'
import {
    ref,
    computed,
    onMounted,
    onUnmounted,
    nextTick,
    watch,
} from 'vue'

const props = defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    news: {
        type: Array,
        default: () => [],
    },
    events: {
        type: Array,
        default: () => [],
    },
    galleries: {
        type: Array,
        default: () => [],
    },
})

const scrolled = ref(false)
const galleryOpen = ref(false)
const selectedImage = ref(null)
const activeFilter = ref('Semua')
const activeMemberGroup = ref(null)

const loginOpen = ref(false)
const loginWrapper = ref(null)

const loginForm = useForm({
    email: '',
    password: '',
    remember: false,
})

const countdown = ref({
    days: '00',
    hours: '00',
    minutes: '00',
    seconds: '00',
})

let observer = null
let countdownTimer = null
let scrollFrame = null

// Cursor-follow effect khusus kartu anggota (desktop)
const handleMemberCardMove = (event) => {
    const card = event.currentTarget
    const rect = card.getBoundingClientRect()
    const x = (event.clientX - rect.left) / rect.width
    const y = (event.clientY - rect.top) / rect.height

    card.style.setProperty('--tilt-x', `${((0.5 - y) * 5).toFixed(2)}deg`)
    card.style.setProperty('--tilt-y', `${((x - 0.5) * 5).toFixed(2)}deg`)
    card.style.setProperty('--glow-x', `${(x * 100).toFixed(1)}%`)
    card.style.setProperty('--glow-y', `${(y * 100).toFixed(1)}%`)
}

const resetMemberCard = (event) => {
    const card = event.currentTarget
    card.style.setProperty('--tilt-x', '0deg')
    card.style.setProperty('--tilt-y', '0deg')
    card.style.setProperty('--glow-x', '50%')
    card.style.setProperty('--glow-y', '50%')
}

const bindMemberCardCursor = () => {
    if (window.matchMedia('(pointer: fine)').matches) {
        document.querySelectorAll('.member-card').forEach(card => {
            card.addEventListener('pointermove', handleMemberCardMove)
            card.addEventListener('pointerleave', resetMemberCard)
        })
    }
}

const unbindMemberCardCursor = () => {
    document.querySelectorAll('.member-card').forEach(card => {
        card.removeEventListener('pointermove', handleMemberCardMove)
        card.removeEventListener('pointerleave', resetMemberCard)
    })
}

// ==========================================
// LOGIN POPUP
// ==========================================

const toggleLogin = () => {
    loginOpen.value = !loginOpen.value
}

const closeLogin = () => {
    if (loginForm.processing) return
    loginOpen.value = false
}

const submitLogin = () => {
    loginForm.post(route('login'), {
        preserveScroll: true,
        onSuccess: () => {
            loginOpen.value = false
            loginForm.reset('password')
        },
    })
}

const handleOutsideLogin = (event) => {
    if (
        loginOpen.value &&
        loginWrapper.value &&
        !loginWrapper.value.contains(event.target)
    ) {
        closeLogin()
    }
}

// ==========================================
// DATA & SINKRONISASI LARAVEL CMS
// ==========================================

const programs = [
    {
        number: '01',
        category: 'ACADEMIC',
        title: 'Program Akademik',
        description: 'Kegiatan pengembangan kemampuan dan wawasan mahasiswa informatika.',
        icon: '⌘',
    },
    {
        number: '02',
        category: 'COMMUNITY',
        title: 'Pengembangan Komunitas',
        description: 'Membangun hubungan dan kolaborasi antaranggota HIMATIKA.',
        icon: '⌘',
    },
    {
        number: '03',
        category: 'TECHNOLOGY',
        title: 'Inovasi Teknologi',
        description: 'Mendorong kreativitas dan eksplorasi di bidang teknologi.',
        icon: '⌘',
    },
]

const divisions = [
    {
        name: 'Divisi Pendidikan',
        description: 'Pengembangan pengetahuan dan kemampuan akademik.',
        icon: '⌘',
    },
    {
        name: 'Divisi Organisasi',
        description: 'Pengelolaan organisasi dan pengembangan anggota.',
        icon: '⌘',
    },
    {
        name: 'Divisi Media',
        description: 'Informasi, publikasi, dan kreativitas digital.',
        icon: '⌘',
    },
    {
        name: 'Divisi Humas',
        description: 'Komunikasi, relasi, dan kolaborasi organisasi.',
        icon: '⌘',
    },
]

const defaultArticles = [
    {
        category: 'ORGANISASI',
        title: 'Informasi dan Kabar HIMATIKA',
        date: 'Berita terbaru',
        image: '/images/information-1.jpg',
    },
    {
        category: 'AKADEMIK',
        title: 'Kegiatan dan Pengembangan Mahasiswa',
        date: 'Informasi akademik',
        image: '/images/information-2.jpg',
    },
    {
        category: 'KEGIATAN',
        title: 'Dokumentasi Aktivitas Organisasi',
        date: 'Kabar kegiatan',
        image: '/images/information-3.jpg',
    },
]

const articles = computed(() => {
    if (props.news && props.news.length > 0) {
        return props.news.map((item) => ({
            category: item.category ? item.category.toUpperCase() : 'BERITA',
            title: item.title,
            date: item.created_at
                ? new Date(item.created_at).toLocaleDateString('id-ID', {
                      day: 'numeric',
                      month: 'long',
                      year: 'numeric',
                  })
                : 'Berita terbaru',
            image: item.image
                ? `/storage/${item.image}`
                : item.image_path
                  ? `/storage/${item.image_path}`
                  : '/images/information-1.jpg',
        }))
    }
    return defaultArticles
})

const members = [
    {
        id: 'inti',
        position: 'KETUA HIMATIKA',
        name: 'Djaroephon Djohan Syuhada',
        number: '01',
        members: [
            { name: 'Djaroephon Djohan Syuhada', position: 'Ketua Himpunan' },
            { name: 'Alfu Ramadhan', position: 'Wakil Ketua' },
            { name: 'Said Atallah Fansuri', position: 'Sekretaris' },
            { name: 'Afifah Afra Amatullah', position: 'Bendahara' },
        ],
    },
    {
        id: 'riset',
        position: 'KETUA DIVISI RISET',
        name: 'T. Fachrezy Alghifari',
        number: '02',
        members: [
            { name: 'T. Fachrezy Alghifari', position: 'Ketua Divisi Riset' },
            { name: 'M. Haykal Azizi', position: 'Sekretaris Divisi Riset' },
            { name: 'M. Risquna Sukma', position: 'Anggota Divisi Riset' },
        ],
    },
    {
        id: 'humas',
        position: 'KETUA DIVISI HUMAS',
        name: 'Maulidar',
        number: '03',
        members: [
            { name: 'Maulidar', position: 'Ketua Divisi Humas' },
            { name: 'Eka Novia', position: 'Sekretaris Divisi Humas' },
        ],
    },
    {
        id: 'media',
        position: 'KETUA DIVISI MEDIA',
        name: 'Aby',
        number: '04',
        members: [
            { name: 'Aby', position: 'Ketua Divisi Media' },
            { name: 'Muhammad Reza Fahlevi', position: 'Sekretaris Divisi Media' },
        ],
    },
    {
        id: 'agama',
        position: 'KETUA DIVISI AGAMA',
        name: 'Rahmat Balia',
        number: '05',
        members: [
            { name: 'Rahmat Balia', position: 'Ketua Divisi Agama' },
            { name: 'Alifia Salsabila', position: 'Sekretaris Divisi Agama' },
        ],
    },
    {
        id: 'minat-bakat',
        position: 'KETUA DIVISI MINAT BAKAT',
        name: 'Aissya Rifqia',
        number: '06',
        members: [
            { name: 'Aissya Rifqia', position: 'Ketua Divisi Minat Bakat' },
            { name: 'Nur Rizqa Wahyuni', position: 'Sekretaris Divisi Minat Bakat' },
        ],
    },
]

const defaultEvents = [
    {
        title: 'Program Kerja HIMATIKA',
        status: 'UPCOMING',
        date: 'Tanggal kegiatan menyusul',
        description: 'Informasi kegiatan akan diperbarui oleh administrator.',
    },
    {
        title: 'Agenda Organisasi',
        status: 'PENDING',
        date: 'Menunggu konfirmasi',
        description: 'Agenda kegiatan HIMATIKA berikutnya.',
    },
]

const events = computed(() => {
    if (props.events && props.events.length > 0) {
        return props.events.map((item) => {
            const rawDate = item.event_date || item.date || item.start_date
            return {
                title: item.title,
                status: item.status ? item.status.toUpperCase() : 'UPCOMING',
                date: rawDate
                    ? new Date(rawDate).toLocaleDateString('id-ID', {
                          day: 'numeric',
                          month: 'long',
                          year: 'numeric',
                      })
                    : 'Segera hadir',
                rawDate: rawDate || null,
                description: item.description || 'Agenda kegiatan HIMATIKA UUI.',
            }
        })
    }
    return defaultEvents
})

const defaultGallery = [
    { src: '/images/gallery-1.jpg', category: 'Kegiatan', title: 'Dokumentasi 01' },
    { src: '/images/gallery-2.jpg', category: 'Akademik', title: 'Dokumentasi 02' },
    { src: '/images/gallery-3.jpg', category: 'Organisasi', title: 'Dokumentasi 03' },
    { src: '/images/gallery-4.jpg', category: 'Kegiatan', title: 'Dokumentasi 04' },
    { src: '/images/gallery-5.jpg', category: 'Akademik', title: 'Dokumentasi 05' },
    { src: '/images/gallery-6.jpg', category: 'Organisasi', title: 'Dokumentasi 06' },
]

const gallery = computed(() => {
    if (props.galleries && props.galleries.length > 0) {
        return props.galleries.map((item) => ({
            src: `/storage/${item.image_path}`,
            category: item.category || 'Kegiatan',
            title: item.title + (item.activity_name ? ` — ${item.activity_name}` : ''),
        }))
    }
    return defaultGallery
})

const galleryFilters = ['Semua', 'Kegiatan', 'Akademik', 'Organisasi']

const filteredGallery = computed(() => {
    if (activeFilter.value === 'Semua') return gallery.value

    return gallery.value.filter(
        item => item.category === activeFilter.value
    )
})

// ==========================================
// SCROLL & NAVBAR
// ==========================================

const handleScroll = () => {
    if (scrollFrame !== null) return

    scrollFrame = window.requestAnimationFrame(() => {
        const hero = document.getElementById('home')

        if (hero) {
            const heroBottom = hero.getBoundingClientRect().bottom
            scrolled.value = heroBottom <= 100
        }

        scrollFrame = null
    })
}

const scrollTo = (id) => {
    document.getElementById(id)?.scrollIntoView({
        behavior: 'smooth',
        block: 'start',
    })
}

const backToTop = () => {
    window.scrollTo({
        top: 0,
        behavior: 'smooth',
    })
}

// ==========================================
// INTERACTIVE CARD TILT
// ==========================================

const handleTilt = (event) => {
    const card = event.currentTarget
    const rect = card.getBoundingClientRect()

    const x = event.clientX - rect.left
    const y = event.clientY - rect.top

    const rotateX = ((y / rect.height) - 0.5) * -8
    const rotateY = ((x / rect.width) - 0.5) * 8

    card.style.transform =
        `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateY(-5px)`
}

const resetTilt = (event) => {
    event.currentTarget.style.transform = ''
}

// ==========================================
// GALLERY LIGHTBOX
// ==========================================

const openGallery = (item) => {
    selectedImage.value = item
    galleryOpen.value = true
    document.body.style.overflow = 'hidden'
}

const closeGallery = () => {
    galleryOpen.value = false
    selectedImage.value = null
    document.body.style.overflow = ''
}

const nextImage = () => {
    const list = filteredGallery.value

    if (!list.length) return

    const currentIndex = list.findIndex(
        item => item.src === selectedImage.value?.src
    )

    const nextIndex = currentIndex < 0
        ? 0
        : (currentIndex + 1) % list.length

    selectedImage.value = list[nextIndex]
}

const previousImage = () => {
    const list = filteredGallery.value

    if (!list.length) return

    const currentIndex = list.findIndex(
        item => item.src === selectedImage.value?.src
    )

    const previousIndex = currentIndex < 0
        ? 0
        : (currentIndex - 1 + list.length) % list.length

    selectedImage.value = list[previousIndex]
}

const handleKeyboard = (event) => {
    if (event.key === 'Escape') {
        if (loginOpen.value) {
            closeLogin()
            return
        }

        if (galleryOpen.value) {
            closeGallery()
        }
    }

    if (!galleryOpen.value) return

    if (event.key === 'ArrowRight') nextImage()
    if (event.key === 'ArrowLeft') previousImage()
}

watch(activeFilter, () => {
    if (!galleryOpen.value) return

    const list = filteredGallery.value

    if (!list.length) {
        closeGallery()
        return
    }

    const stillExists = list.some(
        item => item.src === selectedImage.value?.src
    )

    if (!stillExists) {
        selectedImage.value = list[0]
    }
})

// ==========================================
// EVENT COUNTDOWN
// ==========================================

const eventDate = computed(() => {
    const upcomingWithDate = events.value.find(e => e.rawDate)
    return upcomingWithDate ? upcomingWithDate.rawDate : null
})

const updateCountdown = () => {
    if (!eventDate.value) return

    const distance = new Date(eventDate.value).getTime() - Date.now()

    if (distance <= 0) {
        countdown.value = {
            days: '00',
            hours: '00',
            minutes: '00',
            seconds: '00',
        }
        return
    }

    countdown.value = {
        days: String(Math.floor(distance / 86400000)).padStart(2, '0'),
        hours: String(Math.floor((distance % 86400000) / 3600000)).padStart(2, '0'),
        minutes: String(Math.floor((distance % 3600000) / 60000)).padStart(2, '0'),
        seconds: String(Math.floor((distance % 60000) / 1000)).padStart(2, '0'),
    }
}

// ==========================================
// REVEAL ANIMATION
// ==========================================

const observeRevealElements = () => {
    if (!observer) return

    document.querySelectorAll('.reveal:not(.is-visible)').forEach(element => {
        if (element.dataset.observed === 'true') return

        element.dataset.observed = 'true'
        observer.observe(element)
    })
}

watch(filteredGallery, async () => {
    await nextTick()
    observeRevealElements()
    bindMemberCardCursor()
})

// ==========================================
// LIFECYCLE
// ==========================================

onMounted(async () => {
    handleScroll()

    window.addEventListener('scroll', handleScroll, { passive: true })
    window.addEventListener('resize', handleScroll, { passive: true })
    window.addEventListener('keydown', handleKeyboard)

    document.addEventListener('pointerdown', handleOutsideLogin)

    observer = new IntersectionObserver(
        (entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible')
                    entry.target.dataset.observed = 'false'
                    observer.unobserve(entry.target)
                }
            })
        },
        {
            threshold: 0.12,
            rootMargin: '0px 0px -40px 0px',
        }
    )

    await nextTick()
    observeRevealElements()
    bindMemberCardCursor()

    updateCountdown()

    if (eventDate.value) {
        countdownTimer = window.setInterval(updateCountdown, 1000)
    }
})

onUnmounted(() => {
    unbindMemberCardCursor()
    window.removeEventListener('scroll', handleScroll)
    window.removeEventListener('resize', handleScroll)
    window.removeEventListener('keydown', handleKeyboard)

    document.removeEventListener('pointerdown', handleOutsideLogin)

    observer?.disconnect()

    if (countdownTimer) {
        window.clearInterval(countdownTimer)
    }

    if (scrollFrame !== null) {
        window.cancelAnimationFrame(scrollFrame)
    }

    document.body.style.overflow = ''
})
</script>

<template>
    <Head title="HIMATIKA UUI — Official Website" />

    <main class="landing-page">

        <!-- BACKGROUND HERO -->
        <section id="home" class="hero">
            <div class="campus-background"></div>
            <div class="campus-overlay"></div>
            <div class="burgundy-shape"></div>
            <div class="burgundy-inner-shape"></div>

            <div class="decor decor-top">✧</div>
            <div class="decor decor-left">✦</div>
            <div class="decor decor-right">✧</div>

            <!-- HEADER AWAL -->
            <header class="landing-header">
                <div class="brand">
                    <div class="brand-logos">
                        <img src="/images/logo-uui.png" alt="Logo UUI">
                        <img src="/images/logo-himatika.png" alt="Logo HIMATIKA">
                    </div>

                    <div class="brand-text">
                        <h3>HIMATIKA</h3>
                        <p>INFORMATIKA UUI</p>
                    </div>
                </div>

                <div class="header-status">
                    <span class="status-dot"></span>
                    INFORMATICS COMMUNITY
                </div>
            </header>

            <!-- HERO CONTENT -->
            <div class="hero-content">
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
                        <br>
                        <span>di Dunia Teknologi.</span>
                    </h2>
                </div>
            </div>

            <button class="scroll-indicator" @click="scrollTo('about')">
                <span>SCROLL TO EXPLORE</span>
                <span class="scroll-arrow">↓</span>
            </button>

            <footer class="landing-footer">
                <span>© 2026 HIMATIKA UUI</span>
                <div class="footer-line"></div>
                <span>INFORMATICS · COLLABORATION · INNOVATION</span>
            </footer>
        </section>

        <!-- FLOATING NAVBAR -->
        <Transition name="navbar">
            <nav v-if="scrolled" class="floating-navbar">
                <button
                    type="button"
                    class="floating-brand"
                    @click="backToTop"
                    aria-label="Kembali ke halaman utama"
                >
                    <img src="/images/logo-uui.png" alt="UUI">
                    <img src="/images/logo-himatika.png" alt="HIMATIKA">
                    <span>HIMATIKA</span>
                </button>

                <!-- LOGIN BUTTON + POPUP -->
                <div ref="loginWrapper" class="login-wrapper">
                    <button
                        v-if="$page.props.auth?.user"
                        type="button"
                        class="floating-login"
                        @click="router.visit(route('dashboard'))"
                    >
                        Dashboard
                    </button>

                    <template v-else>
                        <button
                            type="button"
                            class="floating-login"
                            :class="{ 'login-active': loginOpen }"
                            :aria-expanded="loginOpen"
                            aria-controls="login-card"
                            @click="toggleLogin"
                        >
                            {{ loginOpen ? 'Tutup Login' : 'Login Anggota' }}
                        </button>

                        <Transition name="login-dropdown">
                            <div
                                v-if="loginOpen"
                                id="login-card"
                                class="login-card"
                            >
                                <div class="login-card-header">
                                    <div class="login-card-brand">
                                        <img src="/images/logo-uui.png" alt="Logo UUI">
                                        <img src="/images/logo-himatika.png" alt="Logo HIMATIKA">
                                    </div>

                                    <span class="login-card-label">MEMBER ACCESS</span>
                                    <h3>Welcome Back.</h3>
                                    <p>Masuk ke akun anggota HIMATIKA UUI.</p>
                                </div>

                                <form @submit.prevent="submitLogin" class="login-form">
                                    <div class="login-field">
                                        <label for="login-email">Email Anggota</label>

                                        <input
                                            id="login-email"
                                            v-model="loginForm.email"
                                            type="email"
                                            placeholder="Masukkan email"
                                            autocomplete="username"
                                            required
                                        >

                                        <span
                                            v-if="loginForm.errors.email"
                                            class="login-error"
                                        >
                                            {{ loginForm.errors.email }}
                                        </span>
                                    </div>

                                    <div class="login-field">
                                        <label for="login-password">Password</label>

                                        <input
                                            id="login-password"
                                            v-model="loginForm.password"
                                            type="password"
                                            placeholder="Masukkan password"
                                            autocomplete="current-password"
                                            required
                                        >

                                        <span
                                            v-if="loginForm.errors.password"
                                            class="login-error"
                                        >
                                            {{ loginForm.errors.password }}
                                        </span>
                                    </div>

                                    <label class="login-remember">
                                        <input
                                            v-model="loginForm.remember"
                                            type="checkbox"
                                        >
                                        <span>Ingat saya</span>
                                    </label>

                                    <button
                                        type="submit"
                                        class="login-submit"
                                        :disabled="loginForm.processing"
                                    >
                                        <span v-if="loginForm.processing">
                                            Sedang masuk...
                                        </span>

                                        <span v-else>
                                            Masuk ke Akun <span>↗</span>
                                        </span>
                                    </button>

                                    <p class="login-card-footer">
                                        HIMATIKA UUI · MEMBER PORTAL
                                    </p>
                                </form>
                            </div>
                        </Transition>
                    </template>
                </div>
            </nav>
        </Transition>

        <!-- ABOUT -->
        <section id="about" class="section about-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">GET TO KNOW US</span>
                    <h2>Tentang <span>HIMATIKA</span></h2>
                    <p>
                        Mengenal lebih dekat identitas, tujuan,
                        dan semangat organisasi HIMATIKA UUI.
                    </p>
                </div>

                <div class="about-grid">
                    <div class="about-visual reveal">
                        <div class="logo-orbit orbit-one"></div>
                        <div class="logo-orbit orbit-two"></div>

                        <div class="logo-3d">
                            <img
                                src="/images/logo-himatika.png"
                                alt="Logo HIMATIKA"
                            >
                        </div>

                        <span class="visual-caption">HIMATIKA</span>
                    </div>

                    <div class="about-content reveal">
                        <span class="eyebrow">OUR IDENTITY</span>

                        <h3>
                            Satu Organisasi.
                            <br>
                            Banyak Inovasi.
                        </h3>

                        <p>
                            HIMATIKA merupakan wadah organisasi mahasiswa
                            yang menjadi tempat untuk mengembangkan potensi,
                            kreativitas, pengetahuan, dan kolaborasi
                            di bidang informatika.
                        </p>

                        <div class="about-values">
                            <div>
                                <span>01</span>
                                <p>Kolaborasi</p>
                            </div>
                            <div>
                                <span>02</span>
                                <p>Inovasi</p>
                            </div>
                            <div>
                                <span>03</span>
                                <p>Kontribusi</p>
                            </div>
                        </div>

                        <div class="vision-card">
                            <span class="eyebrow">OUR VISION</span>
                            <p>
                                Visi organisasi akan ditampilkan di sini
                                berdasarkan dokumen resmi HIMATIKA.
                            </p>
                        </div>

                        <div class="vision-card">
                            <span class="eyebrow">OUR MISSION</span>
                            <p>
                                Misi organisasi akan ditampilkan di sini
                                berdasarkan dokumen resmi HIMATIKA.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- OUR PROGRAM -->
        <section id="program" class="section program-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">WHAT WE DO</span>
                    <h2>Our <span>Program</span></h2>
                    <p>Program dan kegiatan untuk mengembangkan potensi mahasiswa.</p>
                </div>

                <div class="program-grid">
                    <article
                        v-for="item in programs"
                        :key="item.number"
                        class="program-card interactive-card reveal"
                        @mousemove="handleTilt"
                        @mouseleave="resetTilt"
                    >
                        <div class="card-top">
                            <span>{{ item.number }}</span>
                            <span>{{ item.icon }}</span>
                        </div>

                        <span class="card-category">{{ item.category }}</span>
                        <h3>{{ item.title }}</h3>
                        <p>{{ item.description }}</p>

                        <div class="card-line"></div>
                    </article>
                </div>

                <div class="section-more reveal">
                    <span>Program kerja akan diperbarui secara berkala.</span>
                </div>
            </div>
        </section>

        <!-- OUR DIVISION -->
        <section id="division" class="section division-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">OUR STRUCTURE</span>
                    <h2>Our <span>Division</span></h2>
                    <p>Kenali divisi dan bidang yang ada di HIMATIKA.</p>
                </div>

                <div class="division-grid">
                    <article
                        v-for="(division, index) in divisions"
                        :key="division.name"
                        class="division-card interactive-card reveal"
                        @mousemove="handleTilt"
                        @mouseleave="resetTilt"
                    >
                        <div class="division-number">
                            0{{ index + 1 }}
                        </div>

                        <div class="division-icon">
                            {{ division.icon }}
                        </div>

                        <h3>{{ division.name }}</h3>
                        <p>{{ division.description }}</p>

                        <span class="division-link">EXPLORE ↗</span>
                    </article>
                </div>
            </div>
        </section>

        <!-- INFORMATION -->
        <section id="information" class="section information-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">LATEST UPDATE</span>
                    <h2>Information <span>Center</span></h2>
                    <p>Berita, informasi, dan kabar terbaru HIMATIKA.</p>
                </div>

                <div class="information-grid">
                    <article
                        v-for="(article, index) in articles"
                        :key="article.title"
                        class="information-card reveal"
                    >
                        <div class="information-image">
                            <img
                                :src="article.image"
                                :alt="article.title"
                                @error="$event.target.style.display = 'none'"
                            >
                            <span class="image-number">0{{ index + 1 }}</span>
                        </div>

                        <div class="information-content">
                            <span class="card-category">
                                {{ article.category }}
                            </span>

                            <h3>{{ article.title }}</h3>
                            <p>{{ article.date }}</p>

                            <span class="read-more">READ MORE ↗</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- MEMBER -->
        <section id="member" class="section member-section" :class="{ 'member-focus-active': activeMemberGroup }">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">THE PEOPLE BEHIND US</span>
                    <h2>Our <span>Member</span></h2>
                    <p>Struktur kepengurusan aktif HIMATIKA UUI.</p>
                </div>

                <div class="member-lead-grid member-static-grid">
                    <article class="member-card member-lead-card reveal">
                        <div class="member-card-trigger member-static-trigger">
                            <div class="member-avatar"><span>D</span></div>
                            <span class="member-position">KETUA HIMATIKA</span>
                            <h3>Djaroephon Djohan Syuhada</h3>
                            <span class="member-index">01</span>
                        </div>
                    </article>
                </div>

                <div class="member-subheading reveal">
                    <span class="eyebrow">DIVISION LEADERSHIP</span>
                    <h3>Ketua <span>Divisi</span></h3>
                </div>

                <div class="member-grid member-static-grid">
                    <article v-for="(group, index) in members.slice(1)" :key="group.id" class="member-card reveal member-static-card">
                        <div class="member-card-trigger member-static-trigger">
                            <div class="member-avatar"><span>{{ group.name.charAt(0) }}</span></div>
                            <span class="member-position">{{ group.position }}</span>
                            <h3>{{ group.name }}</h3>
                            <span class="member-index">0{{ index + 2 }}</span>
                        </div>
                    </article>
                </div>
            </div>
        </section>

        <!-- EVENTS -->
        <section id="events" class="section events-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">SAVE THE DATE</span>
                    <h2>Upcoming <span>Events</span></h2>
                    <p>Agenda dan kegiatan HIMATIKA yang akan datang.</p>
                </div>

                <div class="event-feature reveal">
                    <div class="event-feature-content">
                        <span class="eyebrow">NEXT EXPERIENCE</span>
                        <h3>Something Great Is Coming.</h3>
                        <p>
                            Pantau informasi kegiatan dan program kerja
                            terbaru HIMATIKA melalui halaman ini.
                        </p>
                    </div>

                    <div class="countdown">
                        <div>
                            <strong>{{ countdown.days }}</strong>
                            <span>HARI</span>
                        </div>
                        <div>
                            <strong>{{ countdown.hours }}</strong>
                            <span>JAM</span>
                        </div>
                        <div>
                            <strong>{{ countdown.minutes }}</strong>
                            <span>MENIT</span>
                        </div>
                        <div>
                            <strong>{{ countdown.seconds }}</strong>
                            <span>DETIK</span>
                        </div>
                    </div>

                    <p class="countdown-note">
                        Countdown aktif setelah tanggal event ditentukan.
                    </p>
                </div>

                <div class="event-list">
                    <article
                        v-for="event in events"
                        :key="event.title"
                        class="event-card reveal"
                    >
                        <div>
                            <span class="event-status">{{ event.status }}</span>
                            <h3>{{ event.title }}</h3>
                            <p>{{ event.description }}</p>
                        </div>

                        <span class="event-date">{{ event.date }}</span>
                    </article>
                </div>
            </div>
        </section>

        <!-- GALLERY -->
        <section id="gallery" class="section gallery-section">
            <div class="section-container">

                <div class="section-heading reveal">
                    <span class="eyebrow">OUR MOMENTS</span>
                    <h2>Our <span>Gallery</span></h2>
                    <p>Momen dan dokumentasi kegiatan HIMATIKA.</p>
                </div>

                <div class="gallery-filters reveal">
                    <button
                        v-for="filter in galleryFilters"
                        :key="filter"
                        :class="{ active: activeFilter === filter }"
                        @click="activeFilter = filter"
                    >
                        {{ filter }}
                    </button>
                </div>

                <div class="gallery-grid">
                    <button
                        v-for="(item, index) in filteredGallery"
                        :key="item.src"
                        class="gallery-item reveal"
                        @click="openGallery(item)"
                    >
                        <img
                            :src="item.src"
                            :alt="item.title"
                            @error="$event.target.style.display = 'none'; $event.target.nextElementSibling.style.display = 'grid'"
                        >

                        <span class="gallery-placeholder">
                            {{ item.title }}
                        </span>

                        <span class="gallery-overlay">
                            <span>VIEW IMAGE</span>
                        </span>
                    </button>
                </div>
            </div>
        </section>

        <!-- SUGGESTION -->
        <section id="suggestion" class="section suggestion-section">
            <div class="section-container">

                <div class="suggestion-card reveal">
                    <span class="eyebrow">YOUR VOICE MATTERS</span>

                    <h2>
                        Punya Ide untuk
                        <span>HIMATIKA?</span>
                    </h2>

                    <p>
                        Sampaikan saran, masukan, atau ide untuk
                        pengembangan organisasi.
                    </p>

                    <a
                        href="mailto:himatika@uui.ac.id"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="suggestion-button"
                    >
                        Kirim Kotak Saran
                    </a>
                </div>
            </div>
        </section>

        <!-- FOOTER -->
        <footer id="contact" class="main-footer">
            <div class="footer-container">

                <div class="footer-partnership reveal">
                    <div class="footer-logos">
                        <img src="/images/logo-uui.png" alt="Logo UUI">
                        <span></span>
                        <img src="/images/logo-himatika.png" alt="Logo HIMATIKA">
                    </div>

                    <h2>UUI <span>x</span> HIMATIKA</h2>

                    <p>
                        Kolaborasi, Inovasi, dan Kontribusi
                        untuk masa depan teknologi.
                    </p>
                </div>

                <div class="footer-columns">
                    <div>
                        <h3>HIMATIKA</h3>
                        <p>Himpunan Mahasiswa Informatika</p>
                        <p>Universitas Ubudiyah Indonesia</p>
                    </div>

                    <div>
                        <h3>CONTACT ADMIN</h3>
                        <a href="mailto:himatika@uui.ac.id" target="_blank" rel="noopener noreferrer">
                            Email Admin
                        </a>
                    </div>

                    <div>
                        <h3>FOLLOW US</h3>
                        <a href="#" target="_blank" rel="noopener">
                            Instagram
                        </a>
                        <a href="#" target="_blank" rel="noopener">
                            TikTok
                        </a>
                    </div>
                </div>

                <div class="footer-bottom">
                    <span>© 2026 HIMATIKA UUI. ALL RIGHTS RESERVED.</span>
                    <button @click="backToTop">BACK TO TOP </button>
                </div>
            </div>
        </footer>

        <!-- GALLERY LIGHTBOX -->
        <Transition name="lightbox">
            <div
                v-if="galleryOpen"
                class="gallery-lightbox"
                @click.self="closeGallery"
            >
                <button class="lightbox-close" @click="closeGallery">
                    ×
                </button>

                <button class="lightbox-arrow left" @click="previousImage">
                    ‹
                </button>

                <div class="lightbox-content">
                    <img
                        v-if="selectedImage"
                        :src="selectedImage.src"
                        :alt="selectedImage.title"
                    >
                    <span>{{ selectedImage?.title }}</span>
                </div>

                <button class="lightbox-arrow right" @click="nextImage">
                    ›
                </button>
             </div>
        </Transition>

    </main>
</template>

<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap');

:root {
    --burgundy: #790d35;
    --burgundy-dark: #4b061e;
    --burgundy-deep: #300313;
    --burgundy-light: #a72c5b;
    --pink: #f5dce7;
    --white: #fffafd;
    --text-dark: #321321;
    --muted: #927888;
}

* {
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
    scroll-padding-top: 90px;
}

body {
    margin: 0;
    font-family: 'Inter', sans-serif;
}

button,
a {
    font: inherit;
}

button {
    cursor: pointer;
}

.landing-page {
    overflow: clip;
    color: var(--text-dark);
    background: #fffafd;
}

/* HERO */

.hero {
    position: relative;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    min-height: 100vh;
    min-height: 100svh;
    isolation: isolate;
    overflow: hidden;
    color: white;
    background: var(--burgundy-dark);
}

.campus-background {
    position: absolute;
    inset: 0;
    z-index: -6;
    background: url('/images/login-campus.jpg') center / cover no-repeat;
    transform: scale(1.03);
    animation: campusZoom 20s ease-in-out infinite alternate;
}

.campus-overlay {
    position: absolute;
    inset: 0;
    z-index: -5;
    background:
        linear-gradient(90deg, rgba(45,3,19,.72), rgba(65,5,29,.52), rgba(42,4,20,.38)),
        linear-gradient(0deg, rgba(35,2,15,.60), transparent 60%);
}

.burgundy-shape {
    position: absolute;
    inset: 0;
    z-index: -4;
    background: linear-gradient(135deg, rgba(138,23,67,.52), rgba(80,7,33,.66));
    clip-path: polygon(83% 0,100% 0,100% 100%,62% 100%);
}

.burgundy-inner-shape {
    position: absolute;
    inset: 0;
    z-index: -3;
    background: rgba(55,4,24,.48);
    clip-path: polygon(94% 0,100% 0,100% 100%,78% 100%);
}

.landing-header {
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

.brand-logos img {
    width: 48px;
    height: 48px;
    object-fit: contain;
}

.brand-logos img:last-child {
    width: 55px;
    height: 55px;
}

.brand-text h3 {
    margin: 0;
    font-size: 19px;
    font-weight: 900;
    letter-spacing: 2px;
}

.brand-text p {
    margin: 5px 0 0;
    font-size: 9px;
    letter-spacing: 2px;
    color: rgba(255,255,255,.72);
}

.header-status {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: 2px;
    color: rgba(255,255,255,.8);
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #f0b8d0;
    box-shadow: 0 0 12px #f0b8d0;
    animation: statusPulse 2s infinite;
}

.hero-content {
    width: 100%;
    max-width: 1450px;
    margin: auto;
    padding: 50px 8% 65px;
}

.hero-copy {
    max-width: 800px;
    animation: heroReveal 1s ease both;
}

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

.hero-copy h1 {
    position: relative;
    width: fit-content;
    margin: 25px 0 15px;
    font-size: clamp(75px,10vw,145px);
    font-weight: 900;
    line-height: .92;
    letter-spacing: -8px;
    color: #fff8fb;
    text-shadow: 0 10px 40px rgba(30,0,12,.25);
}

.hero-star {
    position: absolute;
    right: -50px;
    top: -5px;
    font-size: 35px;
    color: #f0b8d0;
    animation: starFloat 4s ease-in-out infinite;
}

.hero-copy h2 {
    margin: 25px 0 0;
    font-size: clamp(25px,3.5vw,46px);
    font-weight: 700;
    line-height: 1.3;
    color: rgba(255,255,255,.94);
}

.hero-copy h2 span {
    font-weight: 600;
    color: #faf9f9e4;
}

.decor {
    position: absolute;
    z-index: 1;
    pointer-events: none;
    color: rgba(245,190,215,.6);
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

.scroll-indicator {
    position: absolute;
    right: 6%;
    bottom: 90px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 10px;
    border: 0;
    color: rgba(255,255,255,.7);
    background: transparent;
    font-size: 9px;
    letter-spacing: 2px;
}

.scroll-arrow {
    font-size: 25px;
    animation: arrowBounce 1.5s infinite;
}

.landing-footer {
    display: flex;
    align-items: center;
    gap: 25px;
    padding: 20px 6%;
    border-top: 1px solid rgba(255,255,255,.18);
    color: rgba(255,255,255,.65);
    font-size: 9px;
    letter-spacing: 1px;
}

.footer-line {
    flex: 1;
    height: 1px;
    background: rgba(255,255,255,.2);
}

/* FLOATING NAVBAR */

.floating-navbar {
    position: fixed;
    top: 20px;
    left: 50%;
    z-index: 50;
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: min(92%,1100px);
    min-height: 76px;
    padding: 10px 18px 10px 22px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 20px;
    background: rgba(65,5,29,.76);
    backdrop-filter: blur(22px);
    -webkit-backdrop-filter: blur(22px);
    box-shadow: 0 15px 50px rgba(30,0,12,.25);
    transform: translateX(-50%);
}

.floating-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0;
    border: 0;
    color: white;
    background: transparent;
    cursor: pointer;
}

.floating-brand img {
    width: 39px;
    height: 39px;
    object-fit: contain;
}

.floating-brand span {
    margin-left: 5px;
    font-size: 21px;
    font-weight: 900;
    letter-spacing: 2px;
}

/* LOGIN BUTTON */

.login-wrapper {
    position: relative;
    display: flex;
    align-items: center;
}

.floating-login {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    min-height: 45px;
    padding: 12px 19px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 11px;
    color: white;
    background: linear-gradient(120deg,#941b4b,#500720);
    font-size: 12px;
    font-weight: 700;
    transition: background .3s, box-shadow .3s, transform .3s;
}

.floating-login:hover,
.floating-login.login-active {
    background: linear-gradient(120deg,#a72c5b,#650b2d);
    box-shadow: 0 8px 25px rgba(0,0,0,.2);
}

.floating-login:hover {
    transform: translateY(-2px);
}

.login-button-icon {
    display: inline-grid;
    place-items: center;
    width: 18px;
    height: 18px;
    font-size: 17px;
    line-height: 1;
}

/* LOGIN DROPDOWN CARD */

.login-card {
    position: absolute;
    top: calc(100% + 16px);
    right: 0;
    z-index: 100;
    width: 350px;
    max-width: calc(100vw - 30px);
    padding: 25px;
    overflow: hidden;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 20px;
    color: white;
    background:
        radial-gradient(circle at 100% 0%,rgba(190,62,111,.24),transparent 42%),
        linear-gradient(145deg,rgba(75,6,30,.97),rgba(40,2,16,.98));
    backdrop-filter: blur(25px);
    -webkit-backdrop-filter: blur(25px);
    box-shadow: 0 22px 65px rgba(25,0,10,.4);
}

.login-card::before {
    position: absolute;
    top: 0;
    left: 25px;
    width: 55px;
    height: 3px;
    content: '';
    border-radius: 0 0 5px 5px;
    background: #e8a9c2;
}

.login-card-header {
    margin-bottom: 23px;
}

.login-card-brand {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-bottom: 22px;
}

.login-card-brand img {
    width: 35px;
    height: 35px;
    object-fit: contain;
}

.login-card-label {
    color: #e7a9c3;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2.5px;
}

.login-card-header h3 {
    margin: 9px 0 6px;
    color: #fff8fb;
    font-size: 27px;
    font-weight: 900;
    letter-spacing: -.7px;
}

.login-card-header p {
    margin: 0;
    color: rgba(255,255,255,.62);
    font-size: 11px;
    line-height: 1.7;
}

.login-form {
    display: flex;
    flex-direction: column;
    gap: 16px;
}

.login-field {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.login-field label {
    color: rgba(255,255,255,.88);
    font-size: 11px;
    font-weight: 700;
}

.login-field input {
    width: 100%;
    height: 44px;
    padding: 0 13px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 9px;
    outline: none;
    color: white;
    background: rgba(255,255,255,.08);
    font-family: inherit;
    font-size: 11px;
    transition: border-color .25s, background .25s, box-shadow .25s;
}

.login-field input::placeholder {
    color: rgba(255,255,255,.38);
}

.login-field input:focus {
    border-color: #d98ba9;
    background: rgba(255,255,255,.12);
    box-shadow: 0 0 0 3px rgba(217,139,169,.12);
}

.login-error {
    color: #ffb6c8;
    font-size: 10px;
    line-height: 1.5;
}

.login-remember {
    display: flex;
    align-items: center;
    gap: 9px;
    width: fit-content;
    color: rgba(255,255,255,.72);
    font-size: 11px;
    cursor: pointer;
}

.login-remember input {
    width: 14px;
    height: 14px;
    accent-color: #b63b6b;
    cursor: pointer;
}

.login-submit {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    width: 100%;
    min-height: 45px;
    margin-top: 2px;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 10px;
    color: white;
    background: linear-gradient(110deg,#a72c5b,#740d37);
    font-size: 11px;
    font-weight: 800;
    transition: .3s;
}

.login-submit:hover:not(:disabled) {
    transform: translateY(-2px);
    box-shadow: 0 9px 25px rgba(0,0,0,.25);
    background: linear-gradient(110deg,#bd3b6c,#8b1645);
}

.login-submit:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.login-card-footer {
    margin: 5px 0 0;
    padding-top: 14px;
    border-top: 1px solid rgba(255,255,255,.12);
    color: rgba(255,255,255,.38);
    font-size: 8px;
    font-weight: 700;
    letter-spacing: 1.5px;
    text-align: center;
}

/* LOGIN TRANSITION */

.login-dropdown-enter-active,
.login-dropdown-leave-active {
    transform-origin: top right;
    transition:
        opacity .22s ease,
        transform .28s cubic-bezier(.2,.8,.2,1);
}

.login-dropdown-enter-from,
.login-dropdown-leave-to {
    opacity: 0;
    transform: translateY(-10px) scale(.96);
}

.floating-brand:focus-visible,
.floating-login:focus-visible,
.login-submit:focus-visible,
.back-to-top:focus-visible {
    outline: 2px solid #f5dce7;
    outline-offset: 4px;
}

.navbar-enter-active,
.navbar-leave-active {
    transition: opacity .4s ease, transform .5s cubic-bezier(.2,.8,.2,1);
}

.navbar-enter-from,
.navbar-leave-to {
    opacity: 0;
    transform: translate(-50%,-25px) scale(.96);
}

/* SHARED SECTIONS */

.section {
    position: relative;
    padding: 115px 6%;
}

.section-container {
    width: 100%;
    max-width: 1200px;
    margin: auto;
}

.section-heading {
    max-width: 680px;
    margin: 0 auto 65px;
    text-align: center;
}

.eyebrow {
    display: inline-block;
    color: #a72c5b;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 3px;
}

.section-heading h2 {
    margin: 15px 0;
    color: #321321;
    font-size: clamp(32px,5vw,52px);
    font-weight: 900;
    letter-spacing: -2px;
}

.section-heading h2 span,
.suggestion-card h2 span {
    color: var(--burgundy);
}

.section-heading p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.8;
}

.reveal {
    opacity: 0;
    transform: translateY(35px);
    transition: opacity .8s ease, transform .8s cubic-bezier(.2,.8,.2,1);
}

.reveal.is-visible {
    opacity: 1;
    transform: translateY(0);
}

/* ABOUT */

.about-section {
    background:
        radial-gradient(circle at 10% 20%,rgba(121,13,53,.06),transparent 30%),
        #fffafd;
}

.about-grid {
    display: grid;
    grid-template-columns: 1fr 1.1fr;
    align-items: center;
    gap: 80px;
}

.about-visual {
    position: relative;
    display: grid;
    place-items: center;
    min-height: 430px;
    border: 1px solid #efdce5;
    border-radius: 30px;
    background: linear-gradient(145deg,#fff,#f8eaf0);
    overflow: hidden;
}

.logo-3d {
    position: relative;
    z-index: 2;
    display: grid;
    place-items: center;
    width: 190px;
    height: 190px;
    border: 1px solid rgba(121,13,53,.15);
    border-radius: 45px;
    background: rgba(255,255,255,.7);
    box-shadow: 0 30px 70px rgba(75,6,30,.14);
    animation: logoFloat 5s ease-in-out infinite;
}

.logo-3d img {
    width: 145px;
    height: 145px;
    object-fit: contain;
}

.logo-orbit {
    position: absolute;
    width: 280px;
    height: 280px;
    border: 1px solid rgba(121,13,53,.2);
    border-radius: 50%;
}

.orbit-two {
    width: 360px;
    height: 360px;
    border-style: dashed;
    animation: orbitSpin 35s linear infinite;
}

.visual-caption {
    position: absolute;
    bottom: 35px;
    color: var(--burgundy);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 3px;
}

.about-content h3 {
    margin: 15px 0;
    font-size: clamp(30px,4vw,45px);
    line-height: 1.2;
}

.about-content > p {
    color: var(--muted);
    font-size: 14px;
    line-height: 1.9;
}

.about-values {
    display: flex;
    gap: 12px;
    margin: 30px 0;
}

.about-values div {
    flex: 1;
    padding: 15px;
    border: 1px solid #efdae4;
    border-radius: 12px;
    background: white;
}

.about-values span {
    color: #b27b94;
    font-size: 10px;
}

.about-values p {
    margin: 8px 0 0;
    color: var(--burgundy);
    font-size: 12px;
    font-weight: 800;
}

.vision-card {
    margin-top: 12px;
    padding: 20px;
    border-left: 3px solid var(--burgundy);
    border-radius: 0 12px 12px 0;
    background: #f9edf2;
}

.vision-card p {
    margin-bottom: 0;
    color: #795568;
    font-size: 13px;
    line-height: 1.7;
}

/* PROGRAM */

.program-section {
    color: white;
    background:
        radial-gradient(circle at 80% 20%,rgba(190,62,111,.2),transparent 35%),
        linear-gradient(135deg,#300313,#5b0928);
}

.program-section .section-heading h2 {
    color: white;
}

.program-section .section-heading p {
    color: rgba(255,255,255,.65);
}

.program-section .eyebrow {
    color: #e7a9c3;
}

.program-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 22px;
}

.program-card {
    min-height: 300px;
    padding: 30px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 20px;
    background: rgba(255,255,255,.06);
    backdrop-filter: blur(12px);
    transition: border-color .3s, background .3s;
    transform-style: preserve-3d;
}

.program-card:hover {
    border-color: rgba(245,190,215,.6);
    background: rgba(255,255,255,.1);
}

.card-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #e8b2c8;
    font-size: 18px;
}

.card-category {
    display: block;
    margin-top: 35px;
    color: #b77c97;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.program-card h3 {
    margin: 12px 0;
    font-size: 21px;
}

.program-card p {
    color: rgba(255,255,255,.65);
    font-size: 12px;
    line-height: 1.8;
}

.card-line {
    width: 40px;
    height: 2px;
    margin-top: 25px;
    background: #e6a6c0;
    transition: width .3s;
}

.program-card:hover .card-line {
    width: 100%;
}

.interactive-card {
    will-change: transform;
}

.section-more {
    margin-top: 35px;
    color: rgba(255,255,255,.6);
    font-size: 12px;
    text-align: center;
}

/* DIVISION */

.division-section {
    background: #f9f0f4;
}

.division-grid {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 18px;
}

.division-card {
    position: relative;
    min-height: 280px;
    padding: 25px;
    border: 1px solid #edd9e3;
    border-radius: 18px;
    background: rgba(255,255,255,.85);
    box-shadow: 0 15px 35px rgba(75,6,30,.04);
    transition: border-color .3s, box-shadow .3s;
}

.division-card:hover {
    border-color: #c17a98;
    box-shadow: 0 20px 45px rgba(75,6,30,.1);
}

.division-number {
    color: #cda5b7;
    font-size: 11px;
    font-weight: 800;
}

.division-icon {
    display: grid;
    place-items: center;
    width: 52px;
    height: 52px;
    margin: 30px 0 20px;
    border-radius: 15px;
    color: white;
    background: var(--burgundy);
    font-size: 22px;
}

.division-card h3 {
    font-size: 16px;
}

.division-card p {
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.division-link {
    display: inline-block;
    margin-top: 15px;
    color: var(--burgundy);
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* INFORMATION */

.information-section {
    background: white;
}

.information-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 24px;
}

.information-card {
    overflow: hidden;
    border: 1px solid #f0dfe7;
    border-radius: 18px;
    background: white;
    transition: .35s;
}

.information-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 45px rgba(75,6,30,.1);
}

.information-image {
    position: relative;
    height: 210px;
    background: linear-gradient(135deg,#6d1539,#d18ba8);
    overflow: hidden;
}

.information-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .6s;
}

.information-card:hover img {
    transform: scale(1.08);
}

.image-number {
    position: absolute;
    right: 15px;
    bottom: 12px;
    color: white;
    font-size: 24px;
    font-weight: 900;
}

.information-content {
    padding: 23px;
}

.information-content .card-category {
    margin: 0;
    color: var(--burgundy);
}

.information-content h3 {
    min-height: 50px;
    font-size: 17px;
    line-height: 1.5;
}

.information-content p {
    color: var(--muted);
    font-size: 11px;
}

.read-more {
    display: inline-block;
    margin-top: 15px;
    color: var(--burgundy);
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
}

/* MEMBER */

.member-section {
    color: white;
    background: linear-gradient(135deg,#360416,#6b1036);
}

.member-section .section-heading h2 {
    color: white;
}

.member-section .section-heading p {
    color: rgba(255,255,255,.65);
}

.member-section .eyebrow {
    color: #e7a9c3;
}

.member-grid {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 20px;
}

.member-card {
    position: relative;
    padding: 30px 20px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 18px;
    text-align: center;
    background: rgba(255,255,255,.06);
    transition: .3s;
}

.member-card:hover {
    transform: translateY(-8px);
    background: rgba(255,255,255,.12);
}

.member-avatar {
    display: grid;
    place-items: center;
    width: 100px;
    height: 100px;
    margin: 0 auto 22px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 50%;
    background: linear-gradient(145deg,#a72c5b,#4b061e);
    font-size: 35px;
    font-weight: 900;
}

.member-position {
    color: #e5a7c1;
    font-size: 9px;
    font-weight: 800;
    letter-spacing: 2px;
}

.member-card h3 {
    margin: 12px 0;
    font-size: 15px;
}

.member-index {
    color: rgba(255,255,255,.35);
    font-size: 10px;
}

/* EVENTS */

.events-section {
    background: #fffafd;
}

.event-feature {
    padding: 45px;
    border-radius: 24px;
    color: white;
    background:
        radial-gradient(circle at 90% 20%,rgba(230,166,192,.2),transparent 35%),
        linear-gradient(120deg,#360416,#790d35);
    box-shadow: 0 25px 60px rgba(75,6,30,.15);
}

.event-feature .eyebrow {
    color: #eab4ca;
}

.event-feature h3 {
    margin: 15px 0;
    font-size: clamp(25px,4vw,38px);
}

.event-feature-content p {
    max-width: 600px;
    color: rgba(255,255,255,.7);
    font-size: 13px;
    line-height: 1.8;
}

.countdown {
    display: flex;
    gap: 15px;
    margin-top: 35px;
}

.countdown div {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 85px;
    padding: 15px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 12px;
    background: rgba(255,255,255,.08);
}

.countdown strong {
    font-size: 28px;
}

.countdown span {
    margin-top: 5px;
    color: #eab4ca;
    font-size: 8px;
    letter-spacing: 1px;
}

.countdown-note {
    color: rgba(255,255,255,.5);
    font-size: 10px;
}

.event-list {
    display: grid;
    gap: 15px;
    margin-top: 25px;
}

.event-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding: 25px;
    border: 1px solid #efdae4;
    border-radius: 15px;
    background: white;
    transition: .3s;
}

.event-card:hover {
    border-color: #bd7895;
    transform: translateX(5px);
}

.event-status {
    color: var(--burgundy);
    font-size: 9px;
    font-weight: 900;
    letter-spacing: 2px;
}

.event-card h3 {
    margin: 8px 0;
    font-size: 16px;
}

.event-card p,
.event-date {
    color: var(--muted);
    font-size: 11px;
}

/* GALLERY */

.gallery-section {
    background: #f9f0f4;
}

.gallery-filters {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 35px;
}

.gallery-filters button {
    padding: 10px 20px;
    border: 1px solid #e9cbd9;
    border-radius: 30px;
    color: var(--burgundy);
    background: white;
    font-size: 11px;
    transition: .25s;
}

.gallery-filters button.active,
.gallery-filters button:hover {
    color: white;
    background: var(--burgundy);
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 15px;
}

.gallery-item {
    position: relative;
    height: 260px;
    padding: 0;
    overflow: hidden;
    border: 0;
    border-radius: 15px;
    background: linear-gradient(135deg,#6d1539,#d18ba8);
}

.gallery-item img {
    position: absolute;
    inset: 0;
    z-index: 1;
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform .5s;
}

.gallery-placeholder {
    position: absolute;
    inset: 0;
    z-index: 0;
    display: none;
    place-items: center;
    color: white;
    font-size: 13px;
    font-weight: 800;
}

.gallery-overlay {
    position: absolute;
    inset: 0;
    z-index: 2;
    display: grid;
    place-items: center;
    color: white;
    background: rgba(57,4,25,.65);
    opacity: 0;
    transition: .3s;
    font-size: 11px;
    letter-spacing: 2px;
}

.gallery-item:hover img {
    transform: scale(1.1);
}

.gallery-item:hover .gallery-overlay {
    opacity: 1;
}

/* SUGGESTION */

.suggestion-section {
    background: white;
}

.suggestion-card {
    padding: 75px 30px;
    border: 1px solid #efd7e2;
    border-radius: 25px;
    text-align: center;
    background:
        radial-gradient(circle at 50% 0%,rgba(167,44,91,.12),transparent 60%),
        #fffafd;
}

.suggestion-card h2 {
    margin: 18px 0;
    font-size: clamp(30px,5vw,48px);
    font-weight: 900;
}

.suggestion-card p {
    max-width: 550px;
    margin: 0 auto 30px;
    color: var(--muted);
    font-size: 13px;
    line-height: 1.8;
}

.suggestion-button {
    display: inline-flex;
    padding: 15px 25px;
    border-radius: 12px;
    color: white;
    background: var(--burgundy);
    text-decoration: none;
    font-size: 12px;
    font-weight: 800;
    transition: .3s;
}

.suggestion-button:hover {
    transform: translateY(-4px);
    background: #9c1b4c;
    box-shadow: 0 15px 30px rgba(75,6,30,.2);
}

/* FOOTER */

.main-footer {
    padding: 80px 6% 25px;
    color: white;
    background: #25020f;
}

.footer-container {
    max-width: 1200px;
    margin: auto;
}

.footer-partnership {
    padding-bottom: 50px;
    text-align: center;
    border-bottom: 1px solid rgba(255,255,255,.13);
}

.footer-logos {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 18px;
}

.footer-logos img {
    width: 65px;
    height: 65px;
    object-fit: contain;
}

.footer-logos span {
    color: #e5a7c1;
    font-size: 25px;
}

.footer-partnership h2 {
    margin: 20px 0 10px;
    font-size: 30px;
    letter-spacing: 3px;
}

.footer-partnership h2 span {
    color: #e5a7c1;
}

.footer-partnership p {
    color: rgba(255,255,255,.6);
    font-size: 12px;
}

.footer-columns {
    display: grid;
    grid-template-columns: repeat(3,1fr);
    gap: 40px;
    padding: 45px 0;
}

.footer-columns h3 {
    color: #e7a9c3;
    font-size: 11px;
    letter-spacing: 2px;
}

.footer-columns p,
.footer-columns a,
.footer-placeholder {
    display: block;
    margin: 12px 0;
    color: rgba(255,255,255,.65);
    font-size: 11px;
    text-decoration: none;
}

.footer-columns a:hover {
    color: white;
}

.footer-placeholder {
    color: rgba(255,255,255,.35);
    font-size: 9px;
}

.footer-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-top: 22px;
    border-top: 1px solid rgba(255,255,255,.13);
    color: rgba(255,255,255,.45);
    font-size: 9px;
    letter-spacing: 1px;
}

.footer-bottom button {
    border: 0;
    color: #e7a9c3;
    background: transparent;
    font-size: 9px;
    font-weight: 800;
}

/* BACK TO TOP */

.back-to-top {
    position: fixed;
    right: 25px;
    bottom: 25px;
    z-index: 45;
    display: grid;
    place-items: center;
    width: 48px;
    height: 48px;
    border: 1px solid rgba(255,255,255,.3);
    border-radius: 50%;
    color: white;
    background: var(--burgundy);
    box-shadow: 0 10px 25px rgba(75,6,30,.2);
    font-size: 20px;
    transition: .3s;
}

.back-to-top:hover {
    transform: translateY(-5px);
    background: #9c1b4c;
}

/* LIGHTBOX */

.gallery-lightbox {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 25px;
    padding: 30px;
    color: white;
    background: rgba(20,0,9,.94);
    backdrop-filter: blur(15px);
}

.lightbox-content {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 15px;
    max-width: 85%;
    max-height: 85%;
}

.lightbox-content img {
    max-width: 100%;
    max-height: 75vh;
    border-radius: 12px;
    object-fit: contain;
}

.lightbox-content span {
    font-size: 12px;
}

.lightbox-close,
.lightbox-arrow {
    display: grid;
    place-items: center;
    border: 1px solid rgba(255,255,255,.25);
    border-radius: 50%;
    color: white;
    background: rgba(255,255,255,.1);
    transition: .25s;
}

.lightbox-close {
    position: absolute;
    top: 25px;
    right: 25px;
    width: 45px;
    height: 45px;
    font-size: 28px;
}

.lightbox-arrow {
    width: 45px;
    height: 45px;
    flex-shrink: 0;
    font-size: 30px;
}

.lightbox-close:hover,
.lightbox-arrow:hover {
    background: var(--burgundy);
}

.lightbox-enter-active,
.lightbox-leave-active {
    transition: opacity .3s;
}

.lightbox-enter-from,
.lightbox-leave-to {
    opacity: 0;
}

/* ANIMATIONS */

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
    0%,100% {
        transform: translateY(0) rotate(0);
    }

    50% {
        transform: translateY(-10px) rotate(15deg);
    }
}

@keyframes logoFloat {
    0%,100% {
        transform: translateY(0) rotateY(-8deg);
    }

    50% {
        transform: translateY(-12px) rotateY(8deg);
    }
}

@keyframes orbitSpin {
    to {
        transform: rotate(360deg);
    }
}

@keyframes campusZoom {
    from {
        transform: scale(1.03);
    }

    to {
        transform: scale(1.1);
    }
}

@keyframes statusPulse {
    0%,100% {
        opacity: 1;
        box-shadow: 0 0 12px #f0b8d0;
    }

    50% {
        opacity: .5;
        box-shadow: 0 0 4px #f0b8d0;
    }
}

@keyframes arrowBounce {
    0%,100% {
        transform: translateY(0);
    }

    50% {
        transform: translateY(7px);
    }
}

/* RESPONSIVE */

@media (max-width: 900px) {
    .about-grid {
        gap: 40px;
    }

    .division-grid {
        grid-template-columns: repeat(2,1fr);
    }

    .member-grid {
        grid-template-columns: repeat(2,1fr);
    }
}

@media (max-width: 650px) {
    .section {
        padding: 80px 6%;
    }

    .landing-header {
        padding: 24px 6%;
    }

    .brand-logos img {
        width: 36px;
        height: 36px;
    }

    .brand-logos img:last-child {
        width: 43px;
        height: 43px;
    }

    .brand-text h3 {
        font-size: 16px;
    }

    .brand-text p,
    .header-status {
        display: none;
    }

    .hero-content {
        padding: 45px 6% 55px;
    }

    .hero-copy h1 {
        font-size: clamp(55px,14vw,85px);
        letter-spacing: -5px;
    }

    .hero-star {
        right: -30px;
        font-size: 23px;
    }

    .hero-copy h2 {
        font-size: clamp(23px,6vw,34px);
    }

    .landing-footer {
        padding: 18px 6%;
        font-size: 8px;
    }

    .landing-footer span:last-child {
        display: none;
    }

    .scroll-indicator {
        display: none;
    }

    .floating-navbar {
        top: 10px;
        width: 94%;
        min-height: 62px;
        padding: 8px 10px;
        border-radius: 15px;
    }

    .floating-brand {
        gap: 5px;
    }

    .floating-brand img {
        width: 29px;
        height: 29px;
    }

    .floating-brand span {
        margin-left: 3px;
        font-size: 14px;
        letter-spacing: 1px;
    }

    .floating-login {
        gap: 7px;
        min-height: 40px;
        padding: 10px 12px;
        font-size: 10px;
    }

    .login-card {
        top: calc(100% + 12px);
        right: 0;
        width: min(350px, calc(100vw - 30px));
        padding: 22px;
    }

    .about-grid {
        grid-template-columns: 1fr;
    }

    .about-visual {
        min-height: 320px;
    }

    .program-grid,
    .information-grid {
        grid-template-columns: 1fr;
    }

    .division-grid {
        grid-template-columns: 1fr 1fr;
    }

    .member-grid {
        grid-template-columns: 1fr 1fr;
    }

    .gallery-grid {
        grid-template-columns: 1fr 1fr;
        gap: 10px;
    }

    .gallery-item {
        height: 170px;
    }

    .event-feature {
        padding: 28px 20px;
    }

    .countdown {
        gap: 7px;
        flex-wrap: wrap;
    }

    .countdown div {
        flex: 1;
        min-width: 65px;
        padding: 12px 5px;
    }

    .countdown strong {
        font-size: 22px;
    }

    .event-card {
        align-items: flex-start;
        flex-direction: column;
    }

    .footer-columns {
        grid-template-columns: 1fr;
        gap: 20px;
    }

    .footer-bottom {
        align-items: flex-start;
        flex-direction: column;
    }

    .gallery-lightbox {
        gap: 10px;
        padding: 15px;
    }

    .lightbox-arrow {
        width: 35px;
        height: 35px;
    }
}

@media (max-width: 380px) {
    .floating-brand span {
        font-size: 12px;
    }

    .floating-login {
        padding: 10px;
        font-size: 9px;
    }

    .division-grid,
    .member-grid {
        grid-template-columns: 1fr;
    }

    .gallery-item {
        height: 145px;
    }

    .hero-copy h1 {
        font-size: 52px;
    }

    .login-card {
        width: min(330px, calc(100vw - 24px));
        padding: 19px;
    }
}

/* ACCESSIBILITY */

@media (prefers-reduced-motion: reduce) {
    *,
    *::before,
    *::after {
        scroll-behavior: auto !important;
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }

    .reveal {
        opacity: 1;
        transform: none;
    }
}


/* MEMBER ORGANIZATION INTERACTION */
.member-lead-grid {
    display: flex;
    justify-content: center;
    margin: 0 auto 48px;
}
.member-lead-card {
    width: min(100%, 420px);
}
.member-subheading {
    margin: 0 auto 32px;
    text-align: center;
}
.member-subheading h3 {
    margin: 12px 0;
    color: white;
    font-size: clamp(25px, 4vw, 36px);
    letter-spacing: -1px;
}
.member-subheading h3 span { color: #e7a9c3; }
.member-subheading p {
    color: rgba(255,255,255,.62);
    font-size: 13px;
}
.member-card {
    padding: 0;
    overflow: hidden;
}
.member-card-trigger {
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
    padding: 30px 20px;
    border: 0;
    color: white;
    text-align: center;
    background: transparent;
}
.member-card-trigger h3 {
    margin: 12px 0;
    font-size: 15px;
    font-weight: 500;
}
.member-card-trigger .member-index {
    margin-top: 10px;
    color: rgba(255,255,255,.45);
    font-size: 9px;
    letter-spacing: 1px;
}
.member-card-open {
    border-color: rgba(231,169,195,.55);
    background: rgba(255,255,255,.1);
}
.member-detail-list {
    display: grid;
    gap: 0;
    padding: 0 16px 16px;
}
.member-detail-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px 10px;
    border-top: 1px solid rgba(255,255,255,.12);
    text-align: left;
}
.member-detail-avatar {
    flex: 0 0 34px;
    display: grid;
    place-items: center;
    width: 34px;
    height: 34px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    color: #fff;
    background: linear-gradient(145deg,#a72c5b,#4b061e);
    font-size: 12px;
    font-weight: 700;
}
.member-detail-item div {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}
.member-detail-item strong {
    color: rgba(255,255,255,.92);
    font-size: 11px;
    font-weight: 600;
    overflow-wrap: anywhere;
}
.member-detail-item small {
    color: #e5a7c1;
    font-size: 9px;
    letter-spacing: .4px;
}
.member-expand-enter-active,
.member-expand-leave-active {
    transition: opacity .25s ease, transform .3s ease;
}
.member-expand-enter-from,
.member-expand-leave-to {
    opacity: 0;
    transform: translateY(-8px);
}
.member-card-trigger:focus-visible {
    outline: 2px solid #f5dce7;
    outline-offset: -5px;
}
@media (max-width: 900px) {
    .member-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
}
@media (max-width: 560px) {
    .member-grid { grid-template-columns: 1fr; }
    .member-lead-card { width: 100%; }
    .member-card-trigger { padding: 25px 16px; }
}


/* FOCUS MODE — kartu ketua tetap, roster muncul di sisi */
.member-focus-active .section-heading,
.member-focus-active .member-subheading,
.member-focus-active .member-lead-grid:not(:has(.focus-active-card)),
.member-focus-active .member-grid:not(:has(.focus-active-card)) {
    transition: filter .35s ease, opacity .35s ease;
    filter: blur(7px);
    opacity: .38;
    pointer-events: none;
}
.member-focus-active .focus-active-card {
    position: fixed !important;
    z-index: 102 !important;
    top: 50% !important;
    left: clamp(24px, 20vw, 300px) !important;
    width: min(340px, calc(100vw - 40px)) !important;
    max-height: 78vh;
    overflow: hidden;
    margin: 0 !important;
    transform: translate(-50%, -50%) !important;
    border-color: rgba(231,169,195,.75);
    background: rgba(65, 7, 31, .96);
    box-shadow: 0 30px 90px rgba(0,0,0,.45), 0 0 0 1px rgba(231,169,195,.12);
}
.member-focus-active .focus-active-card:hover {
    transform: translate(-50%, -50%) !important;
}
.member-focus-active .focus-active-card .member-card-trigger {
    padding: 32px 22px;
}
.member-focus-active .focus-active-card .member-avatar {
    width: 112px;
    height: 112px;
}
.member-focus-overlay {
    position: fixed;
    inset: 0;
    z-index: 100;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding: clamp(20px, 5vw, 70px);
    background: rgba(15, 0, 7, .42);
    backdrop-filter: blur(9px);
    -webkit-backdrop-filter: blur(9px);
}
.member-roster-panel {
    position: relative;
    width: min(470px, 48vw);
    max-height: min(78vh, 760px);
    overflow: hidden;
    padding: 38px 34px 28px;
    border: 1px solid rgba(231,169,195,.3);
    border-radius: 24px;
    color: #fff;
    background: linear-gradient(145deg, rgba(76,9,37,.97), rgba(31,2,14,.98));
    box-shadow: 0 30px 100px rgba(0,0,0,.5);
}
.member-roster-close {
    position: absolute;
    top: 15px;
    right: 17px;
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    color: white;
    background: rgba(255,255,255,.07);
    font-size: 25px;
    cursor: pointer;
    transition: .25s;
}
.member-roster-close:hover { background: #8d1747; transform: rotate(90deg); }
.member-roster-eyebrow {
    color: #e7a9c3;
    font-size: 10px;
    letter-spacing: 2.5px;
    font-weight: 800;
}
.member-roster-panel h3 {
    max-width: 90%;
    margin: 14px 0 8px;
    color: white;
    font-size: clamp(20px, 2.3vw, 30px);
    line-height: 1.15;
    letter-spacing: -1px;
}
.member-roster-lead {
    margin: 0;
    color: rgba(255,255,255,.55);
    font-size: 12px;
}
.member-roster-divider {
    height: 1px;
    margin: 24px 0 8px;
    background: linear-gradient(90deg, rgba(231,169,195,.55), transparent);
}
.member-roster-list {
    display: grid;
    gap: 0;
    max-height: calc(78vh - 230px);
    overflow-y: auto;
    padding-right: 5px;
}
.member-roster-person {
    display: grid;
    grid-template-columns: 26px 42px minmax(0,1fr);
    align-items: center;
    gap: 13px;
    padding: 15px 7px;
    border-bottom: 1px solid rgba(255,255,255,.09);
    opacity: 0;
    animation: rosterSlideIn .55s cubic-bezier(.2,.75,.25,1) forwards;
    animation-delay: var(--roster-delay, 0ms);
}
.member-roster-number {
    color: rgba(231,169,195,.5);
    font-size: 10px;
    font-variant-numeric: tabular-nums;
}
.member-roster-avatar {
    display: grid;
    place-items: center;
    width: 42px;
    height: 42px;
    border: 1px solid rgba(255,255,255,.2);
    border-radius: 50%;
    color: white;
    background: linear-gradient(145deg,#a72c5b,#4b061e);
    font-size: 14px;
    font-weight: 800;
}
.member-roster-person > div {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}
.member-roster-person strong {
    color: rgba(255,255,255,.95);
    font-size: 12px;
    font-weight: 600;
    overflow-wrap: anywhere;
}
.member-roster-person small {
    color: #e5a7c1;
    font-size: 10px;
}
.member-roster-hint {
    display: block;
    margin-top: 20px;
    color: rgba(255,255,255,.32);
    font-size: 8px;
    letter-spacing: 1.3px;
    text-align: right;
}
@keyframes rosterSlideIn {
    from { opacity: 0; transform: translateY(-18px); }
    to { opacity: 1; transform: translateY(0); }
}
.roster-focus-enter-active, .roster-focus-leave-active {
    transition: opacity .3s ease;
}
.roster-focus-enter-from, .roster-focus-leave-to { opacity: 0; }
@media (max-width: 760px) {
    .member-focus-active .focus-active-card {
        top: 17% !important;
        left: 50% !important;
        width: min(280px, calc(100vw - 36px)) !important;
        transform: translate(-50%, -10%) !important;
    }
    .member-focus-active .focus-active-card:hover {
        transform: translate(-50%, -10%) !important;
    }
    .member-focus-active .focus-active-card .member-card-trigger {
        padding: 18px 15px;
    }
    .member-focus-active .focus-active-card .member-avatar {
        width: 65px;
        height: 65px;
        margin-bottom: 12px;
        font-size: 25px;
    }
    .member-focus-active .focus-active-card .member-card-trigger h3 {
        margin: 8px 0;
        font-size: 13px;
    }
    .member-focus-overlay {
        align-items: flex-end;
        justify-content: center;
        padding: 16px;
    }
    .member-roster-panel {
        width: 100%;
        max-height: 58vh;
        padding: 24px 20px 18px;
        border-radius: 20px;
    }
    .member-roster-panel h3 { font-size: 21px; }
    .member-roster-list { max-height: calc(58vh - 170px); }
    .member-roster-person { padding: 11px 4px; }
    .member-roster-hint { margin-top: 12px; }
}


/* FOCUS MODE refinement: adjacent panel + natural motion + safe close */
.member-focus-active .section-heading,
.member-focus-active .member-subheading,
.member-focus-active .member-lead-grid,
.member-focus-active .member-grid {
    filter: none !important;
    opacity: 1 !important;
    pointer-events: auto !important;
}
.member-focus-active .member-card:not(.focus-active-card) {
    filter: blur(6px);
    opacity: .28;
    pointer-events: none;
    transition: filter .24s ease, opacity .24s ease;
}
.member-focus-active .section-heading,
.member-focus-active .member-subheading {
    filter: blur(5px) !important;
    opacity: .35 !important;
    transition: filter .24s ease, opacity .24s ease;
}
/* selected card is lifted out visually and never inherits a blurred parent */
.member-focus-active .focus-active-card {
    z-index: 120 !important;
    left: clamp(24px, 20vw, 300px) !important;
    width: min(340px, calc(100vw - 40px)) !important;
    transition: box-shadow .25s ease, border-color .25s ease !important;
}
.member-focus-overlay {
    z-index: 110;
    display: block;
    padding: 0;
    background: rgba(12, 0, 6, .28);
    backdrop-filter: blur(3px);
    -webkit-backdrop-filter: blur(3px);
}
.member-roster-panel {
    position: fixed;
    top: 50%;
    left: calc(clamp(24px, 20vw, 300px) + 190px);
    transform: translateY(-50%);
    width: min(440px, calc(100vw - clamp(24px, 20vw, 300px) - 230px));
    max-height: 78vh;
    padding: 32px 28px 24px;
    animation: rosterPanelIn .28s ease-out both;
}
.member-roster-person {
    opacity: 0;
    animation: rosterSlideIn .32s ease-out forwards;
    animation-delay: calc(var(--roster-delay, 0ms) * .45);
}
@keyframes rosterPanelIn {
    from { opacity: 0; transform: translate(10px, -50%); }
    to { opacity: 1; transform: translate(0, -50%); }
}
@keyframes rosterSlideIn {
    from { opacity: 0; transform: translateY(7px); }
    to { opacity: 1; transform: translateY(0); }
}
.roster-focus-enter-active, .roster-focus-leave-active {
    transition: opacity .22s ease;
}
.roster-focus-enter-from, .roster-focus-leave-to { opacity: 0; }
/* Divisi terakhir tetap seimbang di tengah baris */
@media (min-width: 901px) {
    .member-grid > .member-card:last-child:nth-child(odd) {
        grid-column: 2 / 4;
        width: 50%;
        justify-self: center;
    }
}
@media (max-width: 900px) {
    .member-roster-panel {
        left: auto;
        right: 24px;
        width: min(420px, calc(100vw - 48px));
    }
}
@media (max-width: 760px) {
    .member-focus-active .focus-active-card {
        top: 17% !important;
        left: 50% !important;
        width: min(280px, calc(100vw - 36px)) !important;
        transform: translate(-50%, -10%) !important;
    }
    .member-focus-active .focus-active-card:hover {
        transform: translate(-50%, -10%) !important;
    }
    .member-focus-overlay {
        display: flex;
        align-items: flex-end;
        justify-content: center;
        padding: 16px;
    }
    .member-roster-panel {
        position: relative;
        top: auto;
        left: auto;
        right: auto;
        transform: none;
        width: 100%;
        max-height: 58vh;
        padding: 24px 20px 18px;
        animation: rosterPanelMobileIn .25s ease-out both;
    }
    @keyframes rosterPanelMobileIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }
}


/* ROSTER REFINEMENT: roster menyatu dengan ruang di samping kartu, bukan kartu/panel baru */
.member-roster-panel {
    background: transparent !important;
    border: 0 !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    padding: 30px 0 24px 24px !important;
    overflow: visible !important;
    transform-origin: left center;
}
.member-roster-panel h3 { text-shadow: 0 8px 35px rgba(0,0,0,.45); }
.member-roster-divider { margin: 20px 0 8px; }
.member-roster-list { max-height: min(68vh, 650px); padding-right: 12px; }
.member-roster-person {
    border-bottom-color: rgba(231,169,195,.12);
    animation: rosterFromLeader .48s cubic-bezier(.2,.75,.25,1) forwards;
    animation-delay: calc(var(--roster-delay, 0ms) * .55);
}
@keyframes rosterFromLeader {
    from { opacity: 0; transform: translate(-24px, -8px) scale(.98); }
    to { opacity: 1; transform: translate(0, 0) scale(1); }
}
.member-roster-close { position: fixed; top: 22px; right: 24px; z-index: 130; }
@media (max-width: 900px) {
    .member-roster-panel { padding: 24px 0 18px 18px !important; }
}
@media (max-width: 760px) {
    .member-roster-panel {
        background: transparent !important; border: 0 !important; box-shadow: none !important;
        padding: 18px 0 10px !important; max-height: 54vh; overflow: visible !important;
    }
    .member-roster-close { top: 14px; right: 14px; }
    .member-roster-list { max-height: 38vh; }
    .member-roster-person { animation-name: rosterFromLeaderMobile; }
    @keyframes rosterFromLeaderMobile {
        from { opacity: 0; transform: translateY(-14px); }
        to { opacity: 1; transform: translateY(0); }
    }
}
/* FIX POPUP CLOSE: kartu utama selalu tetap terlihat setelah fokus ditutup */
.member-section .member-card.reveal { opacity: 1 !important; transform: none !important; visibility: visible !important; }
.member-section .member-card.reveal.is-visible { opacity: 1 !important; transform: none !important; visibility: visible !important; }


/* FIX FINAL: kartu ketua tetap di posisi layout aslinya (tidak dipindah ke kiri/bawah) */
.member-focus-active .focus-active-card {
  position: relative !important;
  top: auto !important;
  left: auto !important;
  width: auto !important;
  max-height: none !important;
  overflow: visible !important;
  margin: 0 !important;
  transform: none !important;
  transition: none !important;
  z-index: 121 !important;
}
.member-focus-active .focus-active-card:hover { transform: none !important; }
.member-focus-active .focus-active-card .member-card-trigger { padding: 24px 20px; }
.member-focus-active .focus-active-card .member-avatar { width: 96px; height: 96px; }
.member-roster-panel {
  background: transparent !important;
  border: 0 !important;
  border-radius: 0 !important;
  box-shadow: none !important;
  transform-origin: left center;
}
@media (max-width: 760px) {
  .member-focus-active .focus-active-card { top:auto !important; left:auto !important; transform:none !important; width:auto !important; }
  .member-focus-active .focus-active-card:hover { transform:none !important; }
}

/* FINAL FIX: roster follows member section scroll; no fixed/floating card */
.member-section { position: relative; }
.member-focus-active .focus-active-card {
  position: relative !important; top: auto !important; left: auto !important;
  width: auto !important; max-height: none !important; overflow: visible !important;
  margin: 0 !important; transform: none !important; z-index: 5 !important;
}
.member-focus-active .focus-active-card:hover { transform: none !important; }
.member-focus-active .focus-active-card .member-card-trigger { padding: inherit; }
.member-focus-overlay {
  position: absolute !important; inset: 0 !important; z-index: 20 !important;
  display: block !important; padding: 0 !important;
  background: rgba(12,0,6,.22) !important;
  backdrop-filter: blur(5px); -webkit-backdrop-filter: blur(5px);
}
.member-roster-panel {
  position: absolute !important; top: 0 !important; left: 52% !important; right: auto !important;
  transform: none !important; width: min(440px, 46%) !important;
  max-height: 75vh !important; overflow: visible !important;
  padding: 12px 0 !important; border: 0 !important; border-radius: 0 !important;
  background: transparent !important; box-shadow: none !important;
  animation: rosterFromSide .45s cubic-bezier(.2,.75,.25,1) both;
}
.member-roster-list { max-height: none !important; overflow: visible !important; }
.member-roster-person { animation: rosterRowFromSide .42s ease both !important; animation-delay: var(--roster-delay,0ms) !important; }
@keyframes rosterFromSide { from { opacity:0; transform:translateX(-24px) !important; } to { opacity:1; transform:translateX(0) !important; } }
@keyframes rosterRowFromSide { from { opacity:0; transform:translateX(-18px); } to { opacity:1; transform:translateX(0); } }
@media(max-width:760px) {
 .member-roster-panel { left: 0 !important; top: 100% !important; width: 100% !important; padding: 18px 0 !important; }
 .member-focus-overlay { overflow: visible !important; }
}

/* DEFINITIVE FOCUS LAYOUT: keep selected card in document flow; overlay belongs to member section */
.member-section { position: relative !important; }
.member-focus-active .focus-active-card {
  position: relative !important; top:auto !important; left:auto !important;
  width:auto !important; max-height:none !important; margin:0 !important;
  transform:none !important; overflow:visible !important;
  z-index:125 !important; isolation:isolate;
}
.member-focus-active .focus-active-card:hover { transform:none !important; }
.member-focus-active .focus-active-card .member-card-trigger { padding:inherit !important; }
.member-focus-active .focus-active-card .member-avatar { width:inherit; height:inherit; }
.member-focus-overlay {
  position:absolute !important; inset:0 !important; z-index:110 !important;
  display:block !important; padding:0 !important; overflow:visible !important;
  background:rgba(15,0,7,.30) !important;
  backdrop-filter:blur(7px) !important; -webkit-backdrop-filter:blur(7px) !important;
  pointer-events:auto;
}
/* card stays above blur overlay, roster is a transparent plain list on its right */
.member-focus-active .focus-active-card { z-index:125 !important; }
.member-roster-panel {
  position:absolute !important; top:clamp(24px,8vh,90px) !important;
  right:clamp(24px,7vw,110px) !important; left:auto !important;
  width:min(480px,43%) !important; max-height:none !important;
  overflow:visible !important; transform:none !important;
  padding:18px 0 24px 24px !important; margin:0 !important;
  background:transparent !important; border:0 !important; border-radius:0 !important;
  box-shadow:none !important; backdrop-filter:none !important;
  animation:rosterRightIn .45s cubic-bezier(.2,.75,.25,1) both !important;
}
.member-roster-list { max-height:none !important; overflow:visible !important; display:block !important; }
.member-roster-person { display:grid !important; opacity:1 !important;
  animation:rosterRowRightIn .45s ease both !important;
  animation-delay:var(--roster-delay,0ms) !important; }
.member-roster-close { position:fixed !important; top:22px !important; right:24px !important; z-index:140 !important; }
@keyframes rosterRightIn { from {opacity:0;transform:translateX(-28px)} to {opacity:1;transform:translateX(0)} }
@keyframes rosterRowRightIn { from {opacity:0;transform:translateX(-20px)} to {opacity:1;transform:translateX(0)} }
@media(max-width:760px) {
 .member-focus-overlay { position:absolute !important; inset:0 !important; overflow:visible !important; }
 .member-roster-panel { top:100% !important; right:0 !important; left:0 !important;
   width:100% !important; padding:22px 0 !important; }
 .member-roster-close { top:14px !important; right:14px !important; }
}


/* ===== CLEAN FINAL PATCH: preserve card geometry, attach roster to section scroll ===== */
.member-section { position: relative !important; isolation: isolate; }
.member-focus-active .member-lead-grid,
.member-focus-active .member-grid { position: relative !important; z-index: 1 !important; }
.member-focus-active .focus-active-card {
  position: relative !important; inset: auto !important;
  left: auto !important; top: auto !important; right: auto !important; bottom: auto !important;
  width: auto !important; max-width: none !important; max-height: none !important;
  margin: 0 !important; transform: none !important; overflow: visible !important;
  z-index: 130 !important; filter: none !important; opacity: 1 !important;
}
.member-focus-active .focus-active-card:hover,
.member-focus-active .focus-active-card .member-card-trigger:hover { transform: none !important; }
.member-focus-active .focus-active-card .member-card-trigger { padding: inherit !important; }
.member-focus-active .focus-active-card .member-avatar { width: inherit !important; height: inherit !important; }
.member-focus-active .member-card:not(.focus-active-card) {
  filter: blur(6px) !important; opacity: .28 !important; pointer-events:none !important;
}
.member-focus-overlay {
  position:absolute !important; inset:0 !important; z-index:110 !important;
  display:block !important; padding:0 !important; overflow:visible !important;
  background:rgba(15,0,7,.28) !important;
  backdrop-filter:blur(6px) !important; -webkit-backdrop-filter:blur(6px) !important;
}
.member-roster-panel {
  position:absolute !important; top:clamp(160px,30%,300px) !important;
  left:52% !important; right:4% !important; width:auto !important;
  max-height:none !important; overflow:visible !important; transform:none !important;
  padding:0 0 24px 24px !important; margin:0 !important;
  background:transparent !important; border:0 !important; border-radius:0 !important;
  box-shadow:none !important; animation:rosterAttachIn .42s ease both !important;
}
.member-roster-list { display:block !important; max-height:none !important; overflow:visible !important; }
.member-roster-person { opacity:1 !important; animation:rosterRowsAttach .4s ease both !important;
  animation-delay:var(--roster-delay,0ms) !important; }
.member-roster-close { position:fixed !important; top:22px !important; right:24px !important; z-index:150 !important; }
@keyframes rosterAttachIn { from {opacity:0;transform:translateX(-24px)} to {opacity:1;transform:translateX(0)} }
@keyframes rosterRowsAttach { from {opacity:0;transform:translateX(-16px)} to {opacity:1;transform:translateX(0)} }
@media(max-width:760px) {
 .member-roster-panel { top:100% !important; left:0 !important; right:0 !important; padding:20px 0 !important; }
 .member-focus-overlay { overflow:visible !important; }
}
</style>

<style>
/* STATIC MEMBER ROSTERS: no popup/focus interactions */
.member-static-grid .member-card { display:flex !important; flex-direction:column !important; align-items:stretch !important; }
.member-static-grid .member-card {
    --tilt-x: 0deg;
    --tilt-y: 0deg;
    --glow-x: 50%;
    --glow-y: 50%;
    transform: perspective(900px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y));
    transform-style: preserve-3d;
    transition: transform .22s ease, background .3s, border-color .3s;
    background-image: radial-gradient(circle at var(--glow-x) var(--glow-y), rgba(190, 54, 105, .16), transparent 42%);
    will-change: transform;
}
.member-static-grid .member-card:hover {
    transform: perspective(900px) rotateX(var(--tilt-x)) rotateY(var(--tilt-y)) translateY(-5px);
    border-color: rgba(231,169,195,.38);
}
@media (prefers-reduced-motion: reduce) {
    .member-static-grid .member-card { transition: none; }
}
.member-static-trigger { cursor:default !important; pointer-events:none !important; }
.member-roster-static { position:static !important; display:block !important; width:100% !important; max-height:none !important; overflow:visible !important; margin-top:24px !important; padding:0 22px 24px !important; background:transparent !important; border:0 !important; box-shadow:none !important; backdrop-filter:none !important; }
.member-roster-static .member-roster-person { display:grid !important; grid-template-columns:28px 38px minmax(0,1fr) !important; align-items:center !important; gap:14px !important; padding:14px 0 !important; opacity:1 !important; transform:none !important; animation:none !important; border-bottom:1px solid rgba(255,255,255,.09); }
.member-roster-static .member-roster-person strong { display:block; }
.member-roster-static .member-roster-person small { display:block; margin-top:5px; }
.member-roster-static .member-roster-divider { margin:14px 0 4px; }
.member-focus-overlay,.member-roster-panel,.member-roster-close { display:none !important; }
.member-focus-active .member-card { transform:none !important; filter:none !important; opacity:1 !important; }
</style>


<style>
/* COMPACT CARD TUNING */
.member-static-grid .member-card-trigger { padding: 22px 16px 18px !important; }
.member-static-grid .member-avatar { width: 82px !important; height: 82px !important; margin-bottom: 15px !important; font-size: 29px !important; }
.member-static-grid .member-card-trigger h3 { margin: 9px 0 !important; font-size: 14px !important; }
.member-static-grid .member-card-trigger .member-index { margin-top: 7px !important; }
.member-static-grid .member-roster-static { margin-top: 15px !important; padding: 0 18px 16px !important; }
.member-static-grid .member-roster-static .member-roster-eyebrow { font-size: 9px !important; letter-spacing: 1.5px !important; }
.member-static-grid .member-roster-static .member-roster-divider { margin: 10px 0 3px !important; }
.member-static-grid .member-roster-static .member-roster-person { padding: 10px 0 !important; gap: 10px !important; grid-template-columns: 24px 34px minmax(0,1fr) !important; }
.member-static-grid .member-roster-static .member-roster-avatar { width: 34px !important; height: 34px !important; }
@media (max-width: 760px) {
 .member-static-grid .member-card-trigger { padding: 20px 14px 16px !important; }
 .member-static-grid .member-roster-static { padding: 0 14px 14px !important; }
}
</style>

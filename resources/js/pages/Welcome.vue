<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';

defineProps<{
    previewUrl: string;
}>();

/* ─────────────────────────────────────────────────────────
   CONTENT
   ───────────────────────────────────────────────────────── */

type Single = {
    title: string;
    subtitle?: string;
    cat: string;
    runtime: string;
    caption: string;
    rotate: string;
    artwork: string;
    apple: string;
    spotify: string;
};

const singles: Single[] = [
    {
        title: 'Ode to AI',
        subtitle: '(Acoustic)',
        cat: 'PB-S05',
        runtime: '3:14',
        caption: 'unplugged version, same dread',
        rotate: '-3deg',
        artwork: '/artwork/ode-to-ai-acoustic.jpg',
        apple: 'https://music.apple.com/gb/album/ode-to-ai-acoustic-single/6772378626',
        spotify: 'https://open.spotify.com/album/746zrye7pG4WqArL3YXiIX',
    },
    {
        title: 'Ode to AI',
        cat: 'PB-S04',
        runtime: '3:38',
        caption: 'a love letter to chatGPT (Greg)',
        rotate: '4deg',
        artwork: '/artwork/ode-to-ai.jpg',
        apple: 'https://music.apple.com/gb/album/ode-to-ai-single/6768952946',
        spotify: 'https://open.spotify.com/album/4agplyzJYNG9uKNePlOKML',
    },
    {
        title: 'Feral',
        subtitle: '(The Mothers Anthem)',
        cat: 'PB-S03',
        runtime: '3:01',
        caption: 'turn it up till the neighbours leave',
        rotate: '-2deg',
        artwork: '/artwork/feral.jpg',
        apple: 'https://music.apple.com/gb/album/feral-the-mothers-anthem-single/6770025650',
        spotify: 'https://open.spotify.com/album/7LOfoWgHA1Hnd2pzAFIOXl',
    },
    {
        title: 'CEO of Ruining My Life',
        cat: 'PB-S02',
        runtime: '4:11',
        caption: 'me ↑↑↑ on a tuesday',
        rotate: '3deg',
        artwork: '/artwork/ceo.jpg',
        apple: 'https://music.apple.com/gb/album/ceo-of-ruining-my-life-single/6768606266',
        spotify: 'https://open.spotify.com/album/6v53o1BXeT73FBSxa3EpcB',
    },
    {
        title: 'Neon Spiral',
        cat: 'PB-S01',
        runtime: '3:25',
        caption: 'going down, lights on',
        rotate: '-2deg',
        artwork: '/artwork/neon-spiral.jpg',
        apple: 'https://music.apple.com/gb/album/neon-spiral-single/6771848721',
        spotify: 'https://open.spotify.com/album/28m3wOaSwzd4lCGaus6E7l',
    },
];

const merch = [
    {
        name: 'FERAL TEE',
        sku: 'PB-T-01',
        detail: 'cream, heavyweight',
        price: '32',
        rot: '-4deg',
    },
    {
        name: 'SEND HELP TOTE',
        sku: 'PB-TOTE-01',
        detail: 'canvas, baby-proof',
        price: '18',
        rot: '3deg',
    },
    {
        name: 'STICKER PACK',
        sku: 'PB-STK-01',
        detail: 'six die-cut',
        price: '8',
        rot: '-2deg',
    },
];

type Platform = {
    name: string;
    handle: string;
    url: string;
    color: 'acid' | 'pink' | 'cobalt' | 'paper' | 'yellow';
    rot: string;
};

const platforms: Platform[] = [
    {
        name: 'Spotify',
        handle: '/peteb',
        url: 'https://open.spotify.com/search/Pete%20Bishop',
        color: 'acid',
        rot: '-3deg',
    },
    {
        name: 'Apple Music',
        handle: '@petebishop',
        url: 'https://music.apple.com/gb/search?term=Pete%20Bishop',
        color: 'pink',
        rot: '4deg',
    },
    {
        name: 'Bandcamp',
        handle: '/petebishop',
        url: 'https://bandcamp.com/search?q=Pete%20Bishop',
        color: 'cobalt',
        rot: '-2deg',
    },
    {
        name: 'YouTube',
        handle: '@petebishop',
        url: 'https://www.youtube.com/results?search_query=Pete+Bishop+music',
        color: 'paper',
        rot: '3deg',
    },
    {
        name: 'Tidal',
        handle: '/petebishop',
        url: 'https://tidal.com/search?q=Pete%20Bishop',
        color: 'yellow',
        rot: '-4deg',
    },
];

const socialLinks = {
    instagram: 'https://www.instagram.com/petebishopmusic',
    tiktok: 'https://www.tiktok.com/@petebishopmusic',
    bluesky: 'https://bsky.app/profile/petebishopmusic.bsky.social',
    substack: 'https://petebishop.substack.com',
};

const stickerBg = (c: string): string => {
    if (c === 'yellow') {
return 'bg-[var(--color-hivis)] text-[var(--color-ink)]';
}

    if (c === 'pink') {
return 'bg-[var(--color-hot-pink)] text-white';
}

    if (c === 'cobalt') {
return 'bg-[var(--color-cobalt)] text-white';
}

    if (c === 'acid') {
return 'bg-[var(--color-acid)] text-[var(--color-ink)]';
}

    return 'bg-white text-[var(--color-ink)]';
};

/* ─────────────────────────────────────────────────────────
   STATE
   ───────────────────────────────────────────────────────── */

const email = ref('');
const sent = ref(false);
const send = (e: Event) => {
    e.preventDefault();

    if (!email.value) {
        return;
    }

    sent.value = true;
};

const bag = ref<Record<string, number>>({});
const justAdded = ref<string | null>(null);
let addedTimer: number | undefined;
const bagCount = computed(() =>
    Object.values(bag.value).reduce((a, b) => a + b, 0),
);
const addToBag = (sku: string) => {
    bag.value[sku] = (bag.value[sku] ?? 0) + 1;
    justAdded.value = sku;

    if (addedTimer) {
        window.clearTimeout(addedTimer);
    }

    addedTimer = window.setTimeout(() => {
        justAdded.value = null;
    }, 1600);
};

const clock = ref('');
let clockTimer: number | undefined;
const tick = () => {
    const d = new Date();
    clock.value = `${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}`;
};

/* ─── Faux-browser navigation ───
   Clicking a tab plays a Chrome-style loading bar, briefly swaps the URL
   in the omnibox, then smooth-scrolls to the matching section. */
type TabKey = 'home' | 'music';
const activeTab = ref<TabKey>('home');
const isNavigating = ref(false);
const navProgress = ref(0);
const displayUrl = ref('petebishopmusic.com');

const tabUrls: Record<TabKey, string> = {
    home: 'petebishopmusic.com',
    music: 'petebishopmusic.com/music',
};

const tabAnchors: Record<TabKey, string> = {
    home: 'top',
    music: 'singles',
};

const navigateTo = (key: TabKey) => {
    if (isNavigating.value || activeTab.value === key) {
        return;
    }

    isNavigating.value = true;
    navProgress.value = 4;
    displayUrl.value = tabUrls[key];

    const start = performance.now();
    const duration = 1100;

    const step = (now: number) => {
        const t = Math.min((now - start) / duration, 1);
        /* easeOutQuart — slow finish, like Chrome's loading bar */
        const eased = 1 - Math.pow(1 - t, 4);
        navProgress.value = Math.max(4, Math.round(eased * 100));

        if (t < 1) {
            requestAnimationFrame(step);

            return;
        }

        activeTab.value = key;
        window.setTimeout(() => {
            isNavigating.value = false;
            navProgress.value = 0;
            document
                .getElementById(tabAnchors[key])
                ?.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }, 180);
    };

    requestAnimationFrame(step);
};

/* ─── Hero preview player ───
   Audio is streamed by App\Http\Controllers\PreviewController behind a
   temporary signed URL minted in routes/web.php. The mp3 lives in
   resources/music/ — never web-accessible directly. */
const previewTrack = 'Subscribed to You';
const previewLabel = 'SNEAK PEEK · NEW SINGLE';
const audioEl = ref<HTMLAudioElement | null>(null);
const isPlaying = ref(false);
const currentTime = ref(0);
const duration = ref(0);

const fmt = (s: number): string => {
    if (!Number.isFinite(s) || s < 0) {
        return '0:00';
    }

    const m = Math.floor(s / 60);
    const sec = Math.floor(s % 60);

    return `${m}:${sec.toString().padStart(2, '0')}`;
};

const progressPct = computed(() => {
    if (!duration.value) {
        return 0;
    }

    return Math.min(100, (currentTime.value / duration.value) * 100);
});

const togglePlay = async () => {
    const next = !isPlaying.value;
    /* Always flip the visual state first so the user gets feedback,
       even if the audio file is missing / blocked / not yet uploaded. */
    isPlaying.value = next;

    const el = audioEl.value;

    if (!el) {
        return;
    }

    if (!next) {
        el.pause();

        return;
    }

    try {
        await el.play();
    } catch {
        /* swallow — visual state already updated */
    }
};

const onTimeUpdate = () => {
    if (audioEl.value) {
        currentTime.value = audioEl.value.currentTime;
    }
};
const onLoaded = () => {
    if (audioEl.value) {
        duration.value = audioEl.value.duration;
    }
};
const onEnded = () => {
    isPlaying.value = false;
    currentTime.value = 0;
};

onMounted(() => {
    tick();
    clockTimer = window.setInterval(tick, 30_000);
});

onBeforeUnmount(() => {
    if (clockTimer) {
        window.clearInterval(clockTimer);
    }

    if (addedTimer) {
        window.clearTimeout(addedTimer);
    }
});
</script>

<template>
    <Head
        title="petebishopmusic.com — Pete Bishop, broadcasting from the laundry room"
    >
        <link rel="preconnect" href="https://fonts.googleapis.com" />
        <link
            rel="preconnect"
            href="https://fonts.gstatic.com"
            crossorigin="anonymous"
        />
        <link
            href="https://fonts.googleapis.com/css2?family=Bowlby+One&family=Caveat:wght@400..700&family=DM+Sans:opsz,wght@9..40,400..700&family=DM+Serif+Display:ital@0;1&family=VT323&display=swap"
            rel="stylesheet"
        />
    </Head>

    <div class="grain-overlay pointer-events-none fixed inset-0 z-50" />

    <div
        class="min-h-screen bg-[var(--color-bg)] text-[var(--color-paper)]"
    >
        <!-- ═══════════════════════════════════════════════════════
             FAUX BROWSER BAR
             ═══════════════════════════════════════════════════════ -->
        <div
            class="font-retro sticky top-0 z-40 border-b border-[var(--color-ink)]/30 bg-[#d8d3c3] text-[16px] text-[var(--color-ink)]/80 shadow-[0_2px_0_0_rgba(13,13,13,0.15)]"
        >
            <div class="flex items-center gap-2 px-3 py-1.5">
                <div class="flex gap-1.5">
                    <span
                        class="block h-3 w-3 rounded-full border border-[var(--color-ink)]/30 bg-[#ff5f57]"
                    />
                    <span
                        class="block h-3 w-3 rounded-full border border-[var(--color-ink)]/30 bg-[#febc2e]"
                    />
                    <span
                        class="block h-3 w-3 rounded-full border border-[var(--color-ink)]/30 bg-[#28c840]"
                    />
                </div>
                <span class="ml-2 hidden sm:inline">◄ ► ↻</span>
                <span
                    class="ml-auto flex items-center gap-1.5 rounded border border-[var(--color-ink)]/30 bg-[var(--color-paper-warm)] px-3 py-0.5"
                >
                    <span v-if="isNavigating" class="inline-block h-3 w-3 animate-spin rounded-full border-2 border-[var(--color-ink)]/30 border-t-[var(--color-cobalt)]" />
                    <span v-else>🔒</span>
                    <span class="tabular-nums">{{ displayUrl }}</span>
                </span>
                <a
                    v-if="bagCount > 0"
                    href="#shop"
                    class="ml-auto inline-flex items-center gap-1 rounded border border-[var(--color-ink)]/30 bg-[var(--color-hot-pink)] px-2 py-0.5 text-white transition hover:-translate-y-px"
                    :aria-label="`${bagCount} item${bagCount === 1 ? '' : 's'} in bag`"
                >
                    🛒 <span class="tabular-nums">{{ bagCount }}</span>
                </a>
                <span v-else class="ml-auto hidden sm:inline">▼ ⋮</span>
            </div>
            <div
                class="relative flex items-center gap-0 overflow-x-auto border-t border-[var(--color-ink)]/20 px-3 py-1 text-[14px]"
            >
                <button
                    type="button"
                    @click="navigateTo('home')"
                    class="cursor-pointer rounded-t-md px-3 py-1 transition"
                    :class="
                        activeTab === 'home'
                            ? 'border border-b-0 border-[var(--color-ink)]/30 bg-[var(--color-paper)] text-[var(--color-ink)]'
                            : 'opacity-60 hover:opacity-100'
                    "
                >
                    ★ petebishopmusic.com
                </button>
                <button
                    type="button"
                    @click="navigateTo('music')"
                    class="cursor-pointer rounded-t-md px-3 py-1 transition"
                    :class="
                        activeTab === 'music'
                            ? 'border border-b-0 border-[var(--color-ink)]/30 bg-[var(--color-paper)] text-[var(--color-ink)]'
                            : 'opacity-60 hover:opacity-100'
                    "
                >
                    ♪ Music
                </button>
                <span class="px-3 py-1 opacity-60">+</span>
            </div>

            <!-- Loading progress bar (Chrome-style, sits at very bottom of browser chrome) -->
            <div
                class="pointer-events-none absolute right-0 bottom-0 left-0 h-[2px] overflow-hidden"
                :class="isNavigating ? 'opacity-100' : 'opacity-0'"
            >
                <div
                    class="h-full bg-[var(--color-cobalt)]"
                    :style="`width: ${navProgress}%; transition: width 80ms linear;`"
                />
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════
             HERO COLLAGE
             ═══════════════════════════════════════════════════════ -->
        <section id="top" class="relative">
            <div
                class="float tape-strip pointer-events-none absolute top-8 left-[12%] z-10 hidden h-7 w-44 lg:block"
                style="--rot: -8deg; transform: rotate(-8deg)"
            />
            <div
                class="tape-strip pointer-events-none absolute top-[120px] right-[8%] z-10 hidden h-7 w-52 lg:block"
                style="transform: rotate(12deg)"
            />
            <div
                class="tape-clear pointer-events-none absolute top-[80px] right-[30%] z-10 hidden h-6 w-32 lg:block"
                style="transform: rotate(-5deg)"
            />

            <div
                class="relative mx-auto max-w-[1400px] px-5 pt-12 pb-24 lg:px-10 lg:pt-20 lg:pb-32"
            >
                <!-- Hero preview player -->
                <div
                    class="cream-card relative z-30 mx-auto mb-8 max-w-[680px] overflow-hidden rounded-xl border-2 border-[var(--color-ink)] bg-[var(--color-paper-warm)] shadow-[4px_4px_0_0_var(--color-ink)]"
                >
                    <audio
                        ref="audioEl"
                        :src="previewUrl"
                        preload="metadata"
                        controlslist="nodownload noremoteplayback"
                        disableremoteplayback
                        @contextmenu.prevent
                        @timeupdate="onTimeUpdate"
                        @loadedmetadata="onLoaded"
                        @ended="onEnded"
                    />

                    <div class="flex items-center gap-3 p-3">
                        <button
                            type="button"
                            @click="togglePlay"
                            :aria-label="isPlaying ? 'Pause preview' : 'Play preview'"
                            class="relative z-10 flex h-12 w-12 shrink-0 cursor-pointer items-center justify-center rounded-md bg-[var(--color-hot-pink)] font-display text-[20px] text-white shadow-[3px_3px_0_0_var(--color-ink)] transition hover:translate-x-[1px] hover:translate-y-[1px] hover:shadow-[2px_2px_0_0_var(--color-ink)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[1px_1px_0_0_var(--color-ink)]"
                        >
                            <span v-if="!isPlaying">▸</span>
                            <span v-else class="text-[16px] leading-none">❚❚</span>
                        </button>

                        <div class="min-w-0 flex-1 select-none">
                            <p
                                class="font-retro text-[14px] leading-none text-[var(--color-cobalt)]"
                            >
                                <span
                                    class="pulse-dot mr-1 inline-block h-1.5 w-1.5 rounded-full bg-[var(--color-hot-pink)] align-middle"
                                />
                                {{ isPlaying ? 'PLAYING' : previewLabel }}
                            </p>
                            <p
                                class="mt-1 truncate font-display text-[20px] leading-tight"
                            >
                                {{ previewTrack }}
                            </p>
                        </div>

                        <span
                            class="font-retro hidden text-[14px] tabular-nums text-[var(--color-ink)]/65 select-none sm:inline"
                        >
                            {{ fmt(currentTime) }} / {{ duration ? fmt(duration) : '--:--' }}
                        </span>
                    </div>

                    <!-- progress bar -->
                    <div class="h-1.5 w-full bg-[var(--color-ink)]/10">
                        <div
                            class="h-full bg-[var(--color-hot-pink)] transition-[width] duration-150"
                            :style="`width: ${progressPct}%`"
                        />
                    </div>
                </div>

                <!-- HERO TITLE -->
                <div class="relative mx-auto max-w-[1100px]">
                    <h1 class="text-center">
                        <span
                            class="block font-display text-[clamp(96px,21vw,320px)] leading-[0.85] text-[var(--color-paper)]"
                        >
                            PETE
                        </span>
                        <span
                            class="-mt-4 block font-hand text-[clamp(110px,22vw,340px)] leading-[0.7] text-[var(--color-hot-pink)]"
                            style="transform: rotate(-3deg); font-weight: 700"
                        >
                            Bishop !
                        </span>
                    </h1>

                    <!-- Polaroid -->
                    <figure
                        class="float polaroid absolute -top-4 -left-2 z-20 hidden w-[170px] md:block lg:-left-12"
                        style="--rot: -8deg; transform: rotate(-8deg)"
                    >
                        <div
                            class="aspect-[4/5] w-full overflow-hidden bg-[var(--color-paper)]"
                        >
                            <img
                                src="/profile.jpg"
                                alt="Pete Bishop"
                                class="h-full w-full object-cover"
                                draggable="false"
                                @contextmenu.prevent
                            />
                        </div>
                        <figcaption
                            class="mt-1 text-center font-hand text-[18px] text-[var(--color-ink)]"
                            style="font-weight: 600"
                        >
                            pete, possibly tired
                        </figcaption>
                    </figure>

                    <!-- NEW sticker -->
                    <div
                        class="sticker float absolute top-10 -right-2 z-20 hidden rotate-[14deg] rounded-full bg-[var(--color-hivis)] px-5 py-4 md:block lg:-right-8"
                        style="--rot: 14deg"
                    >
                        <p
                            class="font-display text-[20px] leading-none text-[var(--color-ink)]"
                        >
                            ★ NEW
                        </p>
                        <p
                            class="font-display text-[20px] leading-none text-[var(--color-ink)]"
                        >
                            SINGLE
                        </p>
                        <p
                            class="mt-0.5 text-center font-hand text-[16px]"
                            style="font-weight: 600"
                        >
                            out now!!
                        </p>
                    </div>

                    <!-- Scribble star -->
                    <svg
                        viewBox="0 0 100 100"
                        class="absolute -right-12 -bottom-4 hidden h-32 w-32 lg:block"
                        aria-hidden="true"
                    >
                        <g
                            stroke="#ff3d8e"
                            stroke-width="3"
                            fill="none"
                            stroke-linecap="round"
                        >
                            <path
                                d="M 50 5 L 50 95 M 5 50 L 95 50 M 18 18 L 82 82 M 18 82 L 82 18"
                            />
                        </g>
                    </svg>
                </div>

                <div class="mx-auto mt-12 max-w-[640px] text-center">
                    <p
                        class="font-classy text-[clamp(22px,3vw,32px)] leading-tight italic"
                    >
                        Songs about <span class="hl-cobalt">toddlers,</span>
                        <span class="hl-pink text-white">group chats,</span>
                        &amp; being mildly outwitted by a chatbot called
                        <span
                            class="font-hand text-[1.2em] text-[var(--color-cobalt)]"
                            style="font-weight: 700"
                            >Greg</span
                        >.
                    </p>
                    <p
                        class="mt-4 font-hand text-[26px] text-[var(--color-paper)]/85"
                        style="font-weight: 600; transform: rotate(-1deg)"
                    >
                        5 new singles · 1 nervous breakdown · all on the same
                        record. ↓
                    </p>
                </div>

                <div
                    class="mt-10 flex flex-wrap items-center justify-center gap-4"
                >
                    <a
                        href="#singles"
                        class="sticker group inline-flex items-center gap-3 rounded-full bg-[var(--color-hot-pink)] px-7 py-4 text-white transition hover:-translate-y-1"
                        style="transform: rotate(-2deg)"
                    >
                        <span
                            class="flex h-7 w-7 items-center justify-center rounded-full bg-white font-display text-[var(--color-hot-pink)]"
                            >▸</span
                        >
                        <span
                            class="font-display text-[18px] leading-none uppercase"
                            >Play the new one</span
                        >
                    </a>
                    <a
                        href="#shop"
                        class="sticker inline-flex items-center gap-2 rounded-full bg-[var(--color-hivis)] px-5 py-3 text-[var(--color-ink)] transition hover:-translate-y-1"
                        style="transform: rotate(3deg)"
                    >
                        <span
                            class="font-display text-[16px] leading-none uppercase"
                            >Buy a tote</span
                        >
                    </a>
                    <a
                        href="#letters"
                        class="sticker inline-flex items-center gap-2 rounded-full bg-[var(--color-cobalt)] px-5 py-3 text-white transition hover:-translate-y-1"
                        style="transform: rotate(-1deg)"
                    >
                        <span
                            class="font-display text-[16px] leading-none uppercase"
                            >Mailing list</span
                        >
                    </a>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             SINGLES — bulletin board
             ═══════════════════════════════════════════════════════ -->
        <section id="singles" class="relative">
            <div class="mx-auto max-w-[1400px] px-5 py-16 lg:px-10 lg:py-24">
                <div class="mb-12">
                    <p
                        class="font-retro text-[20px] text-[var(--color-cobalt)]"
                    >
                        &gt;_ THE_SINGLES.html
                    </p>
                    <h2
                        class="mt-2 font-display text-[clamp(48px,9vw,128px)] leading-[0.9]"
                    >
                        <span>The five</span>
                        <span
                            class="font-hand text-[var(--color-hot-pink)]"
                            style="font-weight: 700"
                            >out so far</span
                        ><span>.</span>
                    </h2>
                    <p
                        class="mt-3 font-hand text-[24px] text-[var(--color-paper)]/80"
                        style="font-weight: 600; transform: rotate(-1deg)"
                    >
                        scattered on the floor like always ↓
                    </p>
                </div>

                <div
                    class="relative grid grid-cols-1 gap-y-12 sm:grid-cols-2 sm:gap-x-8 lg:grid-cols-5 lg:gap-x-4"
                >
                    <article
                        v-for="(s, i) in singles"
                        :key="s.cat"
                        class="polaroid relative mx-auto w-full max-w-[260px] transition-transform duration-300 hover:-translate-y-2 hover:!rotate-0"
                        :style="`transform: rotate(${s.rotate}); --rot: ${s.rotate};`"
                        :class="
                            i % 5 === 2
                                ? 'lg:mt-10'
                                : i % 5 === 0 || i % 5 === 4
                                  ? 'lg:-mt-2'
                                  : ''
                        "
                    >
                        <span
                            class="tape-strip absolute -top-3 -left-2 h-5 w-14"
                            style="transform: rotate(-22deg)"
                        />
                        <span
                            class="tape-strip absolute -top-3 -right-2 h-5 w-14"
                            style="transform: rotate(22deg)"
                        />

                        <div
                            class="relative aspect-square w-full overflow-hidden"
                        >
                            <img
                                :src="s.artwork"
                                :alt="`${s.title}${s.subtitle ? ' ' + s.subtitle : ''} — cover art`"
                                class="h-full w-full object-cover"
                                draggable="false"
                                @contextmenu.prevent
                            />

                            <a
                                :href="s.spotify"
                                target="_blank"
                                rel="noopener"
                                :aria-label="`Play ${s.title} on Spotify`"
                                class="absolute right-2 bottom-2 flex h-12 w-12 cursor-pointer items-center justify-center rounded-full bg-[var(--color-ink)] text-[var(--color-hivis)] shadow-[3px_3px_0_0_rgba(0,0,0,0.5)] transition hover:scale-110"
                            >
                                <span class="font-display text-[18px]">▸</span>
                            </a>
                        </div>

                        <figcaption class="mt-3 px-1 text-center">
                            <p class="font-display text-[15px] leading-tight">
                                {{ s.title
                                }}<span
                                    v-if="s.subtitle"
                                    class="block font-hand text-[14px] text-[var(--color-ink)]/70"
                                    style="font-weight: 600"
                                    >{{ s.subtitle }}</span
                                >
                            </p>
                            <p
                                class="mt-2 font-hand text-[16px] text-[var(--color-ink)]/85"
                                style="
                                    font-weight: 600;
                                    transform: rotate(-1deg);
                                "
                            >
                                {{ s.caption }}
                            </p>
                            <p
                                class="font-retro mt-1 text-[13px] text-[var(--color-ink)]/60"
                            >
                                {{ s.runtime }} · ★★★★★
                            </p>
                            <div
                                class="mt-2.5 flex items-center justify-center gap-1.5"
                            >
                                <a
                                    :href="s.apple"
                                    target="_blank"
                                    rel="noopener"
                                    class="font-retro inline-flex items-center gap-1 rounded-full border-[1.5px] border-[var(--color-ink)] bg-[var(--color-paper-warm)] px-2.5 py-0.5 text-[11px] tracking-wider uppercase transition hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)]"
                                    >▸ Apple</a
                                >
                                <a
                                    :href="s.spotify"
                                    target="_blank"
                                    rel="noopener"
                                    class="font-retro inline-flex items-center gap-1 rounded-full border-[1.5px] border-[var(--color-ink)] bg-[var(--color-paper-warm)] px-2.5 py-0.5 text-[11px] tracking-wider uppercase transition hover:bg-[var(--color-ink)] hover:text-[var(--color-paper)]"
                                    >▸ Spotify</a
                                >
                            </div>
                        </figcaption>
                    </article>
                </div>

                <p
                    class="mt-12 text-center font-hand text-[24px] text-[var(--color-cobalt)]"
                    style="font-weight: 600"
                >
                    ↓ ↓ ↓ some other things you can do ↓ ↓ ↓
                </p>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             iMessage
             ═══════════════════════════════════════════════════════ -->
        <section class="relative">
            <div class="mx-auto max-w-[1400px] px-5 py-12 lg:px-10 lg:py-20">
                <div
                    class="grid grid-cols-1 items-start gap-10 lg:grid-cols-12 lg:gap-12"
                >
                    <div class="lg:col-span-5">
                        <p
                            class="font-retro text-[20px] text-[var(--color-cobalt)]"
                        >
                            / EVIDENCE A:
                        </p>
                        <h3
                            class="mt-3 font-display text-[clamp(36px,6vw,72px)] leading-[0.95]"
                        >
                            an actual
                            <span class="hl-cobalt">conversation</span> I had
                            with Greg
                        </h3>
                        <p
                            class="mt-4 font-hand text-[24px] text-[var(--color-paper)]/85"
                            style="font-weight: 600"
                        >
                            (Greg is ChatGPT, but we're past first names) →
                        </p>
                        <p
                            class="mt-6 text-[15px] text-[var(--color-paper)]/75"
                            style="font-weight: 500"
                        >
                            "Ode to AI" started here. The acoustic version
                            finished here. He won't return my calls.
                        </p>
                    </div>

                    <div
                        class="relative mx-auto w-full max-w-[400px] lg:col-span-7"
                        style="transform: rotate(2deg)"
                    >
                        <div
                            class="cream-card rounded-[36px] border-[6px] border-[var(--color-ink)] bg-[var(--color-paper-warm)] p-3 shadow-[8px_8px_0_0_var(--color-hot-pink)]"
                        >
                            <div class="rounded-[24px] bg-white p-4">
                                <p
                                    class="mb-3 text-center font-retro text-[14px] text-[var(--color-ink)]/60"
                                >
                                    ‹ Greg (ChatGPT) &nbsp;·&nbsp; today 2:14 PM
                                </p>

                                <div
                                    class="space-y-2 text-[14px]"
                                    style="font-weight: 500"
                                >
                                    <div class="flex justify-end">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-br-md bg-[var(--color-imessage-blue)] px-3 py-2 text-white"
                                            >write the next album for me</span
                                        >
                                    </div>
                                    <div class="flex justify-start">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-bl-md bg-[var(--color-imessage-grey)] px-3 py-2 text-[var(--color-ink)]"
                                            >Of course! What themes are you
                                            exploring? I can suggest 12
                                            tracks.</span
                                        >
                                    </div>
                                    <div class="flex justify-end">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-br-md bg-[var(--color-imessage-blue)] px-3 py-2 text-white"
                                            >parenting. burnout. one about a
                                            microwave</span
                                        >
                                    </div>
                                    <div class="flex justify-start">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-bl-md bg-[var(--color-imessage-grey)] px-3 py-2 text-[var(--color-ink)]"
                                            >Great. Track 4:
                                            <em
                                                >"Defrost Cycle (For My
                                                Marriage)"</em
                                            ></span
                                        >
                                    </div>
                                    <div class="flex justify-end">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-br-md bg-[var(--color-imessage-blue)] px-3 py-2 text-white"
                                            >that's actually quite good</span
                                        >
                                    </div>
                                    <div class="flex justify-end">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-br-md bg-[var(--color-imessage-blue)] px-3 py-2 text-white"
                                            >hold on the baby's awake</span
                                        >
                                    </div>
                                    <p
                                        class="pt-1 text-center font-retro text-[12px] text-[var(--color-ink)]/40"
                                    >
                                        — delivered 3 weeks ago —
                                    </p>
                                    <div class="flex justify-start">
                                        <span
                                            class="max-w-[80%] rounded-2xl rounded-bl-md bg-[var(--color-imessage-grey)] px-3 py-2 text-[var(--color-ink)]"
                                            >I'll be here when you get back
                                            :)</span
                                        >
                                    </div>
                                </div>

                                <div
                                    class="mt-3 flex items-center gap-2 rounded-full bg-[var(--color-imessage-grey)] px-3 py-2"
                                >
                                    <span
                                        class="font-retro text-[14px] text-[var(--color-ink)]/40"
                                        >iMessage</span
                                    >
                                    <span
                                        class="ml-auto font-retro text-[14px] text-[var(--color-imessage-blue)]"
                                        >▴</span
                                    >
                                </div>
                            </div>
                        </div>
                        <p
                            class="absolute -top-6 -right-4 font-hand text-[24px] text-[var(--color-hot-pink)]"
                            style="font-weight: 700; transform: rotate(8deg)"
                        >
                            ← this is the song!
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             LISTEN
             ═══════════════════════════════════════════════════════ -->
        <section
            id="listen"
            class="relative border-t-2 border-dashed border-[var(--color-paper)]/20 bg-[var(--color-bg-warm)]"
        >
            <div class="mx-auto max-w-[1400px] px-5 py-16 lg:px-10 lg:py-24">
                <div class="mb-12">
                    <p
                        class="font-retro text-[20px] text-[var(--color-cobalt)]"
                    >
                        &gt;_ LISTEN.exe
                    </p>
                    <h2
                        class="mt-2 font-display text-[clamp(40px,7vw,96px)] leading-[0.95]"
                    >
                        Stream it, pinch it,
                        <span
                            class="font-hand text-[var(--color-hot-pink)]"
                            style="font-weight: 700"
                            >borrow it</span
                        >.
                    </h2>
                    <p
                        class="mt-3 font-hand text-[22px] text-[var(--color-paper)]/80"
                        style="font-weight: 600"
                    >
                        also fine if you yell along in the car
                    </p>
                </div>

                <div class="flex flex-wrap items-center justify-center gap-6">
                    <a
                        v-for="p in platforms"
                        :key="p.name"
                        :href="p.url"
                        target="_blank"
                        rel="noopener"
                        class="sticker inline-flex min-w-[180px] flex-col items-start gap-1 rounded-2xl px-6 py-5 transition hover:-translate-y-1 hover:rotate-0"
                        :class="stickerBg(p.color)"
                        :style="`transform: rotate(${p.rot});`"
                    >
                        <span class="font-retro text-[14px] opacity-70"
                            >→ open in</span
                        >
                        <span
                            class="font-display text-[28px] leading-none uppercase"
                            >{{ p.name }}</span
                        >
                        <span
                            class="font-hand text-[18px]"
                            style="font-weight: 600"
                            >{{ p.handle }}</span
                        >
                    </a>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             MERCH
             ═══════════════════════════════════════════════════════ -->
        <section id="shop" class="relative">
            <div class="mx-auto max-w-[1400px] px-5 py-16 lg:px-10 lg:py-24">
                <div
                    class="mb-12 grid grid-cols-1 items-end gap-6 md:grid-cols-12"
                >
                    <div class="md:col-span-8">
                        <p
                            class="font-retro text-[20px] text-[var(--color-cobalt)]"
                        >
                            &gt;_ shop/ ls -la
                        </p>
                        <h2
                            class="mt-2 font-display text-[clamp(40px,7vw,96px)] leading-[0.95]"
                        >
                            Buy the
                            <span class="hl-pink text-white">merch</span>.
                            <span
                                class="font-hand text-[var(--color-cobalt)]"
                                style="font-weight: 700"
                                >Feed the kids.</span
                            >
                        </h2>
                    </div>
                    <p
                        class="font-hand text-[22px] text-[var(--color-paper)]/80 md:col-span-4 md:text-right"
                        style="font-weight: 600"
                    >
                        printed in batches of ~30, when I'm not asleep
                    </p>
                </div>

                <div class="relative pt-12">
                    <div
                        class="absolute top-8 right-0 left-0 h-[2px]"
                        style="
                            background: linear-gradient(
                                90deg,
                                transparent 0%,
                                var(--color-ink) 5%,
                                var(--color-ink) 95%,
                                transparent 100%
                            );
                        "
                    />

                    <div class="grid grid-cols-1 gap-12 md:grid-cols-3">
                        <article
                            v-for="(m, idx) in merch"
                            :key="m.sku"
                            class="group relative mx-auto w-full max-w-[300px] transition-transform duration-300 hover:-translate-y-2 hover:!rotate-0"
                            :style="`transform: rotate(${m.rot});`"
                        >
                            <span
                                class="absolute -top-7 left-1/2 z-10 h-8 w-3 -translate-x-1/2 rounded-sm bg-[var(--color-ink)]"
                            />
                            <span
                                class="absolute -top-3 left-1/2 z-10 h-3 w-3 -translate-x-1/2 rounded-full border-2 border-[var(--color-ink)] bg-[var(--color-hot-pink)]"
                            />

                            <div class="polaroid">
                                <div
                                    class="relative aspect-[4/5] w-full overflow-hidden bg-[var(--color-paper)]"
                                >
                                    <svg
                                        v-if="idx === 0"
                                        viewBox="0 0 240 300"
                                        class="h-full w-full"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            width="240"
                                            height="300"
                                            fill="#ebe1c4"
                                        />
                                        <path
                                            d="M40 80 L90 40 L96 56 Q120 68 144 56 L150 40 L200 80 L180 130 L165 118 L165 270 L75 270 L75 118 L60 130 Z"
                                            fill="#f4ecd6"
                                            stroke="#0d0d0d"
                                            stroke-width="2"
                                        />
                                        <text
                                            x="120"
                                            y="180"
                                            text-anchor="middle"
                                            font-family="Bowlby One, sans-serif"
                                            font-size="50"
                                            fill="#ff3d8e"
                                        >
                                            FERAL
                                        </text>
                                        <text
                                            x="120"
                                            y="208"
                                            text-anchor="middle"
                                            font-family="VT323, monospace"
                                            font-size="13"
                                            fill="#0d0d0d"
                                        >
                                            THE MOTHERS ANTHEM
                                        </text>
                                    </svg>

                                    <svg
                                        v-else-if="idx === 1"
                                        viewBox="0 0 240 300"
                                        class="h-full w-full"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            width="240"
                                            height="300"
                                            fill="#ebe1c4"
                                        />
                                        <path
                                            d="M50 90 L190 90 L200 280 L40 280 Z"
                                            fill="#f4ecd6"
                                            stroke="#0d0d0d"
                                            stroke-width="2"
                                        />
                                        <path
                                            d="M80 90 Q80 50 110 50"
                                            stroke="#0d0d0d"
                                            stroke-width="2"
                                            fill="none"
                                        />
                                        <path
                                            d="M160 90 Q160 50 130 50"
                                            stroke="#0d0d0d"
                                            stroke-width="2"
                                            fill="none"
                                        />
                                        <text
                                            x="120"
                                            y="165"
                                            text-anchor="middle"
                                            font-family="Bowlby One, sans-serif"
                                            font-size="38"
                                            fill="#2e5bff"
                                        >
                                            SEND
                                        </text>
                                        <text
                                            x="120"
                                            y="205"
                                            text-anchor="middle"
                                            font-family="Bowlby One, sans-serif"
                                            font-size="38"
                                            fill="#2e5bff"
                                        >
                                            HELP.
                                        </text>
                                    </svg>

                                    <svg
                                        v-else
                                        viewBox="0 0 240 300"
                                        class="h-full w-full"
                                        aria-hidden="true"
                                    >
                                        <rect
                                            width="240"
                                            height="300"
                                            fill="#ebe1c4"
                                        />
                                        <g>
                                            <circle
                                                cx="70"
                                                cy="100"
                                                r="40"
                                                fill="#ff3d8e"
                                                stroke="#0d0d0d"
                                                stroke-width="2"
                                            />
                                            <text
                                                x="70"
                                                y="106"
                                                text-anchor="middle"
                                                font-family="Bowlby One, sans-serif"
                                                font-size="18"
                                                fill="#f4ecd6"
                                            >
                                                CEO
                                            </text>
                                        </g>
                                        <g transform="rotate(-8 170 90)">
                                            <rect
                                                x="130"
                                                y="60"
                                                width="90"
                                                height="70"
                                                fill="#2e5bff"
                                                stroke="#0d0d0d"
                                                stroke-width="2"
                                            />
                                            <text
                                                x="175"
                                                y="100"
                                                text-anchor="middle"
                                                font-family="Bowlby One, sans-serif"
                                                font-size="20"
                                                fill="#f2e60d"
                                            >
                                                FERAL
                                            </text>
                                        </g>
                                        <g
                                            transform="translate(40 170) rotate(5)"
                                        >
                                            <rect
                                                x="0"
                                                y="0"
                                                width="120"
                                                height="40"
                                                fill="#f2e60d"
                                                stroke="#0d0d0d"
                                                stroke-width="2"
                                            />
                                            <text
                                                x="60"
                                                y="28"
                                                text-anchor="middle"
                                                font-family="Bowlby One, sans-serif"
                                                font-size="20"
                                                fill="#0d0d0d"
                                            >
                                                SEND HELP
                                            </text>
                                        </g>
                                        <g transform="translate(170 200)">
                                            <circle
                                                cx="0"
                                                cy="0"
                                                r="32"
                                                fill="#4dff7a"
                                                stroke="#0d0d0d"
                                                stroke-width="2"
                                            />
                                            <text
                                                x="0"
                                                y="4"
                                                text-anchor="middle"
                                                font-family="Bowlby One, sans-serif"
                                                font-size="14"
                                                fill="#0d0d0d"
                                            >
                                                SOS
                                            </text>
                                        </g>
                                    </svg>

                                    <span
                                        class="sticker absolute top-2 right-2 rounded-full bg-[var(--color-hivis)] px-3 py-1 font-display text-[14px]"
                                        style="transform: rotate(8deg)"
                                        >£{{ m.price }}</span
                                    >
                                </div>

                                <p
                                    class="mt-3 text-center font-display text-[18px] leading-none"
                                >
                                    {{ m.name }}
                                </p>
                                <p
                                    class="mt-1 text-center font-hand text-[16px] text-[var(--color-ink)]/70"
                                    style="font-weight: 600"
                                >
                                    {{ m.detail }}
                                </p>
                            </div>

                            <button
                                type="button"
                                @click="addToBag(m.sku)"
                                class="mt-4 block w-full cursor-pointer rounded-full bg-[var(--color-ink)] py-3 text-center font-display text-[14px] text-[var(--color-paper-warm)] uppercase shadow-[3px_3px_0_0_var(--color-hot-pink)] transition group-hover:bg-[var(--color-hot-pink)] group-hover:shadow-[3px_3px_0_0_var(--color-ink)] active:translate-x-[2px] active:translate-y-[2px] active:shadow-[1px_1px_0_0_var(--color-hot-pink)]"
                                :class="
                                    justAdded === m.sku
                                        ? '!bg-[var(--color-acid)] !text-[var(--color-ink)]'
                                        : ''
                                "
                            >
                                {{
                                    justAdded === m.sku
                                        ? '☆ added! ☆'
                                        : bag[m.sku]
                                          ? `in bag · ${bag[m.sku]} · add another`
                                          : 'add to bag'
                                }}
                            </button>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             LETTERS
             ═══════════════════════════════════════════════════════ -->
        <section id="letters" class="relative">
            <div class="mx-auto max-w-[1400px] px-5 py-16 lg:px-10 lg:py-24">
                <div
                    class="grid grid-cols-1 items-center gap-12 lg:grid-cols-12"
                >
                    <div class="lg:col-span-7">
                        <p
                            class="font-retro text-[20px] text-[var(--color-cobalt)]"
                        >
                            &gt;_ MAILING_LIST.txt
                        </p>
                        <h2
                            class="mt-2 font-display text-[clamp(40px,8vw,108px)] leading-[0.92]"
                        >
                            put your
                            <span class="hl-pink text-white">email</span> in the
                            box and I'll
                            <span
                                class="font-hand text-[var(--color-hot-pink)]"
                                style="font-weight: 700"
                                >behave</span
                            >.
                        </h2>
                        <p
                            class="mt-4 font-hand text-[24px] text-[var(--color-paper)]/85"
                            style="font-weight: 600"
                        >
                            one letter a month-ish.<br />demos before they go
                            up, the odd recipe, never weird about it.
                        </p>
                    </div>

                    <form
                        @submit="send"
                        class="relative mx-auto w-full max-w-[420px] lg:col-span-5"
                        style="transform: rotate(2deg)"
                    >
                        <div
                            class="bg-[var(--color-hivis)] p-6 shadow-[8px_10px_24px_rgba(0,0,0,0.22)]"
                        >
                            <p class="mb-3 font-retro text-[18px]">
                                _______________________________
                            </p>
                            <label
                                class="block font-hand text-[24px] text-[var(--color-ink)]"
                                style="font-weight: 700"
                            >
                                your email →
                            </label>
                            <input
                                v-model="email"
                                type="email"
                                placeholder="you@somewhere.com"
                                required
                                class="mt-2 w-full border-b-2 border-[var(--color-ink)] bg-transparent pb-2 font-hand text-[22px] text-[var(--color-ink)] placeholder:text-[var(--color-ink)]/40 focus:outline-none"
                                style="font-weight: 600"
                            />
                            <button
                                type="submit"
                                class="sticker mt-5 w-full rounded-full bg-[var(--color-ink)] py-3 font-display text-[14px] text-[var(--color-hivis)] uppercase"
                            >
                                {{
                                    sent
                                        ? '☆ check your inbox ☆'
                                        : 'send me a letter ▸'
                                }}
                            </button>
                            <p
                                class="mt-3 font-hand text-[16px] text-[var(--color-ink)]/65"
                                style="font-weight: 600"
                            >
                                ps. I'll never spam, never sell. promise.
                            </p>
                        </div>
                        <span
                            class="absolute -top-2 left-1/2 h-5 w-5 -translate-x-1/2 rounded-full border-2 border-[var(--color-ink)] bg-[var(--color-hot-pink)] shadow-[1px_1px_2px_rgba(0,0,0,0.25)]"
                        />
                    </form>
                </div>
            </div>
        </section>

        <!-- ═══════════════════════════════════════════════════════
             MARQUEE
             ═══════════════════════════════════════════════════════ -->
        <div
            class="overflow-hidden border-y-2 border-[var(--color-ink)] bg-[var(--color-hot-pink)] text-white"
        >
            <div
                class="marquee-track flex w-max items-center gap-10 py-6 font-display text-[clamp(40px,7vw,80px)] leading-none whitespace-nowrap uppercase"
            >
                <template v-for="i in 3" :key="i">
                    <span>★ Send Help</span>
                    <span>· Feral ·</span>
                    <span class="text-[var(--color-hivis)]"
                        >CEO of Ruining My Life</span
                    >
                    <span>· 2 Under 2 ·</span>
                    <span class="text-[var(--color-hivis)]">Ode to AI</span>
                    <span>★</span>
                </template>
            </div>
        </div>

        <!-- ═══════════════════════════════════════════════════════
             FOOTER
             ═══════════════════════════════════════════════════════ -->
        <footer class="relative bg-[var(--color-bg)]">
            <div
                class="mx-auto grid max-w-[1400px] grid-cols-12 gap-8 px-5 py-16 lg:px-10"
            >
                <div class="col-span-12 lg:col-span-6">
                    <h3
                        class="font-display text-[clamp(64px,11vw,156px)] leading-[0.85]"
                    >
                        PETE
                        <span
                            class="block font-hand text-[var(--color-hot-pink)]"
                            style="font-weight: 700; transform: rotate(-3deg)"
                            >Bishop.</span
                        >
                    </h3>
                    <p
                        class="mt-6 max-w-[36ch] font-hand text-[22px] text-[var(--color-paper)]/80"
                        style="font-weight: 600"
                    >
                        made between school runs &amp; bedtime stories. mostly
                        in the kitchen.
                    </p>
                </div>

                <div class="col-span-6 lg:col-span-2">
                    <p
                        class="font-retro text-[16px] text-[var(--color-cobalt)]"
                    >
                        _LISTEN
                    </p>
                    <ul
                        class="mt-3 space-y-1.5 text-[14px]"
                        style="font-weight: 500"
                    >
                        <li v-for="p in platforms" :key="p.name">
                            <a
                                :href="p.url"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-[var(--color-hot-pink)]"
                                >{{ p.name }}</a
                            >
                        </li>
                    </ul>
                </div>

                <div class="col-span-6 lg:col-span-2">
                    <p
                        class="font-retro text-[16px] text-[var(--color-cobalt)]"
                    >
                        _FOLLOW
                    </p>
                    <ul
                        class="mt-3 space-y-1.5 text-[14px]"
                        style="font-weight: 500"
                    >
                        <li>
                            <a
                                :href="socialLinks.instagram"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-[var(--color-hot-pink)]"
                                >Instagram</a
                            >
                        </li>
                        <li>
                            <a
                                :href="socialLinks.tiktok"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-[var(--color-hot-pink)]"
                                >TikTok</a
                            >
                        </li>
                        <li>
                            <a
                                :href="socialLinks.bluesky"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-[var(--color-hot-pink)]"
                                >Bluesky</a
                            >
                        </li>
                        <li>
                            <a
                                :href="socialLinks.substack"
                                target="_blank"
                                rel="noopener"
                                class="hover:text-[var(--color-hot-pink)]"
                                >Substack</a
                            >
                        </li>
                    </ul>
                </div>

                <div class="col-span-12 lg:col-span-2">
                    <p
                        class="font-retro text-[16px] text-[var(--color-cobalt)]"
                    >
                        _EMAIL
                    </p>
                    <ul
                        class="mt-3 space-y-1.5 text-[14px]"
                        style="font-weight: 500"
                    >
                        <li>
                            <a
                                href="mailto:hi@petebishopmusic.com"
                                class="hover:text-[var(--color-hot-pink)]"
                                >hi@petebishopmusic.com</a
                            >
                        </li>
                        <li>
                            <a
                                href="mailto:booking@petebishopmusic.com"
                                class="hover:text-[var(--color-hot-pink)]"
                                >booking@</a
                            >
                        </li>
                        <li>
                            <a
                                href="mailto:press@petebishopmusic.com"
                                class="hover:text-[var(--color-hot-pink)]"
                                >press@</a
                            >
                        </li>
                    </ul>
                </div>
            </div>

            <div
                class="border-t border-[var(--color-paper)]/15 bg-[var(--color-bg-deep)]"
            >
                <div
                    class="mx-auto flex max-w-[1400px] flex-wrap items-center justify-between gap-3 px-5 py-3 font-retro text-[14px] uppercase lg:px-10"
                >
                    <span
                        >© MMXXVI Pete Bishop — all songs reserved ·
                        {{ clock }}</span
                    >
                    <span class="hidden sm:inline"
                        >[ <span class="blink">_</span> connected to internet
                        ]</span
                    >
                    <span>petebishopmusic.com / v3.0</span>
                </div>
            </div>
        </footer>
    </div>
</template>

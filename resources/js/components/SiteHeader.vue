<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { navLinks } from '../data/home';

const page = usePage();
const site = computed(() => page.props.site || {});
const user = computed(() => page.props.auth?.user);

const isOpen = ref(false);
let removeNavigateListener = null;

function setBodyLock(locked) {
    document.body.style.overflow = locked ? 'hidden' : '';
}

function toggleMenu() {
    isOpen.value = !isOpen.value;
    setBodyLock(isOpen.value);
}

function closeMenu() {
    if (!isOpen.value) {
        return;
    }

    isOpen.value = false;
    setBodyLock(false);
}

function onKeydown(event) {
    if (event.key === 'Escape' && isOpen.value) {
        closeMenu();
        document.getElementById('menu-toggle')?.focus();
    }
}

function onResize() {
    // The menu panel only exists below Small Desktop
    if (window.innerWidth >= 980) {
        closeMenu();
    }
}

onMounted(() => {
    window.addEventListener('keydown', onKeydown);
    window.addEventListener('resize', onResize);
    removeNavigateListener = router.on('navigate', closeMenu);
});

onBeforeUnmount(() => {
    window.removeEventListener('keydown', onKeydown);
    window.removeEventListener('resize', onResize);
    removeNavigateListener?.();
    setBodyLock(false);
});
</script>

<template>
    <header class="site-header">
        <div class="container site-header__inner">
            <Link href="/" class="site-header__brand" @click="closeMenu">
                <img
                    v-if="site.logo"
                    :src="site.logo"
                    :alt="site.name"
                    class="site-header__logo"
                    width="140"
                    height="40"
                />
                <span v-else class="site-header__wordmark">{{ site.name }}</span>
            </Link>

            <button
                id="menu-toggle"
                type="button"
                class="site-header__toggle"
                :aria-expanded="isOpen ? 'true' : 'false'"
                aria-controls="site-menu"
                :aria-label="isOpen ? 'Close menu' : 'Open menu'"
                @click="toggleMenu"
            >
                <span class="site-header__toggle-bar" aria-hidden="true"></span>
                <span class="site-header__toggle-bar" aria-hidden="true"></span>
                <span class="site-header__toggle-bar" aria-hidden="true"></span>
            </button>

            <nav
                id="site-menu"
                class="site-header__nav"
                :class="{ 'is-open': isOpen }"
                aria-label="Main"
            >
                <ul class="site-header__links">
                    <li v-for="link in navLinks" :key="link.href">
                        <Link v-if="!link.href.includes('#')" :href="link.href" class="site-header__link" @click="closeMenu">
                            {{ link.label }}
                        </Link>
                        <a v-else :href="link.href" class="site-header__link" @click="closeMenu">{{ link.label }}</a>
                    </li>
                </ul>

                <div class="site-header__actions">
                    <template v-if="user">
                        <Link href="/account" class="site-header__link" @click="closeMenu">{{ user.name }}</Link>
                        <Link href="/logout" method="post" as="button" class="btn btn--ghost btn--sm">Log out</Link>
                    </template>
                    <template v-else>
                        <Link href="/login" class="site-header__link" @click="closeMenu">Log in</Link>
                    </template>
                    <a href="/#contact" class="btn btn--primary btn--sm" @click="closeMenu">Contact us</a>
                </div>
            </nav>
        </div>
    </header>
</template>

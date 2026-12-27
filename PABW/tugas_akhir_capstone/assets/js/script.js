// =================================
// EFEK PARALLAX HERO
// =================================

window.addEventListener("scroll", function () {
    const hero = document.querySelector(".hero");
    const gambarHero = document.querySelector(".hero-image img");

    if (!hero || !gambarHero) return;

    const posisiScroll = Math.max(
        0,
        -hero.getBoundingClientRect().top
    );

    gambarHero.style.transform =
        `translateY(${posisiScroll * 0.15}px)`;
});
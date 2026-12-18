// Plays <canvas data-lottie="..."> animations once they scroll into view. The player is fetched only when a page has one.
const seen = new WeakSet();
let player;

const load = () => player ??= Promise.all([
    import('@lottiefiles/dotlottie-web'),
    import('@lottiefiles/dotlottie-web/dotlottie-player.wasm?url'),
]).then(([{ DotLottie }, wasm]) => {
    DotLottie.setWasmUrl(wasm.default); // served by us rather than a public CDN
    return DotLottie;
});

const watcher = new IntersectionObserver((entries) => entries.forEach(async ({ isIntersecting, target }) => {
    if (! isIntersecting) return;
    watcher.unobserve(target);
    const DotLottie = await load();
    const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
    new DotLottie({ canvas: target, src: target.dataset.lottie, loop: ! still, autoplay: ! still });
}));

const scan = () => document.querySelectorAll('canvas[data-lottie]').forEach((canvas) => {
    if (seen.has(canvas)) return;
    seen.add(canvas);
    watcher.observe(canvas);
});

scan();
new MutationObserver(scan).observe(document.body, { childList: true, subtree: true });

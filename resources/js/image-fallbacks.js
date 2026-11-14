const styleLoaders = {
    avatar: () => import('@dicebear/pixel-art'),
    author: () => import('@dicebear/pixel-art'),
    book: () => import('@dicebear/shapes'),
};

async function createFallbackImage(type, seed) {
    const loadStyle = Object.prototype.hasOwnProperty.call(styleLoaders, type)
        ? styleLoaders[type]
        : null;

    if (!loadStyle) {
        throw new Error(`Unknown image fallback type: ${type}`);
    }

    const [{ createAvatar }, style] = await Promise.all([
        import('@dicebear/core'),
        loadStyle(),
    ]);

    return createAvatar(style, {
        seed,
        size: 128,
        backgroundColor: ['b6e3f4', 'c0aede', 'd1d4f9', 'f1f4dc'],
    }).toDataUri();
}

async function applyFallback(image) {
    if (image.dataset.fallbackApplied) {
        return;
    }

    image.dataset.fallbackApplied = 'true';

    try {
        image.src = await createFallbackImage(
            image.dataset.imageFallback,
            image.dataset.imageSeed?.trim() || 'library',
        );
    } catch (error) {
        console.error('Unable to generate a local image fallback.', error);
    }
}

const lazyFallbackObserver = 'IntersectionObserver' in window
    ? new IntersectionObserver((entries, observer) => {
        entries.forEach((entry) => {
            if (entry.isIntersecting) {
                observer.unobserve(entry.target);
                void applyFallback(entry.target);
            }
        });
    })
    : null;

document.querySelectorAll('img[data-image-fallback]').forEach((image) => {
    const fallbackIfNeeded = () => {
        if (image.loading === 'lazy' && lazyFallbackObserver) {
            lazyFallbackObserver.observe(image);
            return;
        }

        void applyFallback(image);
    };

    image.addEventListener('error', fallbackIfNeeded, { once: true });

    if (!image.getAttribute('src')?.trim() || (image.complete && image.naturalWidth === 0)) {
        fallbackIfNeeded();
    }
});

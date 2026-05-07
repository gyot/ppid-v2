const ensureTag = (selector, factory) => {
    let tag = document.head.querySelector(selector);

    if (!tag) {
        tag = factory();
        document.head.appendChild(tag);
    }

    return tag;
};

export const applySeo = ({
    title,
    description,
    canonicalUrl,
    robots = 'index,follow',
    image,
    type = 'website',
    schema,
} = {}) => {
    document.title = title || 'Portal Resmi PPID BPMP NTB';

    const descriptionTag = ensureTag('meta[name="description"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('name', 'description');
        return meta;
    });

    descriptionTag.setAttribute('content', description || '');

    const robotsTag = ensureTag('meta[name="robots"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('name', 'robots');
        return meta;
    });

    robotsTag.setAttribute('content', robots);

    const ogTitle = ensureTag('meta[property="og:title"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('property', 'og:title');
        return meta;
    });

    ogTitle.setAttribute('content', title || '');

    const ogDescription = ensureTag('meta[property="og:description"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('property', 'og:description');
        return meta;
    });

    ogDescription.setAttribute('content', description || '');

    const ogType = ensureTag('meta[property="og:type"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('property', 'og:type');
        return meta;
    });

    ogType.setAttribute('content', type);

    const ogImage = ensureTag('meta[property="og:image"]', () => {
        const meta = document.createElement('meta');
        meta.setAttribute('property', 'og:image');
        return meta;
    });

    if (image) {
        ogImage.setAttribute('content', image);
    }

    const canonical = ensureTag('link[rel="canonical"]', () => {
        const link = document.createElement('link');
        link.setAttribute('rel', 'canonical');
        return link;
    });

    canonical.setAttribute('href', canonicalUrl || window.location.href);

    const existingSchema = document.head.querySelector('script[data-ppid-schema]');
    existingSchema?.remove();

    if (schema) {
        const script = document.createElement('script');
        script.type = 'application/ld+json';
        script.dataset.ppidSchema = 'true';
        script.textContent = JSON.stringify(schema);
        document.head.appendChild(script);
    }
};

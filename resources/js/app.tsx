import { PageLayout } from '@/layouts/page-layout';
import '@fontsource/inter/400.css';
import '@fontsource/inter/500.css';
import '@fontsource/inter/600.css';
import '@fontsource/inter/700.css';
import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';
import '../css/app.css';
import { initializeTheme } from './hooks/use-appearance';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),

    resolve: (name) => {
        const pages = import.meta.glob('./Pages/**/*.tsx', { eager: true });
        const page = pages[`./Pages/${name}.tsx`];
        // eslint-disable-next-line @typescript-eslint/ban-ts-comment
        // @ts-expect-error
        page.default.layout = page.default.layout || ((page) => <PageLayout children={page} />);
        return page;
    },

    setup({ el, App, props }) {
        const root = createRoot(el);
        root.render(<App {...props} />); // You can also wrap here if you want layout persistent
    },

    progress: { color: '#4B5563' },
});

// Set light/dark mode
initializeTheme();

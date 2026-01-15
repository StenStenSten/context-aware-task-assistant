import 'vite/modulepreload-polyfill';
import RefreshRuntime from 'react-refresh/runtime';

if (import.meta.hot) {
    RefreshRuntime.injectIntoGlobalHook(window);
    window.$RefreshReg$ = () => { };
    window.$RefreshSig$ = () => (type) => type;
    window.__vite_plugin_react_preamble_installed__ = true;
}

import '../css/app.css';
import './bootstrap';
import { createRoot } from 'react-dom/client';

import Onboarding from './onboarding'; 

// Render Onboarding if its root exists
const onboardingEl = document.getElementById('onboarding-root');
if (onboardingEl) {
    createRoot(onboardingEl).render(<Onboarding />);
}

import 'vite/modulepreload-polyfill';
import '../css/app.css';
import './bootstrap';
import { createRoot } from 'react-dom/client';

import Onboarding from './onboarding';

const onboardingEl = document.getElementById('onboarding-root');
if (onboardingEl) {
    createRoot(onboardingEl).render(<Onboarding />);
}

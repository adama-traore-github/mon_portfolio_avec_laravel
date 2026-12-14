import './bootstrap';

/**
 * Initialise le thème clair/sombre et met à jour les icônes associées.
 */
function initThemeToggle() {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    const desktopIcon = document.querySelector('#desktop-theme-btn i');
    const mobileIcon = document.querySelector('#mobile-theme-icon');
    const mobileText = document.querySelector('#mobile-theme-text');
    const mobileButton = document.querySelector('#mobile-menu [data-theme-toggle]');

    const updateThemeIcons = (isLight) => {
        if (isLight) {
            desktopIcon?.classList.replace('fa-sun', 'fa-moon');
            mobileIcon?.classList.replace('fa-sun', 'fa-moon');
            if (mobileText && mobileButton) {
                mobileText.textContent = mobileButton.dataset.darkLabel || 'Dark Mode';
            }
        } else {
            desktopIcon?.classList.replace('fa-moon', 'fa-sun');
            mobileIcon?.classList.replace('fa-moon', 'fa-sun');
            if (mobileText && mobileButton) {
                mobileText.textContent = mobileButton.dataset.lightLabel || 'Light Mode';
            }
        }
    };

    updateThemeIcons(document.documentElement.classList.contains('theme-light'));

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const html = document.documentElement;
            html.classList.toggle('theme-light');
            const isLight = html.classList.contains('theme-light');

            if (isLight) {
                localStorage.setItem('theme', 'light');
            } else {
                localStorage.removeItem('theme');
            }

            updateThemeIcons(isLight);
        });
    });
}

/**
 * Initialise le menu mobile et le défilement fluide sur les ancres locales.
 */
function initNavigation() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            const isHidden = menu.classList.toggle('hidden');
            btn.setAttribute('aria-expanded', String(!isHidden));
        });
    }

    document.querySelectorAll('a[href*="#"]').forEach((anchor) => {
        anchor.addEventListener('click', function (e) {
            const url = new URL(this.href, window.location.origin);
            if (url.pathname !== window.location.pathname || !url.hash || url.hash === '#') {
                return;
            }

            const targetElement = document.querySelector(url.hash);
            if (!targetElement) {
                return;
            }

            e.preventDefault();

            if (menu && !menu.classList.contains('hidden')) {
                menu.classList.add('hidden');
                btn?.setAttribute('aria-expanded', 'false');
            }

            window.scrollTo({
                top: targetElement.offsetTop - 80,
                behavior: 'smooth',
            });

            if (history.pushState) {
                history.pushState(null, '', url.hash);
            } else {
                window.location.hash = url.hash;
            }
        });
    });
}

/**
 * Initialise le filtrage par catégorie et la pagination des projets.
 */
function initProjectFilters() {
    const filterBtns = document.querySelectorAll('#project-filters .filter-btn');
    const projectCards = Array.from(document.querySelectorAll('#projects-grid .project-card'));
    const controlsContainer = document.getElementById('projects-controls');

    if (!filterBtns.length || !projectCards.length || !controlsContainer) {
        return;
    }

    const ITEMS_PER_PAGE = 6;
    const prevLabel = controlsContainer.dataset.prevLabel || 'Previous';
    const nextLabel = controlsContainer.dataset.nextLabel || 'Next';
    let currentFilter = 'all';
    let currentPage = 1;

    const getFilteredCards = () => {
        if (currentFilter === 'all') {
            return projectCards;
        }
        return projectCards.filter((card) => {
            const categories = (card.getAttribute('data-category') || '').split(' ');
            return categories.includes(currentFilter);
        });
    };

    const scrollToProjects = () => {
        const projectsSection = document.getElementById('projects');
        if (projectsSection) {
            projectsSection.scrollIntoView({ behavior: 'smooth' });
        }
    };

    const renderPaginationControls = (totalPages) => {
        controlsContainer.innerHTML = '';
        if (totalPages <= 1) {
            return;
        }

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        const isFirst = currentPage === 1;
        prevBtn.disabled = isFirst;
        prevBtn.className = `px-4 py-2 rounded-xl border transition-all font-semibold text-sm inline-flex items-center gap-2 ${
            isFirst
                ? 'bg-slate-900/50 border-slate-800 text-slate-600 cursor-not-allowed'
                : 'bg-slate-800 border-slate-700 text-slate-300 hover:text-white hover:bg-slate-700 shadow-md'
        }`;
        prevBtn.innerHTML = `<i class="fa-solid fa-chevron-left text-xs" aria-hidden="true"></i> <span>${prevLabel}</span>`;
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                render();
                scrollToProjects();
            }
        });
        controlsContainer.appendChild(prevBtn);

        const pagesWrapper = document.createElement('div');
        pagesWrapper.className = 'flex items-center gap-2 px-1';

        for (let i = 1; i <= totalPages; i++) {
            const pageBtn = document.createElement('button');
            pageBtn.type = 'button';
            const isActive = i === currentPage;
            pageBtn.setAttribute('aria-current', isActive ? 'page' : 'false');
            pageBtn.className = `w-10 h-10 rounded-xl font-bold text-sm transition-all duration-300 ${
                isActive
                    ? 'bg-cyan-500 text-slate-950 shadow-lg shadow-cyan-500/30 border border-cyan-400'
                    : 'bg-slate-800 text-slate-300 hover:bg-slate-700 hover:text-white border border-slate-700'
            }`;
            pageBtn.textContent = String(i);
            pageBtn.addEventListener('click', () => {
                currentPage = i;
                render();
                scrollToProjects();
            });
            pagesWrapper.appendChild(pageBtn);
        }
        controlsContainer.appendChild(pagesWrapper);

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        const isLast = currentPage === totalPages;
        nextBtn.disabled = isLast;
        nextBtn.className = `px-4 py-2 rounded-xl border transition-all font-semibold text-sm inline-flex items-center gap-2 ${
            isLast
                ? 'bg-slate-900/50 border-slate-800 text-slate-600 cursor-not-allowed'
                : 'bg-slate-800 border-slate-700 text-slate-300 hover:text-white hover:bg-slate-700 shadow-md'
        }`;
        nextBtn.innerHTML = `<span>${nextLabel}</span> <i class="fa-solid fa-chevron-right text-xs" aria-hidden="true"></i>`;
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                render();
                scrollToProjects();
            }
        });
        controlsContainer.appendChild(nextBtn);
    };

    const render = () => {
        const filteredCards = getFilteredCards();
        const totalPages = Math.ceil(filteredCards.length / ITEMS_PER_PAGE) || 1;

        currentPage = Math.max(1, Math.min(currentPage, totalPages));

        projectCards.forEach((card) => {
            card.style.display = 'none';
        });

        const startIndex = (currentPage - 1) * ITEMS_PER_PAGE;
        const pageCards = filteredCards.slice(startIndex, startIndex + ITEMS_PER_PAGE);
        pageCards.forEach((card) => {
            card.style.display = 'flex';
        });

        renderPaginationControls(totalPages);
    };

    filterBtns.forEach((btn) => {
        btn.addEventListener('click', () => {
            currentFilter = btn.getAttribute('data-filter') || 'all';
            currentPage = 1;

            filterBtns.forEach((b) => {
                b.setAttribute('aria-pressed', 'false');
                b.classList.remove('active', 'bg-cyan-500', 'text-slate-950', 'shadow-cyan-500/20');
                b.classList.add('bg-slate-800', 'text-slate-300', 'hover:bg-slate-700', 'border', 'border-slate-700');
            });

            btn.setAttribute('aria-pressed', 'true');
            btn.classList.add('active', 'bg-cyan-500', 'text-slate-950', 'shadow-cyan-500/20');
            btn.classList.remove('bg-slate-800', 'text-slate-300', 'hover:bg-slate-700', 'border', 'border-slate-700');

            render();
        });
    });

    render();
}

/**
 * Initialise la soumission AJAX du formulaire de contact avec vérification stricte HTTP.
 */
function initContactForm() {
    const form = document.getElementById('contact-form');
    const feedback = document.getElementById('form-message');

    if (!form || !feedback) {
        return;
    }

    const submitButton = form.querySelector('button[type="submit"]');

    const setFeedback = (message, isError) => {
        feedback.textContent = message;
        feedback.classList.remove('hidden', 'text-green-400', 'bg-green-500/10', 'border-green-500/30', 'text-red-400', 'bg-red-500/10', 'border-red-500/30');
        feedback.classList.add('border');
        if (isError) {
            feedback.classList.add('text-red-400', 'bg-red-500/10', 'border-red-500/30');
        } else {
            feedback.classList.add('text-green-400', 'bg-green-500/10', 'border-green-500/30');
        }
    };

    form.addEventListener('submit', async (event) => {
        event.preventDefault();
        if (!submitButton) {
            return;
        }

        const sendingLabel = form.dataset.sendingLabel || 'Sending...';
        const sendLabel = form.dataset.sendLabel || 'Send Message';
        const successLabel = form.dataset.successLabel || 'Message sent!';
        const errorLabel = form.dataset.errorLabel || 'Error occurred';
        const rateLimitLabel = form.dataset.rateLimitLabel || errorLabel;
        const validationLabel = form.dataset.validationLabel || errorLabel;

        submitButton.disabled = true;
        submitButton.innerHTML = `<i class="fa-solid fa-spinner animate-spin" aria-hidden="true"></i> <span>${sendingLabel}</span>`;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
            });

            const payload = await response.json().catch(() => ({}));

            if (!response.ok) {
                if (response.status === 429) {
                    setFeedback(rateLimitLabel, true);
                } else if (response.status === 422) {
                    const firstError = payload.errors ? Object.values(payload.errors).flat()[0] : null;
                    setFeedback(firstError || validationLabel, true);
                } else {
                    setFeedback(payload.message || errorLabel, true);
                }
                return;
            }

            setFeedback(payload.message || successLabel, false);
            form.reset();
        } catch {
            setFeedback(errorLabel, true);
        } finally {
            submitButton.disabled = false;
            submitButton.innerHTML = `<i class="fa-solid fa-paper-plane" aria-hidden="true"></i> <span>${sendLabel}</span>`;
        }
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initNavigation();
    initProjectFilters();
    initContactForm();
});

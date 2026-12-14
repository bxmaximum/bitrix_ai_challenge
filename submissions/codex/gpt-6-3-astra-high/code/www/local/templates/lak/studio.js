document.addEventListener('DOMContentLoaded', () => {
    const header = document.querySelector('.mast');
    if (!header) return;
    const toggle = header.querySelector('.hamb');
    const menu = open => {
        header.classList.toggle('open', open);
        toggle.setAttribute('aria-expanded', String(open));
    };
    toggle.onclick = () => menu(!header.classList.contains('open'));
    header.onclick = e => { if (e.target.closest('a')) menu(false); };
    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && header.classList.contains('open')) {
            menu(false);
            toggle.focus();
        }
    });
    document.querySelector('.notice button').onclick = e => {
        e.target.parentElement.hidden = true;
        document.documentElement.style.setProperty('--bar', '0px');
    };
    const viewer = document.querySelector('.viewer');
    document.querySelectorAll('.zoom').forEach(button => {
        button.onclick = () => {
            const image = button.querySelector('img');
            Object.assign(viewer.querySelector('img'), {src: image.src, alt: image.alt});
            viewer.showModal();
        };
    });
    viewer.onclick = e => { if (!e.target.matches('img')) viewer.close(); };
    document.querySelectorAll('.shelf').forEach(shelf => {
        const track = shelf.querySelector('.track');
        const arrows = shelf.querySelector('.arrows');
        const [prev, next] = arrows.children;
        const update = () => {
            const end = track.scrollWidth - track.clientWidth;
            arrows.hidden = end < 2;
            prev.disabled = track.scrollLeft < 2;
            next.disabled = end - track.scrollLeft < 2;
        };
        new ResizeObserver(update).observe(track);
        track.onscroll = update;
        [prev,next].forEach((button, i) => button.onclick = () => {
            const step = track.children[1].offsetLeft - track.children[0].offsetLeft;
            track.scrollBy({left: i ? step : -step, behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth'});
        });
    });
    const observer = new IntersectionObserver(entries => entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('in');
            observer.unobserve(entry.target);
        }
    }));
    document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
});

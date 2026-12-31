import { Link, router } from '@inertiajs/react';
import { useEffect, useLayoutEffect, useRef, useState, type CSSProperties, type ReactNode } from 'react';

export type Site = { name: string; subtitle: string | null; crest: string | null; banner: string | null };
export type MenuItem = { href: string; label: string; current: boolean };

export default function Layout({ site, menu, home, children }: { site: Site; menu: MenuItem[]; home: boolean; children: ReactNode }) {
    const [open, setOpen] = useState(false);
    const [scrolled, setScrolled] = useState(false);
    const header = useRef<HTMLElement>(null);
    const name = useRef<HTMLSpanElement>(null);
    const row = useRef<HTMLElement>(null);

    useEffect(() => router.on('navigate', () => setOpen(false)), []);

    // "Scrolled" once the banner is gone: the top bar then shows the crest and name.
    useEffect(() => {
        const update = () => {
            const wide = row.current && row.current.offsetParent !== null;
            setScrolled(wide ? row.current!.getBoundingClientRect().top <= 1 : window.scrollY > 260);
        };
        update();
        window.addEventListener('scroll', update, { passive: true });
        window.addEventListener('resize', update);
        return () => {
            window.removeEventListener('scroll', update);
            window.removeEventListener('resize', update);
        };
    }, []);

    // The name fills its line, whatever its length.
    useLayoutEffect(() => {
        const fit = () => {
            const element = name.current;
            if (!element || !header.current) return;
            const width = header.current.clientWidth;
            const wide = window.matchMedia('(min-width: 48rem)').matches;
            const space = wide ? Math.min(width * 0.94, 700) - (width > 700 ? 155 : 76) : Math.min(width * 0.92, 600);
            element.style.fontSize = '100px';
            element.style.fontSize = `${Math.min((100 * space) / element.offsetWidth, 170)}px`;
        };
        fit();
        document.fonts.load('100px Italianno').then(fit);
        window.addEventListener('resize', fit);
        return () => window.removeEventListener('resize', fit);
    }, [site.name]);

    const brand = (
        <Link className="merkki" href="/">
            {site.crest && <img src={site.crest} alt="" />}
            <span>
                <b>{site.name}</b>
                <small>{site.subtitle}</small>
            </span>
        </Link>
    );

    const links = menu.map((item) => (
        <Link key={item.href} href={item.href} aria-current={item.current ? 'page' : undefined}>
            {item.label}
        </Link>
    ));

    const style = site.banner ? ({ '--banneri': `url("${site.banner}")` } as CSSProperties) : undefined;

    return (
        <div className={`sivu${scrolled ? ' ohi' : ''}${open ? ' auki' : ''}`} style={style}>
            <div className="bar">
                {brand}
                <button type="button" className="nap" aria-expanded={open} onClick={() => setOpen(true)}>
                    Valikko
                    <svg width="16" height="12" viewBox="0 0 16 12" stroke="currentColor" strokeWidth="2" strokeLinecap="round" aria-hidden="true">
                        <path d="M1 1h14M1 6h14M1 11h14" />
                    </svg>
                </button>
            </div>
            <header ref={header}>
                <Link href="/" className="otsake">
                    {site.crest && <img src={site.crest} alt={`${site.name}: vaakuna`} />}
                    <p className="nimi">
                        <span ref={name}>{site.name}</span>
                    </p>
                    {site.subtitle && <p className="alanimi">{site.subtitle}</p>}
                </Link>
            </header>
            <nav className="linkit" ref={row} aria-label="Päävalikko">
                {brand}
                {links}
            </nav>
            <main className="leveys">{children}</main>
            <nav className="valikko" aria-label="Valikko">
                {brand}
                {links}
                <button type="button" className="nap sulje" aria-label="Sulje" onClick={() => setOpen(false)}>
                    <svg width="16" height="16" viewBox="0 0 16 16" stroke="currentColor" strokeWidth="2" strokeLinecap="round" aria-hidden="true">
                        <path d="M2 2l12 12M14 2L2 14" />
                    </svg>
                </button>
            </nav>
        </div>
    );
}

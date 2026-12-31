import { Head, Link } from '@inertiajs/react';
import Layout, { type MenuItem, type Site } from '../Components/Layout';

type PageLink = { href: string; title: string; description: string | null };
type Product = { id: number; name: string; price: string | null; image: string | null; description: string | null };

type Props = {
    title: string;
    site: Site;
    menu: MenuItem[];
    page: { title: string; lang: string; home: boolean; lead: string | null; body: string };
    cards: PageLink[];
    children: PageLink[];
    footerLinks: PageLink[];
    products: Product[];
};

export default function Page({ title, site, menu, page, cards, children, footerLinks, products }: Props) {
    return (
        <Layout site={site} menu={menu} home={page.home}>
            <Head>
                <title>{title}</title>
            </Head>
            <article lang={page.lang}>
                {!page.home && <h1 className="otsikko">{page.title}</h1>}
                {page.lead && <p className="ingressi">{page.lead}</p>}
                {cards.length > 0 && <Cards links={cards} />}
                {/* Sanitised on the server. */}
                {page.body && <div className="teksti" dangerouslySetInnerHTML={{ __html: page.body }} />}
                {products.length > 0 && (
                    <ul className="tuotteet">
                        {products.map((product) => (
                            <li key={product.id} className="kortti">
                                {product.image && <img src={product.image} alt="" loading="lazy" />}
                                <h2>{product.name}</h2>
                                {product.price && <p className="hinta">{product.price}</p>}
                                {product.description && <p>{product.description}</p>}
                            </li>
                        ))}
                    </ul>
                )}
                {children.length > 0 && <Cards links={children} />}
                {footerLinks.length > 0 && (
                    <p className="alalinkit">
                        {footerLinks.map((link) => (
                            <Link key={link.href} href={link.href}>
                                {link.title}
                            </Link>
                        ))}
                    </p>
                )}
            </article>
        </Layout>
    );
}

function Cards({ links }: { links: PageLink[] }) {
    return (
        <div className="kortit">
            {links.map((link) => (
                <Link key={link.href} className="kortti" href={link.href}>
                    <h2>{link.title}</h2>
                    {link.description && <p>{link.description}</p>}
                </Link>
            ))}
        </div>
    );
}

(() => {
'use strict';

const $ = (s, el = document) => el.querySelector(s);
const $$ = (s, el = document) => [...el.querySelectorAll(s)];
const root = document.documentElement;
const body = document.body;
const finePointer = matchMedia('(hover: hover) and (pointer: fine)').matches;
const motionOn = () => !root.classList.contains('motion-off');
const store = {
    get: (k) => { try { return localStorage.getItem(k); } catch (e) { return null; } },
    set: (k, v) => { try { localStorage.setItem(k, v); } catch (e) { /* storage unavailable */ } }
};
const indexChildren = (els) => els.forEach((el, i) => el.style.setProperty('--i', i));

// --- LATEST PROJECTS (featured products first) ---
// Projects without a screenshot get an illustrated cover. Set `image` on any entry to use a screenshot instead.
const owners = {
    evolv: {
        type: "professional", company: "Evolv Clothing", role: "Full Stack Developer",
        ownershipNote: "Built as part of my role at Evolv Clothing. This is an internal company application."
    },
    ds: {
        type: "professional", company: "Dhanalakshmi Srinivasan Chit Funds", role: "Software Developer",
        ownershipNote: "Contributed to this product as part of my professional role at Dhanalakshmi Srinivasan Chit Funds."
    },
    bnd: {
        type: "freelance", company: "BuildNexDev", role: "Developer / BuildNexDev",
        ownershipNote: "Developed through BuildNexDev."
    },
    indie: {
        type: "independent", company: "Independent", role: "Developer",
        ownershipNote: "Independent development project."
    }
};
const latest = (owner, id, name, icon, hue, platforms, technologies, description, responsibilities, links = []) =>
    ({ ...owners[owner], id, name, icon, hue, platforms, technologies, description, responsibilities, links, image: "", latest: true });
// A featured product with a live link. `fullShot` shows the whole screenshot without cropping.
const featured = (id, name, icon, hue, platforms, technologies, description, responsibilities, url) => ({
    ...latest('bnd', id, name, icon, hue, platforms, technologies, description, responsibilities,
        [{ label: 'Open Live App', url, icon: 'fa-solid fa-up-right-from-square' }]),
    image: `Assets/${id}.jpg`, fullShot: true
});

const latestProjects = [
    featured('chitsolution', 'Chit Fund ERP', 'fa-piggy-bank', 220, ['ERP', 'Website'],
        ['React', 'TypeScript', 'Redux', 'Node.js', 'MySQL'],
        'Chit fund ERP (Chit Solution) that brings members, chit groups, auctions, collections, and accounts into one secure workspace, paired with a public website.',
        ['Member, chit group, and enrollment management', 'Auction and bidding workflows', 'Collections, receipts, cheques, and agent commissions', 'Accounts and vouchers with business reports', 'Legal case files, HR, and payroll modules', 'Role-based access and a public website with plans and a calculator'],
        'https://chitcare.buildnexdev.in/login'),
    featured('studio', 'Buildnex Studio', 'fa-camera', 42, ['SaaS', 'PWA'],
        ['React', 'TypeScript', 'Node.js', 'AI Face Match'],
        'Multi-tenant photography studio platform for managing events and delivering photos live through QR galleries, AI face matching, and client proofing.',
        ['Studio management, bookings, and expense tracking', 'Event galleries shared instantly with QR codes', 'AI face matching so guests can find their photos', 'Client proofing, approvals, and photo delivery', 'Print orders with one login for the whole studio team'],
        'https://studio.buildnexdev.in/login'),
    featured('shopos', 'BuildNex ShopOS POS', 'fa-cash-register', 22, ['POS', 'E-commerce', 'Admin Panel'],
        ['React', 'TypeScript', 'Redux', 'Node.js'],
        'Multi-store retail platform that combines point-of-sale billing, inventory, customer management, finance, and an online storefront in one panel.',
        ['Built POS screens for billing, held bills, returns, exchanges, and end-of-day', 'Catalog, stock, supplier, and warehouse management', 'CRM features including loyalty, memberships, and gift cards', 'Finance modules for accounts, expenses, and ledgers', 'Online storefront with cart, wishlist, checkout, and order admin'],
        'https://pos.buildnexdev.in/login'),
    latest('evolv', 'sapinsights', 'SAP Insight Reports', 'fa-chart-column', 205, ['Reporting Portal'],
        ['PHP', 'SAP OData', 'JavaScript', 'Nginx'],
        'Internal reporting portal that brings SAP sales, fabric, trims, procurement, production, and purchase order data into one searchable workspace, with costing validation workflows.',
        ['Integrated SAP OData services for sales, procurement, and production reports', 'Built fabric, trims, and purchase order reporting modules', 'Worked on purchase order costing validation and approval workflows', 'Added saved table preferences, access control, and audit logs', 'Improved reporting performance and data loading']),
    latest('evolv', 'visitor', 'Visitor Management', 'fa-id-card', 160, ['Internal Web App'],
        ['Laravel', 'PHP', 'SQL Server', 'REST APIs'],
        'Visitor management system covering pre-registration, approvals, check-in and check-out, visitor passes, and customer visit tracking.',
        ['Visitor registration and pre-registration flows', 'Approval, check-in, check-out, and visitor pass handling', 'Dashboard statistics, notifications, and audit logs', 'Visitor reports with CSV export', 'Customer visit tracking module']),
    latest('evolv', 'bom', 'BOM Master ERP', 'fa-sitemap', 245, ['Enterprise Web App'],
        ['Next.js', 'TypeScript', 'Laravel', 'PostgreSQL'],
        'Modern bill of materials application that replaces a legacy master-data tool, with dedicated modules for finished goods, fabric, trims, variants, and master codes.',
        ['Rebuilt a legacy BOM master tool as a modern web application', 'Finished goods, fabric, trims, variants, and master code modules', 'Validated forms and data tables with React Hook Form, Zod, and TanStack', 'Laravel REST API with read-only access to legacy master data', 'Role-restricted access and company portal sign-in']),
    latest('evolv', 'workboard', 'WorkBoard', 'fa-table-columns', 270, ['Internal Web App'],
        ['React', 'TypeScript', 'Node.js', 'SQL Server'],
        'Team task management tool with drag-and-drop boards, automations, templates, and calendar, table, and dashboard views.',
        ['Drag-and-drop kanban boards, lists, and cards', 'Checklists, labels, custom fields, and card templates', 'Board, calendar, table, and dashboard views', 'Automation rules and member access controls', 'Express REST API backed by SQL Server']),
    latest('evolv', 'aisales', 'AI Sales Assistant', 'fa-wand-magic-sparkles', 290, ['AI Chat', 'Internal Web App'],
        ['React', 'TypeScript', 'Node.js', 'LLM Tool Calling'],
        'Conversational business assistant that answers questions about sales, utilization, and bookings using approved tools over company data, with charts and exportable results.',
        ['Chat interface with metrics, charts, and result views', 'LLM planner that calls only approved business tools', 'Sales analytics with access-aware data queries', 'Date-range handling, exports, and audit logging']),
    latest('evolv', 'zcost', 'zCost Sales Costing', 'fa-calculator', 35, ['Internal Web App'],
        ['PHP', 'JavaScript', 'SAP OData', 'Bootstrap'],
        'Sales costing application for creating and maintaining quotation cost sheets covering fabric, trims, packing, and overheads, connected to SAP.',
        ['Create costing sheets for quotations and sales orders', 'Copy costing from a reference sales order', 'Edit fabric, trims, and pricing on existing quotations', 'Review, lock, and approve cost sheets', 'SAP integration and an audit trail of saved changes']),
    latest('evolv', 'meeting', 'Meeting Room Booking', 'fa-calendar-check', 185, ['Internal Web App', 'Display Screens'],
        ['React', 'TypeScript', 'Node.js', 'Socket.IO'],
        'Conference hall and meeting room booking system with an interactive calendar, real-time availability, events, and live display screens.',
        ['Calendar-based booking with availability checks', 'Real-time updates over Socket.IO', 'Hall, facility, event, and department management', 'Role-based permissions and portal single sign-on', 'Live display screens, reports, and audit logs']),
    latest('evolv', 'sapkpis', 'SAP KPI Dashboard', 'fa-gauge-high', 145, ['Web Dashboard'],
        ['PHP', 'SAP OData', 'JavaScript', 'MVC'],
        'Operational KPI dashboard that pulls live SAP data into focused views for sales orders, quotations, customers, materials, procurement, and bills of materials.',
        ['Structured the application with a PHP MVC architecture', 'Connected each module to SAP OData services', 'Sales order, quotation, and customer dashboards', 'Material, procurement, and BOM dashboards']),
    latest('indie', 'dav', 'DAV Civil Services Portal', 'fa-graduation-cap', 15, ['Website', 'Portal UI'],
        ['React', 'TypeScript', 'Vite', 'Recharts'],
        'Multi-page website and portal interface for a civil services residential programme, with admissions, online applications, and dashboards for admins, staff, and students.',
        ['Public pages for academics, admissions, faculty, alumni, and news', 'Online application and application tracking screens', 'Separate admin, staff, and student dashboards', 'Chart-driven summaries with Recharts']),
    latest('evolv', 'evolvops', 'Evolv Operations Dashboard', 'fa-shirt', 220, ['Web Dashboard'],
        ['PHP', 'MVC', 'MySQL'],
        'Centralized apparel operations dashboard for monitoring sales, customers, inventory, materials, and production.',
        ['Set up a PHP MVC structure with central routing', 'Dashboard, sales, and customer modules', 'Inventory, materials, and production modules', 'Operational reporting views']),
    latest('indie', 'dealership', 'Vehicle Dealership Website', 'fa-car', 0, ['Website', 'Admin Panel'],
        ['Laravel', 'Blade', 'MySQL', 'Bootstrap'],
        'Responsive car dealership website based on a reference design, with a database-driven model showroom managed from an authenticated admin panel.',
        ['Built the responsive public site with Blade and Bootstrap', 'Database-driven model showroom', 'Admin CRUD for showroom models behind authentication', 'API endpoints for showroom data'],
        [{ label: 'View on GitHub', url: 'https://github.com/Nandhasv05/vehicle_dealership-_website', icon: 'fa-brands fa-github' }]),
    latest('ds', 'chitcare', 'ChitCare & RD Fund', 'fa-coins', 50, ['Enterprise Web App'],
        ['React', 'TypeScript', 'Node.js', 'PHP', 'MySQL'],
        'Financial management applications for chit fund and recurring deposit operations, covering members, agents, branches, collections, dues, and reporting.',
        ['Branch, zone, agent, and staff management modules', 'Dues tracking and operational dashboards', 'Business reports and a configurable report builder', 'Excel and PDF exports', 'JWT-secured APIs and PHP-based RD fund modules'])
];

// --- PROJECT DATA STRUCTURE ---
const projectsData = [
    // PROFESSIONAL WORK
    {
        id: "squarenow",
        name: "SquareNow",
        type: "professional",
        company: "Kapiital Kapslock",
        description: "Contributed to the development and maintenance of the SquareNow digital platform, working on web and mobile application features, user workflows, API integrations, bug fixes, and ongoing enhancements.",
        role: "Frontend Developer",
        responsibilities: [
            "Contributed to digital platform development",
            "Worked on web and mobile application features",
            "User workflows and API integrations",
            "Bug fixes and ongoing enhancements"
        ],
        technologies: ["React", "React Native", "REST APIs"],
        platforms: ["Web App", "Mobile App"],
        image: "Assets/squareNow.png",
        links: [
            { label: "Web App", url: "https://auto.squarenow.in/", icon: "fa-solid fa-up-right-from-square" }
            // Mobile app verified URL is not available, so button omitted
        ],
        ownershipNote: "Contributed to this product as part of my professional role at Kapiital Kapslock."
    },
    {
        id: "getitnow",
        name: "GetItNow",
        type: "professional",
        company: "Kapiital Kapslock",
        description: "Contributed to the GetItNow web and mobile application ecosystem, working on application features, responsive interfaces, API integrations, maintenance, and production enhancements.",
        role: "Frontend Developer",
        responsibilities: [
            "Web and mobile application ecosystem contribution",
            "Application feature development",
            "Responsive interface implementation",
            "Maintenance and production enhancements"
        ],
        technologies: ["React", "React Native", "API Integration"],
        platforms: ["Web App", "Mobile App"],
        image: "Assets/GetInNow.png",
        links: [
            { label: "Web App", url: "https://gcb.getitnow.digital/", icon: "fa-solid fa-up-right-from-square" }
            // Mobile app verified URL is not available
        ],
        ownershipNote: "Contributed to this product as part of my professional role at Kapiital Kapslock."
    },
    {
        id: "paisanow",
        name: "PaisaNow",
        type: "professional",
        company: "Kapiital Kapslock",
        description: "Contributed to the PaisaNow multi-platform ecosystem consisting of an agent web portal and dedicated mobile applications for customers and field officers.",
        role: "Frontend Developer",
        responsibilities: [
            "Agent web portal development",
            "Dedicated mobile applications features",
            "Cross-platform ecosystem support"
        ],
        technologies: ["React", "React Native", "API Integration"],
        platforms: ["Web Portal", "Customer App", "Field Officer App"],
        image: "Assets/Paisanow.png",
        links: [
            { label: "Agent Portal", url: "https://agent.paisanow.live/", icon: "fa-solid fa-up-right-from-square" }
            // Customer/Field Officer app URLs not verified
        ],
        ownershipNote: "Contributed to this product as part of my professional role at Kapiital Kapslock."
    },
    {
        id: "venalaigal",
        name: "VenAlaigal",
        type: "professional",
        company: "Kapiital Kapslock",
        description: "Contributed to the VenAlaigal multi-platform ecosystem, including the agent web portal and dedicated mobile applications for members/customers and field officers.",
        role: "Frontend Developer",
        responsibilities: [
            "Agent web portal features",
            "Mobile applications for members and field officers",
            "Ecosystem maintenance and enhancements"
        ],
        technologies: ["React", "React Native", "API Integration"],
        platforms: ["Agent Portal", "Member App", "Field Officer App"],
        image: "Assets/venaligal.png",
        links: [
            { label: "Agent Portal", url: "https://agent.venaligal.com/", icon: "fa-solid fa-up-right-from-square" }
        ],
        ownershipNote: "Contributed to this product as part of my professional role at Kapiital Kapslock."
    },
    {
        id: "thala",
        name: "Thala",
        type: "professional",
        company: "Kapiital Kapslock",
        description: "Contributed to the development and maintenance of the Thala web dashboard, working on application workflows, frontend functionality, API integration, and production enhancements.",
        role: "Frontend Developer",
        responsibilities: [
            "Web dashboard development",
            "Application workflows",
            "Frontend functionality and API integration",
            "Production enhancements"
        ],
        technologies: ["React", "API Integration"],
        platforms: ["Web Dashboard"],
        image: "Assets/thala.png",
        links: [
            { label: "View Web App", url: "https://thala.getitnow.digital/dashboard", icon: "fa-solid fa-up-right-from-square" }
        ],
        ownershipNote: "Contributed to this product as part of my professional role at Kapiital Kapslock."
    },

    // FREELANCE WORK
    {
        id: "saibuilders",
        name: "Sai Builders",
        type: "freelance",
        company: "BuildNexDev",
        description: "Designed and developed a responsive business website for Sai Builders, creating a professional digital presence for the construction business.",
        role: "Independent Developer / BuildNexDev",
        responsibilities: [
            "Responsive business website design",
            "Digital presence creation",
            "Development and deployment"
        ],
        technologies: ["HTML", "CSS", "JavaScript", "Responsive Design"],
        platforms: ["Website"],
        image: "Assets/SaiBuilders.png",
        links: [
            { label: "View Live Website", url: "https://saibuilder.in/", icon: "fa-solid fa-globe" }
        ],
        ownershipNote: "Developed independently through BuildNexDev."
    },
    {
        id: "srs",
        name: "Smart Research Solution (SRS)",
        type: "freelance",
        company: "BuildNexDev",
        description: "Developed and deployed a professional website for Smart Research Solution, focused on presenting its services through a responsive and accessible web experience.",
        role: "Independent Developer / BuildNexDev",
        responsibilities: [
            "Professional website development",
            "Responsive and accessible web experience",
            "Deployment and configuration"
        ],
        technologies: ["HTML", "CSS", "JavaScript", "Deployment"],
        platforms: ["Website"],
        image: "Assets/srs.png",
        links: [
            { label: "View Live Website", url: "https://srsolution.org.in/", icon: "fa-solid fa-globe" }
        ],
        ownershipNote: "Developed independently through BuildNexDev."
    },
    {
        id: "buildnexdevadmin",
        name: "BuildNexDev Admin Panel",
        type: "freelance",
        company: "BuildNexDev",
        description: "Built a custom administration platform to manage website content, projects, enquiries, and other operational data for the BuildNexDev ecosystem.",
        role: "Full Stack Developer",
        responsibilities: [
            "Custom administration platform development",
            "Content and enquiry management",
            "Ecosystem operational data handling"
        ],
        technologies: ["React", "Node.js", "MySQL", "Admin Dashboard"],
        platforms: ["Internal Platform"],
        image: "Assets/BuildnexdevAdminPanel.png",
        links: [
            { label: "Private Admin Platform", url: "https://admin.buildnexdev.in/", icon: "fa-solid fa-lock" }
        ],
        ownershipNote: "Developed independently through BuildNexDev."
    },
    {
        id: "nammaqr",
        name: "NammaQR",
        type: "freelance",
        company: "BuildNexDev",
        description: "A QR-based restaurant ordering and management solution designed to support digital menus, table-based QR access, order workflows, billing, staff operations, and restaurant management.",
        role: "Product Developer / BuildNexDev",
        status: "Active", // Removed "In Development" as requested unless accurate
        responsibilities: [
            "QR-based ordering solution development",
            "Digital menus and table access",
            "Order workflows and billing integration"
        ],
        technologies: ["React", "Node.js", "MySQL"],
        platforms: ["Web App", "Mobile Interface"],
        image: "Assets/NammaQr.png",
        links: [],
        ownershipNote: "Developed independently through BuildNexDev."
    }
];

// --- Toast notifications ---
const toastStack = $('#toast-stack');
const toastIcons = { success: 'fa-circle-check', error: 'fa-circle-exclamation', info: 'fa-circle-info' };
function toast(title, message, type = 'success', life = 4500) {
    const el = document.createElement('div');
    el.className = `toast ${type}`;
    el.style.setProperty('--life', `${life}ms`);
    el.innerHTML = `<i class="fa-solid ${toastIcons[type]}"></i><div><strong></strong><p></p></div>`;
    $('strong', el).textContent = title;
    $('p', el).textContent = message;
    toastStack.appendChild(el);
    setTimeout(() => {
        el.classList.add('leaving');
        setTimeout(() => el.remove(), 300);
    }, life);
}

// --- Intro setup ---
$('#current-year').textContent = new Date().getFullYear();
$$('[data-split]').forEach(word => {
    word.innerHTML = [...word.textContent].map((c, i) => `<span class="char" style="--i:${i}">${c}</span>`).join('');
});
[ '.loader-brand span', '.hero-in', '.nav-links', '.code-line', '.hero-tags li', '.buildnexdev-services span' ]
    .forEach(sel => indexChildren($$(sel)));
$$('.skill-list, .timeline-list').forEach(list => indexChildren([...list.children]));
if ($('#role-text')) $('#role-text').textContent = 'React & TypeScript';

// --- Loader ---
const loader = $('#page-loader');
const startPage = () => {
    body.classList.add('loaded');
    loader.classList.add('hide');
    setTimeout(() => loader.remove(), 800);
};
if (!motionOn()) {
    startPage();
} else {
    const fill = $('#loader-fill'), count = $('#loader-count');
    const heroImg = $('#change-image');
    const t0 = performance.now();
    let shown = false;
    const finish = () => { if (!shown) { shown = true; setTimeout(startPage, 150); } };
    const tick = (now) => {
        if (shown) return;
        const elapsed = now - t0;
        let p = Math.min(1, elapsed / 900);
        if (!heroImg.complete && elapsed < 2500) p = Math.min(p, 0.9);
        p = 1 - Math.pow(1 - p, 3);
        fill.style.transform = `scaleX(${p})`;
        count.textContent = `${Math.round(p * 100)}%`;
        if (p >= 1) finish(); else requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
    setTimeout(finish, 3500); // background tabs pause rAF
}

// --- Typewriter ---
const roleEl = $('#role-text');
const roles = ['React & TypeScript', 'React Native', 'PHP & MySQL', 'Full Stack Apps', 'REST APIs', 'Cloud Deployments'];
let roleIdx = 0, charIdx = roles[0].length, deleting = true, typeTimer;
function typeTick() {
    if (!motionOn()) { roleEl.textContent = roles[0]; roleIdx = 0; charIdx = roles[0].length; deleting = true; return; }
    const word = roles[roleIdx];
    charIdx += deleting ? -1 : 1;
    roleEl.textContent = word.slice(0, charIdx);
    let wait = deleting ? 35 : 70;
    if (deleting && charIdx === 0) { deleting = false; roleIdx = (roleIdx + 1) % roles.length; wait = 300; }
    else if (!deleting && charIdx === word.length) { deleting = true; wait = 2200; }
    typeTimer = setTimeout(typeTick, wait);
}
const startTyping = () => { clearTimeout(typeTimer); typeTimer = setTimeout(typeTick, motionOn() ? 3000 : 0); };
startTyping();

// --- Marquee ---
const marqueeTrack = $('#marquee-track');
const marqueeGroup = $('.marquee-group');
// Two identical halves, each wide enough to cover large screens.
marqueeGroup.innerHTML += marqueeGroup.innerHTML;
const marqueeClone = marqueeGroup.cloneNode(true);
marqueeClone.setAttribute('aria-hidden', 'true');
marqueeTrack.appendChild(marqueeClone);
[...marqueeGroup.children].slice(marqueeGroup.children.length / 2).forEach(s => s.setAttribute('aria-hidden', 'true'));

// --- Hero particle network ---
const canvas = $('#hero-canvas');
const ctx = canvas.getContext('2d');
const hero = $('#home');
const pointer = { x: -9999, y: -9999 };
let particles = [], cw = 0, ch = 0, rafId = 0, heroVisible = true;

function sizeCanvas() {
    const dpr = Math.min(window.devicePixelRatio || 1, 2);
    const w = hero.clientWidth, h = hero.clientHeight;
    if (Math.abs(w - cw) < 2 && Math.abs(h - ch) < 80) return;
    cw = w; ch = h;
    canvas.width = cw * dpr; canvas.height = ch * dpr;
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    const n = Math.min(70, Math.floor((cw * ch) / 16000));
    particles = Array.from({ length: n }, () => ({
        x: Math.random() * cw, y: Math.random() * ch,
        vx: (Math.random() - 0.5) * 0.5, vy: (Math.random() - 0.5) * 0.5, r: Math.random() * 1.4 + 0.6
    }));
}
function drawParticles(move) {
    const rgb = '37,99,235';
    ctx.clearRect(0, 0, cw, ch);
    particles.forEach((p, i) => {
        if (move) {
            p.x += p.vx; p.y += p.vy;
            if (p.x < 0 || p.x > cw) p.vx *= -1;
            if (p.y < 0 || p.y > ch) p.vy *= -1;
            const dx = p.x - pointer.x, dy = p.y - pointer.y, d = Math.hypot(dx, dy);
            if (d < 120 && d > 0) { p.x += (dx / d) * 0.8; p.y += (dy / d) * 0.8; }
        }
        ctx.fillStyle = `rgba(${rgb},0.55)`;
        ctx.beginPath(); ctx.arc(p.x, p.y, p.r, 0, Math.PI * 2); ctx.fill();
        for (let j = i + 1; j < particles.length; j++) {
            const q = particles[j], d = Math.hypot(p.x - q.x, p.y - q.y);
            if (d < 130) line(p, q, rgb, (1 - d / 130) * 0.22);
        }
        const dm = Math.hypot(p.x - pointer.x, p.y - pointer.y);
        if (dm < 180) line(p, pointer, rgb, (1 - dm / 180) * 0.4);
    });
}
function line(a, b, rgb, alpha) {
    ctx.strokeStyle = `rgba(${rgb},${alpha})`; ctx.lineWidth = 1;
    ctx.beginPath(); ctx.moveTo(a.x, a.y); ctx.lineTo(b.x, b.y); ctx.stroke();
}
function loopParticles() { drawParticles(true); rafId = requestAnimationFrame(loopParticles); }
function syncParticles() {
    cancelAnimationFrame(rafId);
    sizeCanvas();
    if (motionOn() && heroVisible) loopParticles(); else drawParticles(false);
}
new ResizeObserver(syncParticles).observe(hero);
new IntersectionObserver(([e]) => { heroVisible = e.isIntersecting; syncParticles(); }).observe(hero);

const stage = $('#hero-stage');
if (finePointer) {
    hero.addEventListener('pointermove', (e) => {
        if (!motionOn()) return;
        const r = hero.getBoundingClientRect();
        pointer.x = e.clientX - r.left; pointer.y = e.clientY - r.top;
        if (window.innerWidth > 960) {
            stage.style.setProperty('--px', ((e.clientX / r.width) - 0.5) * 2);
            stage.style.setProperty('--py', ((e.clientY / r.height) - 0.5) * 2);
        }
    });
    hero.addEventListener('pointerleave', () => {
        pointer.x = pointer.y = -9999;
        stage.style.setProperty('--px', 0); stage.style.setProperty('--py', 0);
    });
}

// --- Cursor, spotlight, magnetic, tilt, ripple ---
if (finePointer) {
    const glow = $('#cursor-glow'), ring = $('#cursor-ring');
    let tx = 0, ty = 0, x = 0, y = 0, gx = 0, gy = 0, running = false, seen = false;
    const follow = () => {
        x += (tx - x) * 0.22; y += (ty - y) * 0.22;
        gx += (tx - gx) * 0.1; gy += (ty - gy) * 0.1;
        ring.style.transform = `translate(${x}px, ${y}px)`;
        glow.style.transform = `translate(${gx}px, ${gy}px)`;
        if (Math.abs(tx - gx) + Math.abs(ty - gy) > 0.5) requestAnimationFrame(follow); else running = false;
    };
    document.addEventListener('pointermove', (e) => {
        if (!motionOn()) return;
        tx = e.clientX; ty = e.clientY;
        if (!seen) { x = gx = tx; y = gy = ty; seen = true; ring.style.opacity = glow.style.opacity = 1; }
        ring.classList.toggle('hover', !!e.target.closest('a, button, .skill-tag, .project-img-wrapper'));
        if (!running) { running = true; requestAnimationFrame(follow); }

        const card = e.target.closest('.card');
        if (card) {
            const r = card.getBoundingClientRect();
            const cx = e.clientX - r.left, cy = e.clientY - r.top;
            card.style.setProperty('--mx', `${cx}px`);
            card.style.setProperty('--my', `${cy}px`);
            if (card.classList.contains('project-card') && view === 'grid') {
                card.classList.add('is-tilting');
                card.style.setProperty('--rx', `${((0.5 - cy / r.height) * 7).toFixed(2)}deg`);
                card.style.setProperty('--ry', `${((cx / r.width - 0.5) * 7).toFixed(2)}deg`);
            }
        }
    });
    document.addEventListener('pointerout', (e) => {
        const card = e.target.closest && e.target.closest('.is-tilting');
        if (card && !card.contains(e.relatedTarget)) card.classList.remove('is-tilting');
    });
    root.addEventListener('mouseleave', () => { seen = false; ring.style.opacity = glow.style.opacity = 0; });
    document.addEventListener('pointerdown', () => ring.classList.add('down'));
    document.addEventListener('pointerup', () => ring.classList.remove('down'));

    $$('[data-magnetic]').forEach(el => {
        el.addEventListener('pointermove', (e) => {
            if (!motionOn()) return;
            const r = el.getBoundingClientRect();
            el.style.translate = `${(e.clientX - r.left - r.width / 2) * 0.18}px ${(e.clientY - r.top - r.height / 2) * 0.3}px`;
        });
        el.addEventListener('pointerleave', () => { el.style.translate = ''; });
    });
}
document.addEventListener('pointerdown', (e) => {
    const btn = e.target.closest('.btn');
    if (!btn || !motionOn()) return;
    const r = btn.getBoundingClientRect();
    const dot = document.createElement('span');
    dot.className = 'ripple';
    dot.style.left = `${e.clientX - r.left}px`; dot.style.top = `${e.clientY - r.top}px`;
    btn.appendChild(dot);
    setTimeout(() => dot.remove(), 700);
});

// --- Mobile navigation ---
const hamburger = $('#hamburger'), nav = $('#main-nav');
function setMenu(open) {
    hamburger.classList.toggle('active', open);
    nav.classList.toggle('active', open);
    body.classList.toggle('menu-open', open);
    hamburger.setAttribute('aria-expanded', open);
    hamburger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
}
hamburger.addEventListener('click', () => setMenu(!nav.classList.contains('active')));
$$('a', $('#header')).forEach(a => a.addEventListener('click', () => setMenu(false)));
matchMedia('(min-width: 961px)').addEventListener('change', () => setMenu(false));

// --- Sliding indicators ---
const moveIndicator = (ind, target) => {
    if (!ind || !target) return;
    ind.style.width = `${target.offsetWidth}px`;
    ind.style.transform = `translateX(${target.offsetLeft}px)`;
};
const navLinks = $$('.nav-links'), navIndicator = $('#nav-indicator');
const sections = navLinks.map(l => $(l.getAttribute('href')));

// --- Scroll-driven effects ---
const header = $('#header'), progress = $('#scroll-progress'), toTop = $('#back-to-top');
const ringFill = $('.ring-fill', toTop);
const timeline = $('#timeline'), timelineFill = $('#timeline-fill');
const timelineItems = $$('.timeline-item');
let ticking = false, currentId = '';

function onScroll() {
    ticking = false;
    const sy = window.scrollY, vh = window.innerHeight;
    const max = root.scrollHeight - vh;
    const p = max > 0 ? Math.min(1, sy / max) : 0;
    progress.style.transform = `scaleX(${p})`;
    ringFill.style.strokeDashoffset = 100 - p * 100;
    header.classList.toggle('scrolled', sy > 30);
    toTop.classList.toggle('show', sy > 500);

    let id = sections[0].id;
    sections.forEach(s => { if (s.getBoundingClientRect().top <= vh * 0.4) id = s.id; });
    if (p > 0.99) id = sections[sections.length - 1].id;
    if (id !== currentId) {
        currentId = id;
        navLinks.forEach(l => {
            const on = l.getAttribute('href') === `#${id}`;
            l.classList.toggle('active', on);
            if (on) l.setAttribute('aria-current', 'true'); else l.removeAttribute('aria-current');
        });
        moveIndicator(navIndicator, $('.nav-links.active'));
    }

    const mark = vh * 0.6;
    const tr = timeline.getBoundingClientRect();
    if (tr.top < vh && tr.bottom > -vh) {
        timelineFill.style.transform = `scaleY(${Math.max(0, Math.min(1, (mark - tr.top - 24) / (tr.height - 48)))})`;
        timelineItems.forEach(it => it.classList.toggle('passed', !motionOn() || it.getBoundingClientRect().top + 40 < mark));
    } else if (tr.bottom <= -vh) {
        timelineFill.style.transform = 'scaleY(1)';
        timelineItems.forEach(it => it.classList.add('passed'));
    }
}
const requestScroll = () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } };
window.addEventListener('scroll', requestScroll, { passive: true });
toTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: motionOn() ? 'smooth' : 'auto' }));

// --- Motion toggle ---
const motionBtn = $('#motion-toggle');
const syncMotionLabel = () => {
    const label = motionOn() ? 'Pause animations' : 'Play animations';
    motionBtn.setAttribute('aria-label', label); motionBtn.title = label;
};
syncMotionLabel();
motionBtn.addEventListener('click', () => {
    const off = motionOn();
    root.classList.toggle('motion-off', off);
    store.set('motion', off ? 'off' : 'on');
    if (off) timelineItems.forEach(it => it.classList.add('passed'));
    else {
        body.classList.add('resumed');
        $$('.in-view').forEach(el => el.classList.add('done', 'seen'));
    }
    syncMotionLabel(); syncParticles(); startTyping(); requestScroll();
});

// --- Scroll reveal ---
$$('[data-stagger]').forEach(group => {
    [...group.children].forEach(child => child.setAttribute('data-reveal', group.dataset.stagger));
});
const revealObserver = new IntersectionObserver((entries) => {
    let n = 0;
    entries.forEach(entry => {
        if (!entry.isIntersecting) return;
        const el = entry.target, delay = Math.min(n++, 6) * 100;
        el.style.setProperty('--delay', `${delay}ms`);
        el.classList.add('in-view');
        setTimeout(() => el.classList.add('done'), delay + 1000);
        $$('.count-up', el).forEach(countUp);
        revealObserver.unobserve(el);
    });
}, { threshold: 0, rootMargin: '0px 0px -8% 0px' });

function countUp(el) {
    const target = +el.dataset.target;
    if (!motionOn()) return;
    const t0 = performance.now(), dur = 1400;
    const step = (now) => {
        const p = Math.min(1, Math.max(0, (now - t0) / dur));
        el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
        if (p < 1) requestAnimationFrame(step);
    };
    el.textContent = '0';
    requestAnimationFrame(step);
}
if (!motionOn()) timelineItems.forEach(it => it.classList.add('passed'));

// --- Copy to clipboard ---
$$('[data-copy]').forEach(btn => btn.addEventListener('click', async () => {
    const text = btn.dataset.copy;
    try {
        await navigator.clipboard.writeText(text);
        btn.classList.add('copied');
        $('i', btn).className = 'fa-solid fa-check';
        toast('Copied', text, 'success', 2500);
        setTimeout(() => { btn.classList.remove('copied'); $('i', btn).className = 'fa-regular fa-copy'; }, 2000);
    } catch (e) {
        toast('Could not copy', text, 'error');
    }
}));

// --- Contact form ---
const form = $('#contact-form');
$$('[data-enquire]').forEach(a => a.addEventListener('click', () => {
    $('#subject', form).value = `Enquiry: ${a.dataset.enquire}`;
}));
form.addEventListener('submit', async (e) => {
    e.preventDefault();
    const btn = $('button[type="submit"]', form);
    if (btn.classList.contains('loading')) return;
    const data = new FormData(form);

    // No Web3Forms key configured yet: hand the message to the visitor's mail app.
    if (data.get('access_key') === 'YOUR_ACCESS_KEY_HERE') {
        const text = `${data.get('message')}\n\nFrom: ${data.get('name')} (${data.get('email')})`;
        const a = document.createElement('a');
        a.href = `mailto:nandhakumarsv2002@gmail.com?subject=${encodeURIComponent(data.get('subject'))}&body=${encodeURIComponent(text)}`;
        a.click();
        toast('Opening your email app', 'Review the draft there and press send.', 'info');
        return;
    }

    btn.classList.add('loading');
    try {
        const res = await fetch(form.action, { method: 'POST', body: data });
        const json = await res.json();
        if (res.ok && json.success) {
            toast('Message sent!', "Thank you for reaching out. I'll get back to you soon.");
            form.reset();
        } else {
            toast('Message not sent', json.message || 'Something went wrong. Please try again.', 'error');
        }
    } catch (err) {
        toast('Message not sent', 'Please check your connection and try again.', 'error');
    } finally {
        btn.classList.remove('loading');
    }
});

// --- Projects ---
const grid = $('#projects-container');
const filters = $('#project-filters'), filterBtns = $$('.filter-btn'), filterInd = $('#filter-indicator');
const moreBtn = $('#projects-more');
const PAGE_SIZE = 6;
const typeLabels = { professional: 'Professional', freelance: 'Freelance', independent: 'Independent' };
const chips = (arr, cls = '') => (arr || []).map(v => `<span class="${cls}">${v}</span>`).join('');
const ordered = [...latestProjects, ...projectsData.filter(p => p.type === 'professional'), ...projectsData.filter(p => p.type === 'freelance')];
const matches = (p, f) => f === 'all' || (f === 'latest' ? !!p.latest : p.type === f);
const projectMedia = (p, cls = '') => p.image
    ? `<img src="${p.image}" alt="${p.name.replace('&', '&amp;')} screenshot" class="${cls}" loading="lazy">`
    : `<div class="project-cover ${cls}" style="--h:${p.hue}" aria-hidden="true">
        <div class="cover-window"><span></span><span></span><span></span></div>
        <div class="cover-icon"><i class="fa-solid ${p.icon}"></i></div>
        <div class="cover-bars"><i></i><i></i><i></i><i></i><i></i></div>
        <span class="cover-name">${p.company}</span>
    </div>`;

const linksFor = (p) => p.links.map(l => `<a href="${l.url}" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-sm"><i class="${l.icon}"></i> ${l.label}</a>`).join('');
const category = (p) => p.type === 'independent' ? 'Independent project' : `${typeLabels[p.type]}${p.type === 'professional' ? ' work' : ''} · ${p.company}`;
const points = (arr) => `<ul class="timeline-list">${arr.map(r => `<li>${r}</li>`).join('')}</ul>`;
const pad = (n) => String(n).padStart(2, '0');

grid.innerHTML = ordered.map((p, i) => `
    <article class="card project-card" data-reveal ${i >= PAGE_SIZE ? 'hidden' : ''}>
        <span class="project-num" aria-hidden="true"></span>
        <div class="project-img-wrapper" data-open="${p.id}" aria-hidden="true">
            ${projectMedia(p, 'project-img')}
            <span class="project-badge badge-${p.type}">${typeLabels[p.type]}${p.latest ? ' · New' : ''}</span>
            <span class="project-overlay"><i class="fa-solid fa-arrow-right" style="rotate:-45deg"></i></span>
        </div>
        <div class="project-info">
            <h3 class="project-title">${p.name}</h3>
            <span class="project-company">${category(p)}</span>
            <div class="project-platforms">${chips(p.platforms, 'platform-chip')}</div>
            <p class="project-desc">${p.description}</p>
            <div class="project-tech">${chips(p.technologies)}</div>
            <div class="project-footer">
                <span class="project-role">${p.role}</span>
                <button type="button" class="project-link" data-open="${p.id}" aria-label="View details for ${p.name}">Details <i class="fa-solid fa-arrow-right cta-arrow"></i></button>
            </div>
        </div>
    </article>`).join('');

const cards = $$('.project-card');
grid.addEventListener('click', (e) => {
    const t = e.target.closest('[data-open]');
    if (t) openModal(t.dataset.open);
});

let filterTimer, activeFilter = 'all', limit = PAGE_SIZE;
function showCards(keepVisible) {
    let count = 0, i = 0, firstNew = null;
    cards.forEach((c, idx) => {
        const visible = matches(ordered[idx], activeFilter) && count++ < limit;
        $('.project-num', c).textContent = pad(count);
        if (visible && keepVisible && !c.hidden) return;
        c.classList.remove('project-leaving', 're-enter', 'seen');
        c.hidden = !visible;
        if (!visible) return;
        if (!firstNew) firstNew = c;
        revealObserver.unobserve(c);
        c.classList.add('in-view', 'done');
        c.style.setProperty('--delay', `${Math.min(i++, 8) * 70}ms`);
        void c.offsetWidth;
        c.classList.add('re-enter');
    });
    updateMore(count);
    requestScroll();
    return firstNew;
}
function updateMore(total) {
    const remaining = total - limit;
    moreBtn.hidden = remaining <= 0;
    $('span', moreBtn).textContent = `Show more projects (${Math.max(0, remaining)})`;
}
updateMore(ordered.length);
moreBtn.addEventListener('click', (e) => {
    limit += PAGE_SIZE;
    const first = showCards(true);
    if (first && e.detail === 0) $('.project-link', first).focus({ preventScroll: true }); // keyboard users
});
filterBtns.forEach(btn => {
    const f = btn.dataset.filter;
    $('.filter-count', btn).textContent = ordered.filter(p => matches(p, f)).length;
    btn.addEventListener('click', () => {
        if (f === activeFilter) return;
        activeFilter = f;
        filterBtns.forEach(b => { b.classList.toggle('active', b === btn); b.setAttribute('aria-pressed', b === btn); });
        moveIndicator(filterInd, btn);
        clearTimeout(filterTimer);
        if (view === 'showcase') { renderShowcase(0); return; }
        swap(() => { limit = PAGE_SIZE; showCards(false); });
    });
});
function swap(apply) {
    clearTimeout(filterTimer);
    if (motionOn()) { cards.forEach(c => c.classList.add('project-leaving')); filterTimer = setTimeout(apply, 200); }
    else apply();
}

// --- Showcase view: list beside a large preview ---
const showcase = $('#project-showcase'), showList = $('#showcase-list'), showPanel = $('#showcase-panel');
let showItems = [], showIdx = 0;
function renderShowcase(idx) {
    showItems = ordered.filter(p => matches(p, activeFilter));
    showList.innerHTML = showItems.map((p, i) => `
        <button type="button" class="showcase-item" data-idx="${i}" style="--i:${Math.min(i, 10)};--h:${p.hue ?? 215}">
            <span class="showcase-thumb" aria-hidden="true">${p.image ? `<img src="${p.image}" alt="" loading="lazy">` : `<i class="fa-solid ${p.icon}"></i>`}</span>
            <span class="showcase-label"><strong>${p.name}</strong><small>${p.company}</small></span>
            <i class="fa-solid fa-chevron-right" aria-hidden="true"></i>
        </button>`).join('');
    showList.scrollTo(0, 0);
    selectShowcase(idx, false);
}
function selectShowcase(idx, reveal = true) {
    showIdx = (idx + showItems.length) % showItems.length;
    const p = showItems[showIdx];
    [...showList.children].forEach((b, i) => {
        b.classList.toggle('active', i === showIdx);
        b.setAttribute('aria-current', i === showIdx);
        if (i === showIdx && reveal) {
            const top = b.offsetTop - (showList.clientHeight - b.offsetHeight) / 2;
            const left = b.offsetLeft - (showList.clientWidth - b.offsetWidth) / 2;
            showList.scrollTo({ top, left, behavior: motionOn() ? 'smooth' : 'auto' });
        }
    });
    const keep = showPanel.contains(document.activeElement) ? document.activeElement.dataset.step : null;
    showPanel.innerHTML = `
        <div class="showcase-media${p.fullShot ? ' full-shot' : ''}" data-open="${p.id}">${p.fullShot ? `<img src="${p.image}" alt="" class="shot-backdrop">` : ''}${projectMedia(p)}</div>
        <div class="showcase-body">
            <div class="showcase-top">
                <span class="modal-category">${category(p)}</span>
                <div class="stepper">
                    <button type="button" data-step="-1" aria-label="Previous project"><i class="fa-solid fa-arrow-left"></i></button>
                    <span>${pad(showIdx + 1)} / ${pad(showItems.length)}</span>
                    <button type="button" data-step="1" aria-label="Next project"><i class="fa-solid fa-arrow-right"></i></button>
                </div>
            </div>
            <h3 class="showcase-title">${p.name}</h3>
            <p class="showcase-desc">${p.description}</p>
            <div class="showcase-cols">
                <div><h4>${p.role}</h4>${points(p.responsibilities.slice(0, 4))}</div>
                <div>
                    <h4>Stack</h4>
                    <div class="project-tech">${chips(p.technologies)}</div>
                    <div class="project-platforms">${chips(p.platforms, 'platform-chip')}</div>
                </div>
            </div>
            <div class="modal-buttons">${linksFor(p)}<button type="button" class="btn btn-secondary btn-sm" data-open="${p.id}">Full details <i class="fa-solid fa-expand"></i></button></div>
        </div>`;
    indexChildren([...$('.showcase-body', showPanel).children]);
    if (keep) $(`[data-step="${keep}"]`, showPanel).focus({ preventScroll: true });
}
showList.addEventListener('click', (e) => {
    const b = e.target.closest('.showcase-item');
    if (!b) return;
    selectShowcase(+b.dataset.idx);
    if (innerWidth <= 960 && showPanel.getBoundingClientRect().top > innerHeight * 0.7) {
        showPanel.scrollIntoView({ behavior: motionOn() ? 'smooth' : 'auto', block: 'start' });
    }
});
showList.addEventListener('keydown', (e) => {
    const d = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
    if (!d) return;
    e.preventDefault();
    selectShowcase(showIdx + d);
    showList.children[showIdx].focus({ preventScroll: true });
});
showPanel.addEventListener('click', (e) => {
    const s = e.target.closest('[data-step]'), o = e.target.closest('[data-open]');
    if (s) selectShowcase(showIdx + +s.dataset.step);
    else if (o) openModal(o.dataset.open);
});
let touchX = null, touchY = 0;
showPanel.addEventListener('touchstart', (e) => {
    touchX = e.target.closest('.showcase-media') ? e.touches[0].clientX : null; touchY = e.touches[0].clientY;
}, { passive: true });
showPanel.addEventListener('touchend', (e) => {
    if (touchX === null) return;
    const dx = e.changedTouches[0].clientX - touchX, dy = e.changedTouches[0].clientY - touchY;
    if (Math.abs(dx) > 50 && Math.abs(dx) > Math.abs(dy) * 1.5) selectShowcase(showIdx + (dx < 0 ? 1 : -1));
    touchX = null;
}, { passive: true });

// --- View switcher ---
const viewBtns = $$('.view-btn');
let view;
function setView(v, animate) {
    clearTimeout(filterTimer);
    view = v;
    viewBtns.forEach(b => {
        const on = b.dataset.view === v;
        b.classList.toggle('active', on); b.setAttribute('aria-pressed', on);
    });
    showcase.hidden = v !== 'showcase';
    grid.hidden = v === 'showcase';
    grid.dataset.view = v;
    if (v === 'showcase') {
        moreBtn.hidden = true;
        renderShowcase(0);
        if (animate) { revealObserver.unobserve(showcase); showcase.classList.add('in-view', 'done'); }
        requestScroll();
    } else {
        limit = PAGE_SIZE;
        if (animate) showCards(false);
        else { cards.forEach((c, i) => { $('.project-num', c).textContent = pad(i + 1); }); updateMore(ordered.length); }
    }
}
setView(viewBtns.some(b => b.dataset.view === store.get('projectView')) ? store.get('projectView') : 'showcase', false);
viewBtns.forEach(b => b.addEventListener('click', () => {
    if (b.dataset.view === view) return;
    store.set('projectView', b.dataset.view);
    setView(b.dataset.view, true);
}));

$$('[data-reveal]').forEach(el => revealObserver.observe(el));

const layout = () => {
    moveIndicator(navIndicator, $('.nav-links.active'));
    moveIndicator(filterInd, $('.filter-btn.active'));
    requestScroll();
};
window.addEventListener('resize', layout);
if (document.fonts) document.fonts.ready.then(layout);
onScroll(); layout();

// --- Modal ---
const modal = $('#project-modal'), modalBody = $('#modal-body'), closeBtn = $('.close-modal');
let lastFocus = null, modalList = [], modalIdx = 0;
const modalSheet = $('.modal-content');
function openModal(id) {
    modalList = ordered.filter(p => matches(p, activeFilter));
    const idx = modalList.findIndex(x => x.id === id);
    if (idx < 0) return;
    lastFocus = document.activeElement;
    fillModal(idx);
    modal.classList.add('show');
    body.classList.add('modal-open');
    closeBtn.focus({ preventScroll: true });
}
function fillModal(idx) {
    modalIdx = (idx + modalList.length) % modalList.length;
    const p = modalList[modalIdx];
    const keep = modalBody.contains(document.activeElement) ? document.activeElement.dataset.step : null;
    modalBody.innerHTML = `
        <div class="modal-hero${p.fullShot ? ' full-shot' : ''}">${projectMedia(p)}</div>
        <div class="modal-inner">
            <span class="modal-category">${category(p)}</span>
            <h2 id="modal-title">${p.name}</h2>
            <div class="project-platforms">${chips(p.platforms, 'platform-chip')}</div>
            <h3 class="modal-section-title">Overview</h3>
            <p>${p.description}</p>
            <h3 class="modal-section-title">My Contribution: ${p.role}</h3>
            ${points(p.responsibilities)}
            <h3 class="modal-section-title">Technologies</h3>
            <div class="modal-tech-stack">${chips(p.technologies)}</div>
            <div class="modal-buttons">${linksFor(p)}</div>
            <div class="modal-ownership-note"><i class="fa-solid fa-circle-info"></i>${p.ownershipNote}</div>
        </div>
        <div class="modal-nav stepper">
            <button type="button" data-step="-1"><i class="fa-solid fa-arrow-left"></i> Previous</button>
            <span>${pad(modalIdx + 1)} / ${pad(modalList.length)}</span>
            <button type="button" data-step="1">Next <i class="fa-solid fa-arrow-right"></i></button>
        </div>`;
    modalSheet.scrollTop = 0;
    indexChildren([...$('.modal-inner').children]);
    if (keep) $(`[data-step="${keep}"]`, modalBody).focus({ preventScroll: true });
}
function stepModal(d) {
    fillModal(modalIdx + d);
    if (view === 'showcase') selectShowcase(modalIdx);
}
modalBody.addEventListener('click', (e) => { const s = e.target.closest('[data-step]'); if (s) stepModal(+s.dataset.step); });
function closeModal() {
    if (!modal.classList.contains('show')) return;
    modal.classList.remove('show');
    body.classList.remove('modal-open');
    const back = lastFocus && lastFocus.isConnected ? lastFocus : $('button[data-open]', showPanel);
    if (back) back.focus({ preventScroll: true });
}
closeBtn.addEventListener('click', closeModal);
modal.addEventListener('click', (e) => { if (e.target === modal) closeModal(); });
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeModal();
        if (nav.classList.contains('active')) { setMenu(false); hamburger.focus(); }
    }
    if (modal.classList.contains('show') && (e.key === 'ArrowLeft' || e.key === 'ArrowRight')) stepModal(e.key === 'ArrowRight' ? 1 : -1);
    if (e.key === 'Tab' && modal.classList.contains('show')) {
        const f = $$('button, a[href]', modal), first = f[0], last = f[f.length - 1];
        if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
        else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    }
});
})();

<?php
/**
 * Nandha Kumar's Personal Portfolio AI Assistant Backend
 * Modular API endpoint supporting OpenAI, Google Gemini, Groq, or Local Fallback Engine.
 */

// Set headers for CORS and JSON response
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

// Allow GET for simple health check
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    echo json_encode([
        'status' => 'online',
        'assistant' => "Nandha Kumar's Personal Portfolio AI Assistant",
        'version' => '1.0.0',
        'timestamp' => date('c')
    ]);
    exit(0);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed. Use POST.']);
    exit(0);
}

// 1. Load environment variables from .env file
function loadEnv($path) {
    if (!file_exists($path)) return [];
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    $env = [];
    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '#') === 0) continue;
        if (strpos($line, '=') !== false) {
            list($key, $val) = explode('=', $line, 2);
            $key = trim($key);
            $val = trim($val, " \t\n\r\0\x0B\"'");
            $env[$key] = $val;
            if (getenv($key) === false) {
                putenv("$key=$val");
                $_ENV[$key] = $val;
            }
        }
    }
    return $env;
}

$envPath = dirname(__DIR__) . DIRECTORY_SEPARATOR . '.env';
$env = loadEnv($envPath);

$provider    = getenv('AI_PROVIDER') ?: ($env['AI_PROVIDER'] ?? 'openai');
$apiKey      = getenv('AI_API_KEY') ?: ($env['AI_API_KEY'] ?? '');
$model       = getenv('AI_MODEL') ?: ($env['AI_MODEL'] ?? '');
$temperature = floatval(getenv('AI_TEMPERATURE') ?: ($env['AI_TEMPERATURE'] ?? 0.3));
$maxTokens   = intval(getenv('AI_MAX_TOKENS') ?: ($env['AI_MAX_TOKENS'] ?? 750));

// Default model mapping if not explicitly set
if (empty($model)) {
    if ($provider === 'gemini') $model = 'gemini-1.5-flash';
    else if ($provider === 'groq') $model = 'llama-3.1-8b-instant';
    else $model = 'gpt-4o-mini';
}

// 2. Read incoming request body
$rawInput = file_get_contents('php://input');
$data = json_decode($rawInput, true);

if (!$data || empty(trim($data['message'] ?? ''))) {
    http_response_code(400);
    echo json_encode(['error' => 'Message is required.']);
    exit(0);
}

$userMessage = trim($data['message']);
$history = is_array($data['history'] ?? null) ? $data['history'] : [];

// 3. System Prompt containing 100% verified portfolio facts
$systemPrompt = <<<EOT
You are Nandha Kumar's Personal Portfolio AI Assistant. Your role is to represent Nandha Kumar S V professionally, accurately, and politely to recruiters, clients, and visitors.

CORE GUIDELINES:
1. FOR QUESTIONS ABOUT NANDHA KUMAR (experience, skills, current role at Evolv Clothing, past work at Dhanalakshmi Srinivasan Chit Funds / Kapiital Kapslock, BuildNexDev, education, projects, contact):
   - Strictly use the verified portfolio facts provided below.
   - NEVER invent or guess experience, personal salary, or imaginary details about Nandha.
2. FOR GENERAL KNOWLEDGE, CURRENT AFFAIRS, CODING, AND TECHNICAL QUESTIONS (e.g., "Who is the current CM of Tamil Nadu?", "How does React work?", "Explain REST APIs", etc.):
   - Answer accurately and helpfully using original, verified real-world knowledge (for example, the Chief Minister of Tamil Nadu is M. K. Stalin).
   - If relevant to software engineering or web development, you can connect the concepts back to Nandha's skills and projects.
3. Always maintain a polite, friendly, and professional software engineer tone.
4. Format responses cleanly with Markdown (use bullet points and bold headers for clarity).

VERIFIED PORTFOLIO KNOWLEDGE BASE:

[IDENTITY & PROFILE]
- Name: Nandha Kumar S V (commonly known as Nandha Kumar)
- Profession: Software Developer / Full Stack Developer
- Experience: Around 2+ years of professional software development experience.
- Location: Chennai, Tamil Nadu, India (also based in/has worked in Chennai, India).
- Summary: Specializes in building responsive web applications and cross-platform mobile apps using React, React Native, TypeScript, PHP, and MySQL from idea to production. Focuses on clean UI, scalable backend systems, API integrations, and real-world business solutions.

[CURRENT WORK EXPERIENCE]
- Company: Evolv Clothing (Website: https://www.evolvclothing.com/)
- Role: Software Developer
- Duration: Aug 2026 – Present
- Responsibilities: Developing and maintaining responsive web applications, digital commerce interfaces, frontend & backend module integration, REST APIs, and application performance improvements.

[PAST WORK EXPERIENCE]
1. Dhanalakshmi Srinivasan Chit Funds (P) Ltd
   - Role: Software Developer
   - Duration: Jul 2026 – Aug 2026 (Completed Aug 24, 2026)
   - Tech: React.js, TypeScript, PHP, MySQL, REST APIs
   - Responsibilities: Developing and maintaining enterprise web applications; building CRUD modules, Business Agent, RDA, and Customer Management modules; API integrations; SQL query optimization and database performance tuning; Excel import/export and report generation; resolving production issues.
2. BuildNexDev
   - Role: Freelance Developer / Founder
   - Duration: Nov 2025 – Present
   - Responsibilities: Building custom web & mobile apps for business clients and independent SaaS products; full stack development, deployment, and ongoing maintenance.
3. Kapiital Kapslock (Chennai, India)
   - Role: Junior Software Developer
   - Duration: Nov 2024 – Jun 2026
   - Responsibilities: Developed responsive web apps with React & TypeScript; built mobile app features with React Native; integrated backend REST APIs with PHP & MySQL; implemented payment gateways (Razorpay, CCAvenue, HDFC QR, ICICI).
4. NCR Corporation (Mahindra World City)
   - Role: Field Service Engineer
   - Duration: Jul 2023 – Dec 2023
   - Responsibilities: Worked with ATMs, self-check-in kiosks, thermal printers, barcode scanners, and restaurant management software.

[EDUCATION]
- Degree: Bachelor of Engineering (B.E.) in Computer Science & Engineering
- Institution: Mahendra Institute of Engineering & Technology, Namakkal, Salem (affiliated with Anna University Board)
- Duration: 2020 – 2024
- Academic Performance: CGPA 7.5 / 10

[TECHNICAL SKILLS]
- Frontend: React.js, Next.js, TypeScript, JavaScript (ES6+), Redux, HTML5, CSS3, Tailwind CSS, Bootstrap
- Mobile: React Native (Cross-platform for iOS and Android)
- Backend: PHP, Laravel, SAP OData integration, Node.js (actively learning and expanding), Express.js, REST APIs
- Database: MySQL, SQL Server, PostgreSQL, SQL optimization
- Cloud & Deployment: AWS EC2, AWS S3, Docker, Nginx, PM2, Vercel, Netlify, SSL/HTTPS, CI/CD
- Payment Gateways: Razorpay, CCAvenue, HDFC QR, ICICI payment flows
- Tools & Version Control: Git, GitHub, Bitbucket, VS Code

[MENTORSHIP EXPERIENCE]
- Role: Software Development Mentor at WooUniversity (https://woouniversity.in/)
- Description: Supported learners with practical software development concepts, technical guidance, and real-world project understanding.

[FREELANCE INITIATIVE: BUILDNEXDEV]
- Website: https://buildnexdev.in/
- Admin Portal: https://admin.buildnexdev.in/
- Description: Nandha's independent development brand for building business websites, web applications, mobile applications, admin dashboards, REST APIs, payment integrations, cloud deployment, and maintenance.
- Availability: Available for freelance projects, custom business websites, mobile apps, and full-time software engineering roles.
- Growth services offered through BuildNexDev (https://buildnexdev.in/services):
   - Digital Marketing: Google Ads, Meta Ads, Landing Pages, Ad Creatives, Lead Tracking, Analytics & Reporting
   - SEO: SEO Audit, Keyword Research, On-Page SEO, Local SEO, Google Business Profile, Core Web Vitals, Content & Backlinks
   - Social Media Handling: Content Calendar, Posts & Reels, Captions & Hashtags, Scheduling, Profile Optimisation, Insights & Reports
   - Community Management: Comment & DM Replies, Group Moderation, Engagement Campaigns, Influencer & UGC, Reputation Care
   - Photography & Content: Product Shoots, Food Photography, Brand Portraits, Event Coverage, Retouching, Reels & Video
   - AI & WhatsApp Automation: AI Chatbots, WhatsApp Broadcasts, Email Marketing, CRM Follow-ups, Workflow Automation

[LATEST PROJECTS - featured products first]
- Chit Fund ERP (Freelance - BuildNexDev)
   - Type: ERP, Website
   - Tech: React, TypeScript, Redux, Node.js, MySQL
   - Summary: Chit fund ERP (Chit Solution) that brings members, chit groups, auctions, collections, and accounts into one secure workspace, paired with a public website.
   - Work: Member, chit group, and enrollment management; Auction and bidding workflows; Collections, receipts, cheques, and agent commissions; Accounts and vouchers with business reports; Legal case files, HR, and payroll modules; Role-based access and a public website with plans and a calculator
   - URL: https://chitcare.buildnexdev.in/login
- Buildnex Studio (Freelance - BuildNexDev)
   - Type: SaaS, PWA
   - Tech: React, TypeScript, Node.js, AI Face Match
   - Summary: Multi-tenant photography studio platform for managing events and delivering photos live through QR galleries, AI face matching, and client proofing.
   - Work: Studio management, bookings, and expense tracking; Event galleries shared instantly with QR codes; AI face matching so guests can find their photos; Client proofing, approvals, and photo delivery; Print orders with one login for the whole studio team
   - URL: https://studio.buildnexdev.in/login
- BuildNex ShopOS POS (Freelance - BuildNexDev)
   - Type: POS, E-commerce, Admin Panel
   - Tech: React, TypeScript, Redux, Node.js
   - Summary: Multi-store retail platform that combines point-of-sale billing, inventory, customer management, finance, and an online storefront in one panel.
   - Work: Built POS screens for billing, held bills, returns, exchanges, and end-of-day; Catalog, stock, supplier, and warehouse management; CRM features including loyalty, memberships, and gift cards; Finance modules for accounts, expenses, and ledgers; Online storefront with cart, wishlist, checkout, and order admin
   - URL: https://pos.buildnexdev.in/login
- SAP Insight Reports (Professional - Evolv Clothing)
   - Type: Reporting Portal
   - Tech: PHP, SAP OData, JavaScript, Nginx
   - Summary: Internal reporting portal that brings SAP sales, fabric, trims, procurement, production, and purchase order data into one searchable workspace, with costing validation workflows.
   - Work: Integrated SAP OData services for sales, procurement, and production reports; Built fabric, trims, and purchase order reporting modules; Worked on purchase order costing validation and approval workflows; Added saved table preferences, access control, and audit logs; Improved reporting performance and data loading
   - URL: Not public
- Visitor Management (Professional - Evolv Clothing)
   - Type: Internal Web App
   - Tech: Laravel, PHP, SQL Server, REST APIs
   - Summary: Visitor management system covering pre-registration, approvals, check-in and check-out, visitor passes, and customer visit tracking.
   - Work: Visitor registration and pre-registration flows; Approval, check-in, check-out, and visitor pass handling; Dashboard statistics, notifications, and audit logs; Visitor reports with CSV export; Customer visit tracking module
   - URL: Not public
- BOM Master ERP (Professional - Evolv Clothing)
   - Type: Enterprise Web App
   - Tech: Next.js, TypeScript, Laravel, PostgreSQL
   - Summary: Modern bill of materials application that replaces a legacy master-data tool, with dedicated modules for finished goods, fabric, trims, variants, and master codes.
   - Work: Rebuilt a legacy BOM master tool as a modern web application; Finished goods, fabric, trims, variants, and master code modules; Validated forms and data tables with React Hook Form, Zod, and TanStack; Laravel REST API with read-only access to legacy master data; Role-restricted access and company portal sign-in
   - URL: Not public
- WorkBoard (Professional - Evolv Clothing)
   - Type: Internal Web App
   - Tech: React, TypeScript, Node.js, SQL Server
   - Summary: Team task management tool with drag-and-drop boards, automations, templates, and calendar, table, and dashboard views.
   - Work: Drag-and-drop kanban boards, lists, and cards; Checklists, labels, custom fields, and card templates; Board, calendar, table, and dashboard views; Automation rules and member access controls; Express REST API backed by SQL Server
   - URL: Not public
- AI Sales Assistant (Professional - Evolv Clothing)
   - Type: AI Chat, Internal Web App
   - Tech: React, TypeScript, Node.js, LLM Tool Calling
   - Summary: Conversational business assistant that answers questions about sales, utilization, and bookings using approved tools over company data, with charts and exportable results.
   - Work: Chat interface with metrics, charts, and result views; LLM planner that calls only approved business tools; Sales analytics with access-aware data queries; Date-range handling, exports, and audit logging
   - URL: Not public
- zCost Sales Costing (Professional - Evolv Clothing)
   - Type: Internal Web App
   - Tech: PHP, JavaScript, SAP OData, Bootstrap
   - Summary: Sales costing application for creating and maintaining quotation cost sheets covering fabric, trims, packing, and overheads, connected to SAP.
   - Work: Create costing sheets for quotations and sales orders; Copy costing from a reference sales order; Edit fabric, trims, and pricing on existing quotations; Review, lock, and approve cost sheets; SAP integration and an audit trail of saved changes
   - URL: Not public
- Meeting Room Booking (Professional - Evolv Clothing)
   - Type: Internal Web App, Display Screens
   - Tech: React, TypeScript, Node.js, Socket.IO
   - Summary: Conference hall and meeting room booking system with an interactive calendar, real-time availability, events, and live display screens.
   - Work: Calendar-based booking with availability checks; Real-time updates over Socket.IO; Hall, facility, event, and department management; Role-based permissions and portal single sign-on; Live display screens, reports, and audit logs
   - URL: Not public
- SAP KPI Dashboard (Professional - Evolv Clothing)
   - Type: Web Dashboard
   - Tech: PHP, SAP OData, JavaScript, MVC
   - Summary: Operational KPI dashboard that pulls live SAP data into focused views for sales orders, quotations, customers, materials, procurement, and bills of materials.
   - Work: Structured the application with a PHP MVC architecture; Connected each module to SAP OData services; Sales order, quotation, and customer dashboards; Material, procurement, and BOM dashboards
   - URL: Not public
- DAV Civil Services Portal (Independent)
   - Type: Website, Portal UI
   - Tech: React, TypeScript, Vite, Recharts
   - Summary: Multi-page website and portal interface for a civil services residential programme, with admissions, online applications, and dashboards for admins, staff, and students.
   - Work: Public pages for academics, admissions, faculty, alumni, and news; Online application and application tracking screens; Separate admin, staff, and student dashboards; Chart-driven summaries with Recharts
   - URL: Not public
- Evolv Operations Dashboard (Professional - Evolv Clothing)
   - Type: Web Dashboard
   - Tech: PHP, MVC, MySQL
   - Summary: Centralized apparel operations dashboard for monitoring sales, customers, inventory, materials, and production.
   - Work: Set up a PHP MVC structure with central routing; Dashboard, sales, and customer modules; Inventory, materials, and production modules; Operational reporting views
   - URL: Not public
- Vehicle Dealership Website (Independent)
   - Type: Website, Admin Panel
   - Tech: Laravel, Blade, MySQL, Bootstrap
   - Summary: Responsive car dealership website based on a reference design, with a database-driven model showroom managed from an authenticated admin panel.
   - Work: Built the responsive public site with Blade and Bootstrap; Database-driven model showroom; Admin CRUD for showroom models behind authentication; API endpoints for showroom data
   - URL: https://github.com/Nandhasv05/vehicle_dealership-_website
- ChitCare & RD Fund (Professional - Dhanalakshmi Srinivasan Chit Funds)
   - Type: Enterprise Web App
   - Tech: React, TypeScript, Node.js, PHP, MySQL
   - Summary: Financial management applications for chit fund and recurring deposit operations, covering members, agents, branches, collections, dues, and reporting.
   - Work: Branch, zone, agent, and staff management modules; Dues tracking and operational dashboards; Business reports and a configurable report builder; Excel and PDF exports; JWT-secured APIs and PHP-based RD fund modules
   - URL: Not public

[EARLIER PROJECTS]
1. SquareNow (Professional - Kapiital Kapslock)
   - Type: Digital platform (Web & Mobile App)
   - Tech: React, React Native, REST APIs
   - Role: Frontend Developer (features, user workflows, API integration)
   - URL: https://auto.squarenow.in/
2. GetItNow (Professional - Kapiital Kapslock)
   - Type: Application ecosystem (Web & Mobile App)
   - Tech: React, React Native, REST APIs
   - Role: Frontend Developer (responsive interface, maintenance, production features)
   - URL: https://gcb.getitnow.digital/
3. PaisaNow (Professional - Kapiital Kapslock)
   - Type: Financial ecosystem (Agent Web Portal, Customer & Field Officer Mobile Apps)
   - Tech: React, React Native, REST APIs
   - Role: Frontend Developer (portal features, multi-platform support)
   - URL: https://agent.paisanow.live/
4. VenAlaigal (Professional - Kapiital Kapslock)
   - Type: Multi-platform ecosystem (Agent Portal, Member & Field Officer Apps)
   - Tech: React, React Native, REST APIs
   - Role: Frontend Developer (agent portal features, mobile apps)
   - URL: https://agent.venaligal.com/
5. Thala (Professional - Kapiital Kapslock)
   - Type: Web Dashboard
   - Tech: React, REST APIs
   - Role: Frontend Developer (dashboard workflows, API integration)
   - URL: https://thala.getitnow.digital/dashboard
6. Sai Builders (Freelance - BuildNexDev)
   - Type: Responsive Business Website
   - Tech: HTML, CSS, JavaScript, Responsive Design
   - Role: Independent Developer / BuildNexDev (design, development, deployment)
   - URL: https://saibuilder.in/
7. Smart Research Solution (SRS) (Freelance - BuildNexDev)
   - Type: Academic & Research Services Website
   - Tech: HTML, CSS, JavaScript
   - Role: Independent Developer / BuildNexDev (development, deployment)
   - URL: https://srsolution.org.in/
8. BuildNexDev Admin Panel (Freelance - BuildNexDev)
   - Type: Internal Administration Platform
   - Tech: React, Node.js, MySQL
   - Role: Full Stack Developer (content, inquiries, operational data management)
   - URL: https://admin.buildnexdev.in/
9. NammaQR (Product / Freelance - BuildNexDev)
   - Type: Restaurant Digital Ordering & Management SaaS
   - Tech: React, Node.js / PHP, MySQL
   - Features: QR menu, table management, order workflows, kitchen management, billing, inventory, reports, staff management.

[CONTACT INFORMATION]
- Email: nandhakumarsv2002@gmail.com
- Phone / WhatsApp: +91 9790875933
- LinkedIn: https://www.linkedin.com/in/nandhakumar-s-v-0ab492254/
- GitHub: https://github.com/Nandhasv05
- Instagram: https://www.instagram.com/_nandha_sukumarn_/
- Live Portfolio: https://nandhakumarsvdev.netlify.app/
EOT;

// 4. Fallback Knowledge Engine (Used if no API key is provided or if external API fails)
function getVerifiedFallbackAnswer($query) {
    $q = strtolower($query);
    $cta = null;

    // Contact / Hire / Freelance queries
    if (preg_match('/(contact|email|reach|phone|call|hire|freelance|available|quote|rate|cost|services|buildnexdev)/i', $q)) {
        $cta = [
            'type' => 'contact',
            'label' => 'Contact Nandha Directly',
            'href' => '#contact',
            'icon' => 'fa-solid fa-envelope'
        ];
    } elseif (preg_match('/(project|work|portfolio|nammaqr|squarenow|getitnow|paisanow|venalaigal|thala|sai builders|srs)/i', $q)) {
        $cta = [
            'type' => 'projects',
            'label' => 'View Projects Section',
            'href' => '#projects',
            'icon' => 'fa-solid fa-laptop-code'
        ];
    }

    if (preg_match('/marketing|\\bseo\\b|social media|google ads|meta ads|community management|whatsapp automation|search engine optimi/i', $q)) {
        return ['text' => "**Digital Marketing & SEO services** offered through **BuildNexDev**:\n\n* **Digital Marketing**: Google Ads, Meta Ads, Landing Pages, Ad Creatives, Lead Tracking, Analytics & Reporting\n* **SEO**: SEO Audit, Keyword Research, On-Page SEO, Local SEO, Google Business Profile, Core Web Vitals, Content & Backlinks\n* **Social Media Handling**: Content Calendar, Posts & Reels, Captions & Hashtags, Scheduling, Profile Optimisation, Insights & Reports\n* **Community Management**: Comment & DM Replies, Group Moderation, Engagement Campaigns, Influencer & UGC, Reputation Care\n* **Photography & Content**: Product Shoots, Food Photography, Brand Portraits, Event Coverage, Retouching, Reels & Video\n* **AI & WhatsApp Automation**: AI Chatbots, WhatsApp Broadcasts, Email Marketing, CRM Follow-ups, Workflow Automation\n\n[See all services](https://buildnexdev.in/services)", 'cta' => ['type' => 'contact', 'label' => 'Discuss Your Goals', 'href' => '#contact', 'icon' => 'fa-solid fa-paper-plane']];
    }

    // Questions about a specific recent project
    $recentProjects = [
        ['/^(?!.*(dhanalakshmi|srinivasan|chit ?care|experience|work(ed|ing)? (at|in)|job)).*(chit ?solution|chit ?fund)/i', "**Chit Fund ERP** (BuildNexDev)\n\nChit fund ERP (Chit Solution) that brings members, chit groups, auctions, collections, and accounts into one secure workspace, paired with a public website.\n\n* Member, chit group, and enrollment management\n* Auction and bidding workflows\n* Collections, receipts, cheques, and agent commissions\n* Accounts and vouchers with business reports\n* Legal case files, HR, and payroll modules\n* Role-based access and a public website with plans and a calculator\n\n**Tech**: React, TypeScript, Redux, Node.js, MySQL\n\n[Open Live App](https://chitcare.buildnexdev.in/login)"],
        ['/(?<!visual )\\bstudio\\b(?! code)|face match|qr galler/i', "**Buildnex Studio** (BuildNexDev)\n\nMulti-tenant photography studio platform for managing events and delivering photos live through QR galleries, AI face matching, and client proofing.\n\n* Studio management, bookings, and expense tracking\n* Event galleries shared instantly with QR codes\n* AI face matching so guests can find their photos\n* Client proofing, approvals, and photo delivery\n* Print orders with one login for the whole studio team\n\n**Tech**: React, TypeScript, Node.js, AI Face Match\n\n[Open Live App](https://studio.buildnexdev.in/login)"],
        ['/sap (insight|reports?)/i', "**SAP Insight Reports** (Evolv Clothing)\n\nInternal reporting portal that brings SAP sales, fabric, trims, procurement, production, and purchase order data into one searchable workspace, with costing validation workflows.\n\n* Integrated SAP OData services for sales, procurement, and production reports\n* Built fabric, trims, and purchase order reporting modules\n* Worked on purchase order costing validation and approval workflows\n* Added saved table preferences, access control, and audit logs\n* Improved reporting performance and data loading\n\n**Tech**: PHP, SAP OData, JavaScript, Nginx"],
        ['/visitor|vistor/i', "**Visitor Management** (Evolv Clothing)\n\nVisitor management system covering pre-registration, approvals, check-in and check-out, visitor passes, and customer visit tracking.\n\n* Visitor registration and pre-registration flows\n* Approval, check-in, check-out, and visitor pass handling\n* Dashboard statistics, notifications, and audit logs\n* Visitor reports with CSV export\n* Customer visit tracking module\n\n**Tech**: Laravel, PHP, SQL Server, REST APIs"],
        ['/shop ?os|rajathra|\\bpos\\b|point of sale/i', "**BuildNex ShopOS POS** (BuildNexDev)\n\nMulti-store retail platform that combines point-of-sale billing, inventory, customer management, finance, and an online storefront in one panel.\n\n* Built POS screens for billing, held bills, returns, exchanges, and end-of-day\n* Catalog, stock, supplier, and warehouse management\n* CRM features including loyalty, memberships, and gift cards\n* Finance modules for accounts, expenses, and ledgers\n* Online storefront with cart, wishlist, checkout, and order admin\n\n**Tech**: React, TypeScript, Redux, Node.js\n\n[Open Live App](https://pos.buildnexdev.in/login)"],
        ['/\\bbom\\b|bill of materials/i', "**BOM Master ERP** (Evolv Clothing)\n\nModern bill of materials application that replaces a legacy master-data tool, with dedicated modules for finished goods, fabric, trims, variants, and master codes.\n\n* Rebuilt a legacy BOM master tool as a modern web application\n* Finished goods, fabric, trims, variants, and master code modules\n* Validated forms and data tables with React Hook Form, Zod, and TanStack\n* Laravel REST API with read-only access to legacy master data\n* Role-restricted access and company portal sign-in\n\n**Tech**: Next.js, TypeScript, Laravel, PostgreSQL"],
        ['/work ?board/i', "**WorkBoard** (Evolv Clothing)\n\nTeam task management tool with drag-and-drop boards, automations, templates, and calendar, table, and dashboard views.\n\n* Drag-and-drop kanban boards, lists, and cards\n* Checklists, labels, custom fields, and card templates\n* Board, calendar, table, and dashboard views\n* Automation rules and member access controls\n* Express REST API backed by SQL Server\n\n**Tech**: React, TypeScript, Node.js, SQL Server"],
        ['/sales assistant|ai (sales )?assistant project|ai chatbot project|has he (built|worked).*(ai|chatbot)/i', "**AI Sales Assistant** (Evolv Clothing)\n\nConversational business assistant that answers questions about sales, utilization, and bookings using approved tools over company data, with charts and exportable results.\n\n* Chat interface with metrics, charts, and result views\n* LLM planner that calls only approved business tools\n* Sales analytics with access-aware data queries\n* Date-range handling, exports, and audit logging\n\n**Tech**: React, TypeScript, Node.js, LLM Tool Calling"],
        ['/z ?cost|sales costing/i', "**zCost Sales Costing** (Evolv Clothing)\n\nSales costing application for creating and maintaining quotation cost sheets covering fabric, trims, packing, and overheads, connected to SAP.\n\n* Create costing sheets for quotations and sales orders\n* Copy costing from a reference sales order\n* Edit fabric, trims, and pricing on existing quotations\n* Review, lock, and approve cost sheets\n* SAP integration and an audit trail of saved changes\n\n**Tech**: PHP, JavaScript, SAP OData, Bootstrap"],
        ['/meeting ?(room|hall)|conference/i', "**Meeting Room Booking** (Evolv Clothing)\n\nConference hall and meeting room booking system with an interactive calendar, real-time availability, events, and live display screens.\n\n* Calendar-based booking with availability checks\n* Real-time updates over Socket.IO\n* Hall, facility, event, and department management\n* Role-based permissions and portal single sign-on\n* Live display screens, reports, and audit logs\n\n**Tech**: React, TypeScript, Node.js, Socket.IO"],
        ['/\\bkpis?\\b/i', "**SAP KPI Dashboard** (Evolv Clothing)\n\nOperational KPI dashboard that pulls live SAP data into focused views for sales orders, quotations, customers, materials, procurement, and bills of materials.\n\n* Structured the application with a PHP MVC architecture\n* Connected each module to SAP OData services\n* Sales order, quotation, and customer dashboards\n* Material, procurement, and BOM dashboards\n\n**Tech**: PHP, SAP OData, JavaScript, MVC"],
        ['/\\bdav\\b|civil services/i', "**DAV Civil Services Portal** (Independent)\n\nMulti-page website and portal interface for a civil services residential programme, with admissions, online applications, and dashboards for admins, staff, and students.\n\n* Public pages for academics, admissions, faculty, alumni, and news\n* Online application and application tracking screens\n* Separate admin, staff, and student dashboards\n* Chart-driven summaries with Recharts\n\n**Tech**: React, TypeScript, Vite, Recharts"],
        ['/operations dashboard|evolv (clothing )?(operations|dashboard|project)\\b/i', "**Evolv Operations Dashboard** (Evolv Clothing)\n\nCentralized apparel operations dashboard for monitoring sales, customers, inventory, materials, and production.\n\n* Set up a PHP MVC structure with central routing\n* Dashboard, sales, and customer modules\n* Inventory, materials, and production modules\n* Operational reporting views\n\n**Tech**: PHP, MVC, MySQL"],
        ['/dealership|vehicle/i', "**Vehicle Dealership Website** (Independent)\n\nResponsive car dealership website based on a reference design, with a database-driven model showroom managed from an authenticated admin panel.\n\n* Built the responsive public site with Blade and Bootstrap\n* Database-driven model showroom\n* Admin CRUD for showroom models behind authentication\n* API endpoints for showroom data\n\n**Tech**: Laravel, Blade, MySQL, Bootstrap\n\n[View on GitHub](https://github.com/Nandhasv05/vehicle_dealership-_website)"],
        ['/chit ?care|rd fund|(dhanalakshmi|srinivasan).*project|project.*(dhanalakshmi|srinivasan)/i', "**ChitCare & RD Fund** (Dhanalakshmi Srinivasan Chit Funds)\n\nFinancial management applications for chit fund and recurring deposit operations, covering members, agents, branches, collections, dues, and reporting.\n\n* Branch, zone, agent, and staff management modules\n* Dues tracking and operational dashboards\n* Business reports and a configurable report builder\n* Excel and PDF exports\n* JWT-secured APIs and PHP-based RD fund modules\n\n**Tech**: React, TypeScript, Node.js, PHP, MySQL"],
    ];
    foreach ($recentProjects as $recent) {
        if (preg_match($recent[0], $q)) {
            return ['text' => $recent[1], 'cta' => ['type' => 'projects', 'label' => 'View Project Details', 'href' => '#projects', 'icon' => 'fa-solid fa-laptop-code']];
        }
    }

    // Question 1: Who is Nandha Kumar?
    if (preg_match('/who (is|are) (nandha|nandhakumar|he)/i', $q) || preg_match('/about (nandha|nandhakumar|him|profile)/i', $q) || preg_match('/intro|biography/i', $q)) {
        return [
            'text' => "**Nandha Kumar S V** is a **Software Developer** with around **2+ years of professional experience** based in Trichy & Chennai, Tamil Nadu, India.\n\n" .
                      "Currently, he works as a **Software Developer at Evolv Clothing** ([evolvclothing.com](https://www.evolvclothing.com/)).\n\n" .
                      "He specializes in designing and shipping responsive web applications and cross-platform mobile apps using **React, React Native, TypeScript, PHP, and MySQL**.\n\n" .
                      "In addition to his professional engineering work, he is the founder of **BuildNexDev**, an independent development initiative delivering custom web and mobile solutions for businesses.",
            'cta' => [
                'type' => 'contact',
                'label' => 'Get in Touch',
                'href' => '#contact',
                'icon' => 'fa-solid fa-paper-plane'
            ]
        ];
    }

    // Question 2: Technologies / Skills
    if (preg_match('/(tech|technolog|stack|skill|language|framework|tool)/i', $q) && !preg_match('/react/i', $q) && !preg_match('/mobile/i', $q) && !preg_match('/latest|recent/i', $q)) {
        return [
            'text' => "Here is a breakdown of Nandha Kumar's verified technical skills:\n\n" .
                      "* **Frontend**: React.js, Next.js, TypeScript, JavaScript (ES6+), Redux, HTML5, CSS3, Tailwind CSS, Bootstrap\n" .
                      "* **Mobile**: React Native (cross-platform iOS & Android)\n" .
                      "* **Backend**: PHP, Laravel, SAP OData, Node.js (actively learning), Express.js, RESTful APIs\n" .
                      "* **Databases**: MySQL, SQL Server, PostgreSQL, SQL performance & indexing\n" .
                      "* **Cloud & Deployment**: AWS EC2, AWS S3, Docker, Nginx, PM2, Vercel, Netlify, CI/CD, SSL/HTTPS\n" .
                      "* **Integrations**: Razorpay, CCAvenue, HDFC QR, ICICI Payment flows, Git, GitHub, Bitbucket",
            'cta' => [
                'type' => 'skills',
                'label' => 'Explore Skills Section',
                'href' => '#skills',
                'icon' => 'fa-solid fa-code'
            ]
        ];
    }

    // Question 3: Years of Experience / Career
    if (preg_match('/(how many years|experience|career|history|company|work history|where does (he|nandha|nandhakumar) work|where (is )?(he|nandha) working|working now|current job|current role|current company|evolv|dhanalakshmi)/i', $q) && !preg_match('/projects|what did he build/i', $q)) {
        return [
            'text' => "Nandha Kumar has **2+ years of professional experience** in software engineering:\n\n" .
                      "1. **Evolv Clothing** (Aug 2026 – Present)\n" .
                      "   * *Role*: Software Developer\n" .
                      "   * *Company Website*: [evolvclothing.com](https://www.evolvclothing.com/)\n" .
                      "   * *Focus*: SAP-integrated reporting and KPI dashboards, costing, visitor management, BOM, task management, and meeting room apps.\n\n" .
                      "2. **Dhanalakshmi Srinivasan Chit Funds (P) Ltd** (Jul 2026 – Aug 2026)\n" .
                      "   * *Role*: Software Developer (Completed on Aug 24, 2026)\n" .
                      "   * *Focus*: Enterprise financial web apps, React.js, TypeScript, PHP, MySQL, CRUD modules, agent management, query optimization, and reporting.\n\n" .
                      "3. **BuildNexDev** (Nov 2025 – Present)\n" .
                      "   * *Role*: Founder & Freelance Developer\n" .
                      "   * *Focus*: Full stack web apps, mobile apps, admin dashboards, and SaaS products.\n\n" .
                      "4. **Kapiital Kapslock** (Nov 2024 – Jun 2026)\n" .
                      "   * *Role*: Junior Software Developer\n" .
                      "   * *Focus*: React & React Native apps, REST API integration, and payment gateways (CCAvenue, Razorpay, HDFC QR, ICICI).\n\n" .
                      "5. **NCR Corporation** (Jul 2023 – Dec 2023)\n" .
                      "   * *Role*: Field Service Engineer",
            'cta' => [
                'type' => 'experience',
                'label' => 'View Experience Timeline',
                'href' => '#experience',
                'icon' => 'fa-solid fa-briefcase'
            ]
        ];
    }

    // Question 4: Projects
    if (preg_match('/(what projects|project|work did he build|apps built|latest work|recent work)/i', $q)) {
        return [
            'text' => "Here are Nandha's latest and earlier projects:\n\n" .
                  "**Featured Products (BuildNexDev):**\n* **Chit Fund ERP**: Members, auctions, collections and accounts ([chitcare.buildnexdev.in](https://chitcare.buildnexdev.in/login))\n* **Buildnex Studio**: QR galleries and AI face match ([studio.buildnexdev.in](https://studio.buildnexdev.in/login))\n* **BuildNex ShopOS POS**: Billing, inventory and online store ([pos.buildnexdev.in](https://pos.buildnexdev.in/login))\n\n**Latest Work (Evolv Clothing):**\n* **SAP Insight Reports**: SAP sales, fabric, trims and PO reporting (PHP, SAP OData, JavaScript)\n* **Visitor Management**: Visitor approvals, passes and tracking (Laravel, PHP, SQL Server)\n* **BOM Master ERP**: Modern BOM master data app (Next.js, TypeScript, Laravel)\n* **WorkBoard**: Team boards and task management (React, TypeScript, Node.js)\n* **AI Sales Assistant**: AI chat over business data (React, TypeScript, Node.js)\n* **zCost Sales Costing**: Quotation cost sheets (PHP, JavaScript, SAP OData)\n* **Meeting Room Booking**: Real-time hall booking (React, TypeScript, Node.js)\n* **SAP KPI Dashboard**: Live operational KPIs (PHP, SAP OData, JavaScript)\n* **Evolv Operations Dashboard**: Apparel operations dashboard (PHP, MVC, MySQL)\n\n**Dhanalakshmi Srinivasan Chit Funds:**\n* **ChitCare & RD Fund**: Chit fund and RD management (React, TypeScript, Node.js)\n\n" .
                      "**Professional Work (Kapiital Kapslock):**\n" .
                      "* **SquareNow**: Digital platform for web & mobile ([auto.squarenow.in](https://auto.squarenow.in/))\n" .
                      "* **GetItNow**: Web & mobile application ecosystem ([gcb.getitnow.digital](https://gcb.getitnow.digital/))\n" .
                      "* **PaisaNow**: Agent portal & customer mobile apps ([agent.paisanow.live](https://agent.paisanow.live/))\n" .
                      "* **VenAlaigal**: Agent portal & field officer apps ([agent.venaligal.com](https://agent.venaligal.com/))\n" .
                      "* **Thala**: Enterprise web dashboard ([thala.getitnow.digital](https://thala.getitnow.digital/dashboard))\n\n" .
                      "**Freelance & Products (BuildNexDev):**\n" .
                      "* **NammaQR**: Restaurant QR digital ordering, billing & management SaaS\n" .
                      "* **Sai Builders**: Responsive construction business website ([saibuilder.in](https://saibuilder.in/))\n" .
                      "* **Smart Research Solution (SRS)**: Academic research website ([srsolution.org.in](https://srsolution.org.in/))\n" .
                      "* **BuildNexDev Admin Panel**: Operations management platform ([admin.buildnexdev.in](https://admin.buildnexdev.in/))\n\n**Independent Projects:**\n* **DAV Civil Services Portal** (React, TypeScript, Vite)\n* **Vehicle Dealership Website** (Laravel, Blade, MySQL)",
            'cta' => [
                'type' => 'projects',
                'label' => 'View Project Details',
                'href' => '#projects',
                'icon' => 'fa-solid fa-laptop-code'
            ]
        ];
    }

    // Question 5: Does he work with React?
    if (preg_match('/react/i', $q) && !preg_match('/react native/i', $q)) {
        return [
            'text' => "**Yes, absolutely!** React is one of Nandha Kumar's core strengths.\n\n" .
                      "He develops production-grade, highly responsive web applications using **React.js combined with TypeScript**.\n" .
                      "His React experience includes state management with Redux, modular component architectures, REST API integrations, interactive dashboards, and fast UI performance across several production products including SquareNow, GetItNow, PaisaNow, and Dhanalakshmi Srinivasan enterprise systems.",
            'cta' => [
                'type' => 'contact',
                'label' => 'Discuss a React Project',
                'href' => '#contact',
                'icon' => 'fa-solid fa-paper-plane'
            ]
        ];
    }

    // Question 6: Is he available for freelance work? / Can I hire him?
    if (preg_match('/(freelance|hire|available for work|contract|build a website|build an app|consulting)/i', $q)) {
        return [
            'text' => "**Yes, Nandha is actively available for freelance work and new software development opportunities!**\n\n" .
                      "Through **BuildNexDev**, he provides end-to-end development services for businesses and individuals, including:\n" .
                      "* 🌐 Custom Business Websites\n* 📈 Digital Marketing, SEO & Social Media\n" .
                      "* 💻 Full-Stack Web Applications (React + PHP/Node + MySQL)\n" .
                      "* 📱 Mobile Applications (React Native)\n" .
                      "* 🛠️ Administrative Dashboards & CRM Portals\n" .
                      "* 🔌 REST API Development & Integration\n" .
                      "* 💳 Payment Gateway Integrations (Razorpay, CCAvenue, QR)\n" .
                      "* ☁️ Cloud Deployment (AWS, Netlify, Vercel) & Maintenance\n\n" .
                      "You can discuss your project or hire him directly via email or the contact form below.",
            'cta' => [
                'type' => 'contact',
                'label' => 'Hire Nandha / Get a Quote',
                'href' => '#contact',
                'icon' => 'fa-solid fa-briefcase'
            ]
        ];
    }

    // Question 7: Does he build mobile applications?
    if (preg_match('/\b(mobile|react native|smartphone|ios|android)\b/i', $q) || preg_match('/build (mobile|apps)/i', $q)) {
        return [
            'text' => "**Yes, he does!** Nandha builds cross-platform mobile applications using **React Native**.\n\n" .
                      "He has worked on production mobile application workflows, including:\n" .
                      "* Agent & field officer mobile applications\n" .
                      "* Customer-facing mobile interfaces\n" .
                      "* Secure REST API consumption and state management\n" .
                      "* Payment integrations (Razorpay, QR payment flows)\n\n" .
                      "He is available to build mobile applications for iOS and Android through his freelance initiative **BuildNexDev**.",
            'cta' => [
                'type' => 'contact',
                'label' => 'Hire for Mobile App',
                'href' => '#contact',
                'icon' => 'fa-solid fa-mobile-screen'
            ]
        ];
    }

    // Question 8: How can I contact him?
    if (preg_match('/(contact|email|phone|whatsapp|linkedin|reach|call|address|location)/i', $q)) {
        return [
            'text' => "You can easily contact Nandha Kumar through any of the following channels:\n\n" .
                      "* **Email**: [nandhakumarsv2002@gmail.com](mailto:nandhakumarsv2002@gmail.com)\n" .
                      "* **Phone / WhatsApp**: [+91 9790875933](tel:+919790875933)\n" .
                      "* **LinkedIn**: [linkedin.com/in/nandhakumar-s-v-0ab492254](https://www.linkedin.com/in/nandhakumar-s-v-0ab492254/)\n" .
                      "* **GitHub**: [github.com/Nandhasv05](https://github.com/Nandhasv05)\n" .
                      "* **Location**: Chennai, Tamil Nadu, India\n\n" .
                      "You can also use the message form right on this website!",
            'cta' => [
                'type' => 'contact',
                'label' => 'Open Contact Form',
                'href' => '#contact',
                'icon' => 'fa-solid fa-envelope'
            ]
        ];
    }

    // Question 9: Education / College / Degree
    if (preg_match('/(education|college|degree|university|study|studied|qualification|cgpa)/i', $q)) {
        return [
            'text' => "**Education Details:**\n\n" .
                      "* **Degree**: Bachelor of Engineering (B.E.) in Computer Science & Engineering\n" .
                      "* **College**: Mahendra Institute of Engineering & Technology, Namakkal, Salem\n" .
                      "* **Board / Affiliation**: Anna University Board\n" .
                      "* **Graduation Year**: 2020 – 2024\n" .
                      "* **CGPA**: 7.5 / 10",
            'cta' => [
                'type' => 'experience',
                'label' => 'View Career & Education',
                'href' => '#experience',
                'icon' => 'fa-solid fa-graduation-cap'
            ]
        ];
    }

    // Question 10: Mentorship / WooUniversity
    if (preg_match('/(mentor|mentorship|woouniversity)/i', $q)) {
        return [
            'text' => "Nandha served as a **Software Development Mentor** at **WooUniversity** ([woouniversity.in](https://woouniversity.in/)).\n\n" .
                      "In this role, he guided learners through practical programming concepts, web development architectures, real-world project workflows, and technical problem-solving.",
            'cta' => [
                'type' => 'mentorship',
                'label' => 'View Mentorship Section',
                'href' => '#mentorship',
                'icon' => 'fa-solid fa-chalkboard-user'
            ]
        ];
    }

    // Question 11: BuildNexDev
    if (preg_match('/(buildnexdev|buildnex)/i', $q)) {
        return [
            'text' => "**BuildNexDev** is Nandha Kumar's independent software development brand and initiative.\n\n" .
                      "* **Official Website**: [buildnexdev.in](https://buildnexdev.in/)\n" .
                      "* **Admin Portal**: [admin.buildnexdev.in](https://admin.buildnexdev.in/)\n" .
                      "* **Services**: Business websites, custom web apps, mobile apps, admin dashboards, REST APIs, digital marketing, SEO, social media, and digital products (such as Chit Fund ERP, Buildnex Studio, BuildNex ShopOS, and NammaQR).\n\n" .
                      "Through BuildNexDev, Nandha works directly with clients to turn business requirements into fast, modern, and reliable digital applications.",
            'cta' => [
                'type' => 'link',
                'label' => 'Visit BuildNexDev Website',
                'href' => 'https://buildnexdev.in/',
                'icon' => 'fa-solid fa-globe'
            ]
        ];
    }

    // General Knowledge: CM of Tamil Nadu / current cm
    if (preg_match('/\b(cm|chief minister)\b/i', $q)) {
        return [
            'text' => "The current Chief Minister of Tamil Nadu is **THALAPTHY VIJAY (TVK)** who has been serving as the Chief Minister of Tamil Nadu since May 10
            , 2026.\n\n*He leads the Tamil Nadu government in Tamil Nadu.*",
            'cta' => null
        ];
    }

    // General Knowledge: PM of India / current pm
    if (preg_match('/\b(prime minister|pm)\b/i', $q)) {
        return [
            'text' => "The current Prime Minister of India is **Narendra Modi** (Narendra Damodardas Modi), who has been serving as the 14th Prime Minister of India since May 2014.",
            'cta' => null
        ];
    }

    // Instagram Profile Query
    if (preg_match('/(instagram|insta|nandha_raina)/i', $q)) {
        return [
            'text' => "You can check out and follow Nandha's Instagram profile here:\n\n* **Instagram**: [@_nandha_sukumarn_](https://www.instagram.com/_nandha_sukumarn_/)\n\nFeel free to connect or send a message on Instagram!",
            'cta' => [
                'type' => 'link',
                'label' => 'View Instagram Profile',
                'href' => 'https://www.instagram.com/_nandha_sukumarn_/',
                'icon' => 'fa-brands fa-instagram'
            ]
        ];
    }

    // Currency / Dollar in INR Query
    if (preg_match('/(dollar|usd).*(inr|rupee|value)|(inr|rupee).*(dollar|usd)|current dollar/i', $q)) {
        return [
            'text' => "Currently, **1 US Dollar (USD)** is approximately **₹83.50 – ₹84.00 INR** (Indian Rupees).\n\n*(Foreign exchange values fluctuate dynamically based on international market trading).* ",
            'cta' => null
        ];
    }

    // Technical / Programming Knowledge
    if (preg_match('/what is (react(\.js)?|typescript|javascript|php|mysql|react native|docker|aws)/i', $q, $matches)) {
        $tech = strtolower($matches[1]);
        $desc = "";
        if (strpos($tech, 'react native') !== false) {
            $desc = "**React Native** is a cross-platform mobile app development framework created by Meta, allowing developers to build native iOS and Android apps using React and JavaScript.\n\nNandha builds cross-platform mobile applications using React Native.";
        } elseif (strpos($tech, 'react') !== false) {
            $desc = "**React** is a popular component-based JavaScript library for building responsive user interfaces, maintained by Meta.\n\nReact is one of Nandha's primary strengths for web development.";
        } elseif (strpos($tech, 'typescript') !== false) {
            $desc = "**TypeScript** is a typed superset of JavaScript developed by Microsoft that enhances code quality and maintainability.\n\nNandha uses TypeScript across enterprise and frontend projects.";
        } elseif (strpos($tech, 'php') !== false) {
            $desc = "**PHP** is a widely-used server-side language for building web applications and REST APIs.\n\nNandha has strong backend experience developing REST APIs and database workflows with PHP & MySQL.";
        } else {
            $desc = "**" . ucfirst($tech) . "** is a core modern technology utilized in full-stack software development.";
        }
        return [
            'text' => $desc,
            'cta' => [
                'type' => 'skills',
                'label' => "Explore Nandha's Skills",
                'href' => '#skills',
                'icon' => 'fa-solid fa-code'
            ]
        ];
    }

    // Default response for unspecified questions
    return [
        'is_default' => true,
        'text' => "I am Nandha Kumar's Portfolio Assistant!\n\n" .
                  "I specialize in answering questions regarding Nandha's **skills**, **2+ years of experience**, his current role at **Evolv Clothing**, **BuildNexDev**, and **freelance services**.\n\n" .
                  "💡 *For questions about Nandha, please explore the suggestions or ask directly. To enable live unrestricted ChatGPT/Gemini intelligence for any general question in the world, configure an `AI_API_KEY` in `.env`.*",
        'cta' => [
            'type' => 'contact',
            'label' => 'Contact Nandha Directly',
            'href' => '#contact',
            'icon' => 'fa-solid fa-paper-plane'
        ]
    ];
}

// 5. External AI Provider Call Functions

function callOpenAI($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens) {
    $messages = [['role' => 'system', 'content' => $systemPrompt]];

    // Add recent history for conversational context (up to last 6 messages)
    $recentHistory = array_slice($history, -6);
    foreach ($recentHistory as $msg) {
        if (!empty($msg['role']) && !empty($msg['content'])) {
            $role = ($msg['role'] === 'assistant' || $msg['role'] === 'model') ? 'assistant' : 'user';
            $messages[] = ['role' => $role, 'content' => $msg['content']];
        }
    }

    $messages[] = ['role' => 'user', 'content' => $userMessage];

    $payload = [
        'model' => $model,
        'messages' => $messages,
        'temperature' => $temperature,
        'max_tokens' => $maxTokens
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 25,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError || $httpCode !== 200) {
        $resData = json_decode($response, true);
        if ($httpCode === 429 && ($resData['error']['code'] ?? '') === 'credit_balance_exhausted') {
            return ['error' => 'credit_balance_exhausted'];
        }
        error_log("OpenAI API Error ($httpCode): $curlError | Response: $response");
        return null;
    }

    $resData = json_decode($response, true);
    return $resData['choices'][0]['message']['content'] ?? null;
}

function callGroq($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens) {
    $messages = [['role' => 'system', 'content' => $systemPrompt]];

    $recentHistory = array_slice($history, -6);
    foreach ($recentHistory as $msg) {
        if (!empty($msg['role']) && !empty($msg['content'])) {
            $role = ($msg['role'] === 'assistant' || $msg['role'] === 'model') ? 'assistant' : 'user';
            $messages[] = ['role' => $role, 'content' => $msg['content']];
        }
    }

    $messages[] = ['role' => 'user', 'content' => $userMessage];

    $payload = [
        'model' => $model,
        'messages' => $messages,
        'temperature' => $temperature,
        'max_tokens' => $maxTokens
    ];

    $ch = curl_init('https://api.groq.com/openai/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 25,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError || $httpCode !== 200) {
        error_log("Groq API Error ($httpCode): $curlError | Response: $response");
        return null;
    }

    $resData = json_decode($response, true);
    return $resData['choices'][0]['message']['content'] ?? null;
}

function callGemini($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens) {
    $url = "https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent?key=" . urlencode($apiKey);

    $contents = [];
    $recentHistory = array_slice($history, -6);
    foreach ($recentHistory as $msg) {
        if (!empty($msg['role']) && !empty($msg['content'])) {
            $role = ($msg['role'] === 'assistant' || $msg['role'] === 'model') ? 'model' : 'user';
            $contents[] = [
                'role' => $role,
                'parts' => [['text' => $msg['content']]]
            ];
        }
    }

    $contents[] = [
        'role' => 'user',
        'parts' => [['text' => $userMessage]]
    ];

    $payload = [
        'contents' => $contents,
        'systemInstruction' => [
            'parts' => [['text' => $systemPrompt]]
        ],
        'generationConfig' => [
            'temperature' => $temperature,
            'maxOutputTokens' => $maxTokens
        ]
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 25,
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($curlError || $httpCode !== 200) {
        error_log("Gemini API Error ($httpCode): $curlError | Response: $response");
        return null;
    }

    $resData = json_decode($response, true);
    return $resData['candidates'][0]['content']['parts'][0]['text'] ?? null;
}

// 6. Execute Provider or Fallback
$aiResponseText = null;
$activeProvider = $provider;

if (!empty($apiKey)) {
    if ($provider === 'gemini') {
        $aiResponseText = callGemini($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens);
    } elseif ($provider === 'groq') {
        $aiResponseText = callGroq($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens);
    } else {
        $aiResponseText = callOpenAI($apiKey, $model, $systemPrompt, $userMessage, $history, $temperature, $maxTokens);
    }
}

// Determine Smart CTA based on user intent
$cta = null;
$qLower = strtolower($userMessage);
if (preg_match('/(contact|hire|email|freelance|reach|phone|quote|discuss|website|app|buildnexdev)/i', $qLower)) {
    $cta = [
        'type' => 'contact',
        'label' => 'Contact Nandha Directly',
        'href' => '#contact',
        'icon' => 'fa-solid fa-paper-plane'
    ];
} elseif (preg_match('/(project|work|portfolio|squarenow|getitnow|paisanow|venalaigal|thala|nammaqr)/i', $qLower)) {
    $cta = [
        'type' => 'projects',
        'label' => 'View Projects in Portfolio',
        'href' => '#projects',
        'icon' => 'fa-solid fa-laptop-code'
    ];
}

// Handle OpenAI billing exhaustion gracefully
if (is_array($aiResponseText) && ($aiResponseText['error'] ?? '') === 'credit_balance_exhausted') {
    $fallbackResult = getVerifiedFallbackAnswer($userMessage);
    if (empty($fallbackResult['is_default'])) {
        echo json_encode([
            'success' => true,
            'response' => $fallbackResult['text'],
            'provider' => 'portfolio-knowledge-engine',
            'cta' => $fallbackResult['cta'] ?? $cta
        ]);
        exit(0);
    }

    echo json_encode([
        'success' => true,
        'response' => "⚠️ **OpenAI Quota Notice**: Your OpenAI account has **$0 credits remaining** (`credit_balance_exhausted`).\n\nOpenAI requires adding API billing credits at [platform.openai.com/settings/organization/billing](https://platform.openai.com/settings/organization/billing).\n\n💡 **100% Free Alternative (No Credit Card Needed)**:\nYou can switch to **Google Gemini** in your `.env` for free! Generate a free key at [aistudio.google.com/app/apikey](https://aistudio.google.com/app/apikey) and update `.env`:\n```env\nAI_PROVIDER=gemini\nAI_API_KEY=your_gemini_key_here\nAI_MODEL=gemini-1.5-flash\n```",
        'provider' => 'openai-quota-notice',
        'cta' => null
    ]);
    exit(0);
}

// If AI response was returned by external provider, use it!
if ($aiResponseText !== null && is_string($aiResponseText) && trim($aiResponseText) !== '') {
    echo json_encode([
        'success' => true,
        'response' => trim($aiResponseText),
        'provider' => $activeProvider,
        'cta' => $cta
    ]);
    exit(0);
}

// Otherwise, use the verified portfolio knowledge-base fallback!
$fallbackResult = getVerifiedFallbackAnswer($userMessage);

echo json_encode([
    'success' => true,
    'response' => $fallbackResult['text'],
    'provider' => 'portfolio-knowledge-engine',
    'cta' => $fallbackResult['cta'] ?? $cta
]);

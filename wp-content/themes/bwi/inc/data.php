<?php
/**
 * Site content in one place: services, process, technology, FAQs and demo projects.
 * Editing copy here updates every page that uses it.
 *
 * @package bwi
 */

defined( 'ABSPATH' ) || exit;

/**
 * Services shown in overviews. 'page' is the dedicated service page path (if any).
 */
function bwi_services() {
	return array(
		'wordpress' => array(
			'title' => 'WordPress Development',
			'icon'  => 'wordpress',
			'logos' => array( 'wordpress' ),
			'text'  => 'Custom themes, plugins and performance-focused WordPress builds that your team can manage with confidence.',
			'page'  => 'services/wordpress-development',
		),
		'shopify'   => array(
			'title' => 'Shopify Development',
			'icon'  => 'shopping-bag',
			'logos' => array( 'shopify' ),
			'text'  => 'Shopify stores, theme customisation and integrations that support the way you sell and fulfil orders.',
			'page'  => 'services/shopify-development',
		),
		'laravel'   => array(
			'title' => 'Laravel Development',
			'icon'  => 'server',
			'logos' => array( 'laravel' ),
			'text'  => 'Custom web applications, APIs and business systems built on a secure, maintainable Laravel foundation.',
			'page'  => 'services/laravel-development',
		),
		'react'     => array(
			'title' => 'React & Next.js Development',
			'icon'  => 'atom',
			'logos' => array( 'react', 'nextdotjs' ),
			'text'  => 'Fast, accessible front ends and Next.js applications with modern rendering and clean component architecture.',
			'page'  => 'services/react-nextjs-development',
		),
		'headless'  => array(
			'title' => 'Sanity CMS & Headless CMS',
			'icon'  => 'layers',
			'logos' => array( 'sanity' ),
			'text'  => 'Structured content models and headless architecture that give editors flexibility and developers control.',
			'page'  => 'services/headless-cms-development',
		),
		'api'       => array(
			'title' => 'API Integration',
			'icon'  => 'plug',
			'text'  => 'Connect CRMs, payment gateways, ERPs and third-party platforms so data moves reliably between systems.',
			'page'  => 'services#api-integrations',
		),
	);
}

/**
 * Six-step delivery process.
 */
function bwi_process_steps() {
	return array(
		array( 'search', 'Discover', 'We clarify goals, users, constraints and success criteria before any estimate is final.' ),
		array( 'clipboard', 'Plan', 'Scope, architecture, milestones and responsibilities are agreed and documented.' ),
		array( 'pen-tool', 'Design', 'Interfaces and content structures are designed, or your approved designs are prepared for build.' ),
		array( 'code', 'Develop', 'Work is built in short iterations with version control, code review and regular demos.' ),
		array( 'flask', 'Test', 'Functionality, responsiveness, performance and accessibility basics are checked before release.' ),
		array( 'rocket', 'Deliver', 'We launch, hand over documentation and stay available for support and improvements.' ),
	);
}

/**
 * Reasons to choose Be With Innovations.
 */
function bwi_reasons() {
	return array(
		array( 'code', 'Experienced engineering', 'Clean, documented code that follows platform conventions, so your project stays easy to extend and hand over.' ),
		array( 'workflow', 'Flexible engagement', 'Fixed-scope projects, monthly development capacity or on-demand support, matched to how you work.' ),
		array( 'message', 'Transparent communication', 'Clear estimates, regular progress updates and direct access to the developers working on your project.' ),
		array( 'calendar', 'Reliable delivery', 'Agreed milestones, realistic timelines and early visibility of anything that could affect them.' ),
		array( 'headphones', 'Long-term support', 'Maintenance, updates and continuous improvements after launch, not just a one-off handover.' ),
	);
}

/**
 * Technology stack, grouped.
 */
function bwi_tech_stack() {
	return array(
		'CMS & E-commerce' => array( 'WordPress', 'WooCommerce', 'Shopify', 'Craft CMS', 'Sanity CMS', 'Headless CMS' ),
		'Back end'         => array( 'PHP', 'Laravel', 'CodeIgniter', 'MySQL', 'MongoDB', 'PostgreSQL', 'REST APIs', 'GraphQL' ),
		'Front end'        => array( 'React', 'Next.js', 'Angular', 'SvelteJs', 'JavaScript', 'TypeScript', 'Tailwind CSS' ),
		'Workflow'         => array( 'Git', 'DevOps', 'Code reviews', 'QA Serives', 'Staging environments', 'Documentation' ),
	);
}

/**
 * Engagement models (Services and Agency pages).
 */
function bwi_engagement_models() {
	return array(
		array(
			'icon'  => 'target',
			'title' => 'Fixed-scope project',
			'text'  => 'A defined scope, timeline and price for websites, stores and applications with clear requirements.',
			'items' => array( 'Agreed scope and milestones', 'Fixed quotation', 'Ideal for new builds and redesigns' ),
		),
		array(
			'icon'  => 'users',
			'title' => 'Dedicated capacity',
			'text'  => 'Reserved developer time each month that works as an extension of your team and roadmap.',
			'items' => array( 'Monthly allocation of hours', 'Priorities set by you', 'Ideal for ongoing product work' ),
		),
		array(
			'icon'  => 'refresh',
			'title' => 'Support & maintenance',
			'text'  => 'Updates, fixes, monitoring and small improvements for websites and applications already live.',
			'items' => array( 'Planned updates and backups', 'Agreed response times', 'Ideal after launch' ),
		),
	);
}

/**
 * Dedicated service pages, keyed by page slug.
 */
function bwi_service_pages() {
	return array(
		'wordpress-development'     => array(
			'key'        => 'wordpress',
			'short'      => 'WordPress',
			'eyebrow'    => 'WordPress Development',
			'title'      => 'WordPress websites built to perform and easy to manage',
			'lead'       => 'Custom themes, plugins and integrations for businesses and agencies that need a fast, secure WordPress site their team can update without developer help.',
			'intro'      => 'WordPress powers a large share of the web because it is flexible and familiar to editors. We build on that strength with clean, standards-based code: custom themes designed around your content, plugins only where they add value, and an editing experience that is simple for your team.',
			'caps_title' => 'WordPress development capabilities',
			'caps'       => array(
				array( 'pen-tool', 'Custom theme development', 'Bespoke themes built from your designs, with reusable blocks and patterns that keep pages consistent as the site grows.' ),
				array( 'box', 'Plugin development & customisation', 'Custom plugins for business logic, and careful extension of established plugins without editing their core files.' ),
				array( 'gauge', 'Performance optimisation', 'Leaner templates, optimised assets, caching and database clean-up to improve load times and Core Web Vitals.' ),
				array( 'wrench', 'Maintenance & support', 'Core, theme and plugin updates, backups, uptime checks and fixes handled on a planned schedule.' ),
				array( 'swap', 'Migration', 'Moves from other platforms or hosts with content mapping, redirects and SEO continuity planned in advance.' ),
				array( 'plug', 'Integrations', 'CRMs, marketing tools, payment gateways, WooCommerce and custom APIs connected to your site.' ),
			),
			'tech'       => array( 'WordPress', 'PHP', 'Gutenberg blocks', 'WooCommerce', 'MySQL', 'REST API', 'JavaScript' ),
			'portfolio'  => 'business-website',
			'faqs'       => array(
				array( 'Do you build with page builders or custom code?', 'We usually build custom themes with native WordPress blocks, which keeps sites fast and easy to edit. If your team already relies on a specific page builder, we can work with it.' ),
				array( 'Can you take over an existing WordPress site?', 'Yes. We start with a technical review of the theme, plugins, hosting and security, then recommend what to keep, fix or rebuild.' ),
				array( 'Will we be able to edit the content ourselves?', 'Yes. Content, menus and media are managed in the standard WordPress editor, and we provide a short guide for your team at handover.' ),
				array( 'Do you work with WooCommerce?', 'Yes. We build and customise WooCommerce stores, including payment, shipping and product integrations.' ),
			),
		),
		'shopify-development'       => array(
			'key'        => 'shopify',
			'short'      => 'Shopify',
			'eyebrow'    => 'Shopify Development',
			'title'      => 'Shopify stores designed to sell and simple to run',
			'lead'       => 'Store builds, theme customisation and integrations for brands and agencies that want a reliable Shopify storefront and smooth day-to-day operations.',
			'intro'      => 'Shopify gives you dependable commerce infrastructure. We focus on everything around it: a storefront that reflects your brand, product pages that answer buyer questions, and integrations that keep inventory, orders and marketing in sync.',
			'caps_title' => 'Shopify development capabilities',
			'caps'       => array(
				array( 'shopping-bag', 'Store development', 'New Shopify stores set up end to end, from theme and navigation to products, collections, shipping and payments.' ),
				array( 'pen-tool', 'Theme customisation', 'Online Store 2.0 sections and templates customised or built from scratch so your team can manage pages flexibly.' ),
				array( 'code', 'Custom functionality', 'Tailored product options, bundles, filters and checkout-adjacent features built with Liquid and JavaScript.' ),
				array( 'plug', 'App & API integrations', 'Connections to ERPs, inventory, fulfilment, reviews and marketing platforms using Shopify apps and APIs.' ),
				array( 'trending-up', 'Store optimisation', 'Faster pages, clearer product information and smoother journeys that make buying easier on every device.' ),
				array( 'wrench', 'Maintenance & support', 'Ongoing theme updates, app reviews, seasonal changes and troubleshooting when your team needs help.' ),
			),
			'tech'       => array( 'Shopify', 'Liquid', 'Online Store 2.0', 'Shopify APIs', 'JavaScript', 'Headless commerce' ),
			'portfolio'  => 'ecommerce',
			'faqs'       => array(
				array( 'Can you migrate our store to Shopify?', 'Yes. We plan product, customer and order data migration, set up redirects from your old URLs and test the new store before launch.' ),
				array( 'Do you customise existing themes or build new ones?', 'Both. Customising a quality theme is often the fastest route; a custom theme makes sense when your brand or features need more control.' ),
				array( 'Can you build custom Shopify functionality?', 'Yes, within what the Shopify platform allows. We use theme code, app extensions and APIs, and advise when an existing app is the better option.' ),
				array( 'Do you work on Shopify Plus stores?', 'Yes. Let us know which Plus features you use so we can plan the work around them.' ),
			),
		),
		'laravel-development'       => array(
			'key'        => 'laravel',
			'short'      => 'Laravel',
			'eyebrow'    => 'Laravel Development',
			'title'      => 'Custom web applications built on Laravel',
			'lead'       => 'Secure, scalable applications, APIs and internal business systems for companies whose processes do not fit off-the-shelf software.',
			'intro'      => 'Laravel is a mature PHP framework with strong conventions for security, testing and maintainability. We use it to build applications that model your processes accurately, integrate with the tools you already use and remain straightforward to extend.',
			'caps_title' => 'Laravel development capabilities',
			'caps'       => array(
				array( 'dashboard', 'Custom web applications', 'Portals, booking systems, marketplaces and workflow tools designed around how your organisation operates.' ),
				array( 'server', 'Backend architecture', 'Well-structured services, queues, scheduled jobs and caching designed for reliability as usage grows.' ),
				array( 'code', 'REST API development', 'Documented, versioned APIs that power web and mobile front ends or connect with partner systems.' ),
				array( 'database', 'Database design', 'Relational data models with sensible indexing, migrations and data integrity built in from the start.' ),
				array( 'plug', 'Third-party integrations', 'Payment providers, CRMs, accounting, email and messaging services connected through robust integrations.' ),
				array( 'shield', 'Security & performance', 'Authentication, role-based access, input validation and performance profiling handled as standard.' ),
			),
			'extra'      => array(
				'title' => 'Admin dashboards and business systems',
				'text'  => 'Many projects need a clear back office. We build admin panels and dashboards that give your team the data and controls they use every day, with permissions that match each role.',
				'items' => array( 'Role-based access for staff and partners', 'Reporting views and data exports', 'Audit trails for important actions', 'Responsive layouts for use on the move' ),
			),
			'tech'       => array( 'Laravel', 'PHP', 'MySQL', 'REST APIs', 'Queues & jobs', 'React', 'Livewire' ),
			'portfolio'  => 'web-application',
			'faqs'       => array(
				array( 'When is Laravel the right choice?', 'Laravel suits projects with custom business logic, user accounts, integrations or data processing that a CMS would struggle to handle cleanly.' ),
				array( 'Can you work on an existing Laravel application?', 'Yes. We review the codebase, dependencies and hosting first, then propose a plan for fixes, upgrades or new features.' ),
				array( 'Do you build the front end as well?', 'Yes. We can build interfaces with Blade, Livewire or a separate React or Next.js front end consuming your Laravel API.' ),
				array( 'Who owns the code?', 'Ownership terms are agreed in the contract before work begins. Typically, the client owns the project code once it is paid for.' ),
			),
		),
		'react-nextjs-development'  => array(
			'key'        => 'react',
			'short'      => 'React or Next.js',
			'eyebrow'    => 'React & Next.js Development',
			'title'      => 'Modern front ends with React and Next.js',
			'lead'       => 'Responsive, accessible interfaces and Next.js applications that load quickly, rank well and are built on a component architecture your team can maintain.',
			'intro'      => 'React and Next.js are well suited to products and marketing sites that need rich interactivity, strong performance and flexible data sources. We focus on component structure, rendering strategy and accessibility so the front end stays fast as features are added.',
			'caps_title' => 'React & Next.js capabilities',
			'caps'       => array(
				array( 'atom', 'React development', 'Reusable component libraries, state management and interactive interfaces for web applications and dashboards.' ),
				array( 'rocket', 'Next.js applications', 'Marketing sites and applications using server rendering, static generation and the App Router where appropriate.' ),
				array( 'smartphone', 'Responsive front ends', 'Layouts that work from small phones to large screens, built from your designs with pixel-level care.' ),
				array( 'plug', 'API integration', 'Front ends connected to REST and GraphQL APIs, headless CMS platforms and commerce back ends.' ),
				array( 'gauge', 'Performance & rendering', 'Image optimisation, code splitting and caching strategies chosen to improve real-world loading speed.' ),
				array( 'layers', 'Modern architecture', 'Typed, well-organised codebases with clear conventions, linting and documentation for future developers.' ),
			),
			'tech'       => array( 'React', 'Next.js', 'TypeScript', 'JavaScript', 'Tailwind CSS', 'REST & GraphQL', 'Vercel-ready builds' ),
			'portfolio'  => 'web-application',
			'faqs'       => array(
				array( 'Should we use Next.js or plain React?', 'Next.js is usually the better choice for public sites that need SEO and fast first loads. Plain React can suit internal tools that sit behind a login.' ),
				array( 'Can you work from our designs in Figma?', 'Yes. We build directly from Figma files and raise questions early where interactions or responsive states are not yet defined.' ),
				array( 'Do you write TypeScript?', 'Yes, we recommend TypeScript for most new React and Next.js projects because it makes larger codebases easier to maintain.' ),
				array( 'Can you connect the front end to our existing back end?', 'Yes. We integrate with existing REST or GraphQL APIs, or build a Laravel API if one is needed.' ),
			),
		),
		'headless-cms-development'  => array(
			'key'        => 'headless',
			'short'      => 'headless CMS',
			'eyebrow'    => 'Sanity CMS & Headless CMS',
			'title'      => 'Headless CMS solutions with Sanity and Next.js',
			'lead'       => 'Structured content, flexible editing and fast front ends for organisations that publish across several channels or need more freedom than a traditional CMS provides.',
			'intro'      => 'A headless CMS separates content from presentation. Editors work in a tailored studio, while content is delivered through APIs to websites, apps and other channels. Sanity is our preferred platform for its customisable studio and real-time collaboration.',
			'caps_title' => 'Headless CMS capabilities',
			'caps'       => array(
				array( 'layers', 'Headless CMS architecture', 'Guidance on when headless is the right fit and how to structure content, hosting and preview workflows.' ),
				array( 'pen-tool', 'Sanity CMS development', 'Customised Sanity Studio configurations with tailored inputs, validation and editor-friendly layouts.' ),
				array( 'database', 'Custom content models', 'Structured schemas that describe your content clearly, so it can be reused across pages and channels.' ),
				array( 'rocket', 'Next.js integration', 'Next.js front ends with live preview, incremental revalidation and fast, SEO-friendly pages.' ),
				array( 'plug', 'API-driven content delivery', 'GROQ and GraphQL queries that deliver content efficiently to websites, apps and third-party services.' ),
				array( 'swap', 'Migration & implementation', 'Content migration from WordPress or other platforms, with mapping, clean-up and redirects planned.' ),
			),
			'extra'      => array(
				'title' => 'Content workflow optimisation',
				'text'  => 'A headless CMS is only as good as the editing experience. We design workflows around how your team actually publishes.',
				'items' => array( 'Live preview of drafts before publishing', 'Reusable content blocks and references', 'Validation rules that prevent broken pages', 'Roles and permissions for contributors' ),
			),
			'tech'       => array( 'Sanity', 'GROQ', 'Next.js', 'React', 'TypeScript', 'GraphQL', 'Portable Text' ),
			'portfolio'  => 'headless',
			'faqs'       => array(
				array( 'What is a headless CMS?', 'It is a content management system that stores and manages content but does not control how it is displayed. Content is delivered through an API to any front end.' ),
				array( 'Is headless right for every website?', 'No. For many brochure sites a well-built WordPress site is simpler. Headless suits multi-channel publishing, complex content or teams that want a modern front-end stack.' ),
				array( 'Can editors still preview pages?', 'Yes. We set up live preview so editors can see changes in the real site design before publishing.' ),
				array( 'Can you move our content from WordPress to Sanity?', 'Yes. We map existing content to new schemas, migrate it with scripts and set up redirects to protect search visibility.' ),
			),
		),
	);
}

/**
 * FAQ page content, grouped by topic.
 */
function bwi_faq_groups() {
	return array(
		'Services'               => array(
			array( 'What services does Be With Innovations provide?', 'We provide WordPress, Shopify, Laravel, React and Next.js, and headless CMS development, along with API integrations and ongoing maintenance and support.' ),
			array( 'Do you also provide design?', 'We can design interfaces as part of a project, and we also build from designs supplied by you or your agency.' ),
			array( 'Who do you typically work with?', 'We work with growing businesses and with digital agencies, design studios and consultants who need a dependable development partner.' ),
		),
		'Project engagement'     => array(
			array( 'How do I start a project?', 'Send an enquiry through the contact form with a short description of your goals. We will reply to arrange a call and discuss scope, timeline and budget.' ),
			array( 'How do you price projects?', 'Defined projects are quoted at a fixed price after discovery. Ongoing work is billed as monthly capacity or on an agreed hourly basis.' ),
			array( 'Do you sign NDAs?', 'Yes. We are happy to sign a non-disclosure agreement before you share confidential details.' ),
		),
		'Development process'    => array(
			array( 'What does your development process look like?', 'Every project moves through discovery, planning, design, development, testing and delivery, with demos and checkpoints along the way.' ),
			array( 'How do you test before launch?', 'We test functionality, forms, responsive layouts across common devices and browsers, performance and accessibility basics on a staging site.' ),
		),
		'Technology stack'       => array(
			array( 'Which technologies do you work with?', 'Our core stack includes WordPress, WooCommerce, Shopify, Laravel, PHP, MySQL, React, Next.js, TypeScript and Sanity.' ),
			array( 'Can you recommend the right platform for us?', 'Yes. We recommend a platform based on your content, features, budget and team, not on a preferred tool.' ),
		),
		'Agency partnerships'    => array(
			array( 'Do you offer white-label development?', 'Yes. We can work under your agency brand, communicate through your channels and remain invisible to your clients.' ),
			array( 'Can you support us at short notice?', 'Where capacity allows, yes. For predictable workloads we recommend reserving monthly capacity so a developer is always available.' ),
		),
		'Communication'          => array(
			array( 'How will we communicate during a project?', 'We agree a communication channel at the start, such as email, Slack or your project management tool, and share regular progress updates.' ),
			array( 'Do you work with clients in different time zones?', 'Yes. We work with international clients and agree overlapping hours for calls and updates at the start of each engagement.' ),
		),
		'Maintenance and support' => array(
			array( 'Do you provide support after launch?', 'Yes. We offer maintenance plans that cover updates, backups, monitoring, fixes and small improvements.' ),
			array( 'Can you maintain a site you did not build?', 'Yes. We begin with a technical review and then take over maintenance once any urgent issues are addressed.' ),
		),
	);
}

/**
 * Overview-level FAQs for the Services page.
 */
function bwi_services_faqs() {
	return array(
		array( 'Which platform should I choose?', 'It depends on your content, features and team. WordPress suits content-led sites, Shopify suits online stores, Laravel suits custom applications and headless CMS suits multi-channel publishing. We will recommend the best fit during discovery.' ),
		array( 'Can you work with our existing website or codebase?', 'Yes. We start with a technical review so we understand the current setup before proposing changes.' ),
		array( 'Do you provide ongoing maintenance?', 'Yes. Maintenance and support can be added to any project, or arranged on its own for sites that are already live.' ),
		array( 'How long does a typical project take?', 'Timelines depend on scope. After discovery we provide a schedule with milestones so you know what to expect.' ),
	);
}

/**
 * Agency partnership FAQs.
 */
function bwi_agency_faqs() {
	return array(
		array( 'Will our clients know you are involved?', 'Not unless you want them to. In white-label engagements we work under your brand and communicate only with your team, or with your clients using your agency identity.' ),
		array( 'How do you handle confidentiality?', 'We are happy to sign an NDA before any project details are shared, and we do not publish white-label work in our portfolio.' ),
		array( 'Can you work inside our tools and processes?', 'Yes. We can work in your repositories, project management tools and communication channels and follow your coding standards.' ),
		array( 'What if we only need help occasionally?', 'Overflow support is available on a project-by-project basis. If your needs become regular, reserved monthly capacity is usually more cost-effective.' ),
		array( 'Do you work from our designs?', 'Yes. Most agency partners provide approved designs in Figma or a similar tool, and we build them accurately and responsively.' ),
	);
}

/**
 * Portfolio project types (taxonomy terms).
 */
function bwi_project_types() {
	return array(
		'business-website' => 'Business Websites',
		'ecommerce'        => 'E-commerce',
		'web-application'  => 'Web Applications',
		'headless'         => 'Headless CMS',
	);
}

/**
 * Concept and demo projects used to seed the portfolio.
 * These are not client projects and are labelled as such on the site.
 */
function bwi_seed_projects() {
	return array(
		array(
			'slug'     => 'summit-trails-travel-website',
			'title'    => 'Summit Trails – Travel Business Website',
			'type'     => 'business-website',
			'status'   => 'Concept project',
			'image'    => 'project-business.svg',
			'tech'     => 'WordPress, Custom theme, Gutenberg blocks, PHP',
			'summary'  => 'A content-led website concept for an outdoor travel operator, built as a custom WordPress theme with flexible page blocks.',
			'problem'  => 'Travel operators often rely on generic templates that make tours hard to compare and difficult for staff to update. Enquiries arrive with missing details, which slows down follow-up.',
			'solution' => 'This concept uses a custom WordPress theme with structured tour content, reusable blocks for itineraries and highlights, and an enquiry form that captures dates, group size and preferences.',
			'features' => "Structured tour pages with itineraries and key facts\nReusable content blocks for marketing pages\nEnquiry form with trip-specific fields\nResponsive image galleries\nPerformance-focused theme with minimal plugins",
		),
		array(
			'slug'     => 'hearth-kitchen-essentials-store',
			'title'    => 'Hearth & Co. – Kitchen Essentials Store',
			'type'     => 'ecommerce',
			'status'   => 'Demo',
			'image'    => 'project-ecommerce.svg',
			'tech'     => 'Shopify, Liquid, Online Store 2.0, JavaScript',
			'summary'  => 'A Shopify storefront demo for a premium kitchenware brand, focusing on clear product information and a smooth path to checkout.',
			'problem'  => 'Premium products need detailed information and strong imagery to justify their price, yet product pages are often cluttered and hard to scan on mobile.',
			'solution' => 'The demo uses customised Online Store 2.0 sections for product storytelling, organised specifications, bundled accessories and a simplified mobile cart.',
			'features' => "Custom product page sections\nCollection filtering by category and material\nProduct bundles and accessory suggestions\nMobile-first cart and navigation\nEditable homepage sections for campaigns",
		),
		array(
			'slug'     => 'operations-admin-dashboard',
			'title'    => 'Operations Admin Dashboard',
			'type'     => 'web-application',
			'status'   => 'Demo',
			'image'    => 'project-dashboard.svg',
			'tech'     => 'Laravel, React, MySQL, REST API',
			'summary'  => 'A demo admin dashboard that brings orders, customers and performance metrics into one secure, role-based interface.',
			'problem'  => 'Operations teams frequently work across spreadsheets and disconnected tools, which makes reporting slow and increases the risk of errors.',
			'solution' => 'The demo pairs a Laravel API with a React interface. Data is centralised, permissions are role-based and key metrics are presented in clear, filterable views.',
			'features' => "Role-based access for different teams\nFilterable tables with CSV export\nKPI cards and trend charts\nActivity log for important changes\nREST API ready for further integrations",
		),
		array(
			'slug'     => 'northwind-journal-headless-publication',
			'title'    => 'Northwind Journal – Headless Publication',
			'type'     => 'headless',
			'status'   => 'Concept project',
			'image'    => 'project-headless.svg',
			'tech'     => 'Sanity, Next.js, TypeScript, GROQ',
			'summary'  => 'A headless publishing concept that combines a tailored Sanity Studio with a fast Next.js front end and live preview.',
			'problem'  => 'Editorial teams need to publish quickly across several formats, but traditional page-based CMS setups make content reuse difficult.',
			'solution' => 'Content is modelled as structured articles, authors and topics in Sanity, then delivered to a statically generated Next.js site with on-demand revalidation.',
			'features' => "Structured article, author and topic schemas\nLive preview of drafts\nOn-demand revalidation after publishing\nReusable content references\nAccessible, fast-loading article templates",
		),
		array(
			'slug'     => 'appointment-booking-platform',
			'title'    => 'Appointment Booking Platform',
			'type'     => 'web-application',
			'status'   => 'Concept project',
			'image'    => 'project-booking.svg',
			'tech'     => 'Laravel, REST API, React, MySQL',
			'summary'  => 'A booking platform concept for service businesses, with real-time availability, reminders and a staff schedule view.',
			'problem'  => 'Service businesses that take bookings by phone and email lose time on scheduling and see more missed appointments.',
			'solution' => 'This concept provides online booking against real staff availability, automated email reminders and a simple back office for managing appointments.',
			'features' => "Availability-based booking calendar\nAutomated confirmation and reminder emails\nStaff schedules and service durations\nCustomer booking history\nAPI for future mobile apps",
		),
		array(
			'slug'     => 'studio-website-agency-workflow',
			'title'    => 'Studio Website – Agency Build Workflow',
			'type'     => 'business-website',
			'status'   => 'Concept project',
			'image'    => 'project-agency.svg',
			'tech'     => 'WordPress, Gutenberg blocks, PHP, JavaScript',
			'summary'  => 'A concept showing how we turn an agency’s approved design into a block-based WordPress build ready for client handover.',
			'problem'  => 'Agencies need development partners who can match approved designs precisely and deliver sites their clients can edit without breaking the layout.',
			'solution' => 'The concept demonstrates a design-to-build workflow: a component inventory from the design file, custom blocks with locked styling and a handover guide for the end client.',
			'features' => "Pixel-accurate build from design files\nCustom blocks with controlled styling options\nStaging review with annotated feedback\nClient editing guide at handover\nWhite-label delivery under the agency brand",
		),
	);
}

/* ==========================================================================
   Khagrachari District Bar Association: scripts.js
   One file for every page. Each page sets <body data-view="..."> and only
   the matching initializer runs.

   ========================================================================== */

(function () {
'use strict';

/* ==========================================================================
   1. THEME: Light / Dark / Auto
   ========================================================================== */

const mq = window.matchMedia('(prefers-color-scheme: dark)');

const THEME_ICONS = {
    light: 'bi-sun-fill',
    dark: 'bi-moon-stars-fill',
    auto: 'bi-circle-half'
};

const savedMode = () => {
    try {
        return localStorage.getItem('theme') || 'auto';
    } catch (e) {
        return 'auto';
    }
};

function applyTheme(mode) {
    document.documentElement.setAttribute(
        'data-bs-theme',
        mode === 'auto'
            ? (mq.matches ? 'dark' : 'light')
            : mode
    );

    const icon = document.getElementById('themeIcon');

    if (icon) {
        icon.className = 'bi ' + THEME_ICONS[mode];
    }

    document.querySelectorAll('[data-theme]').forEach(button => {
        button.classList.toggle(
            'active',
            button.dataset.theme === mode
        );
    });
}

applyTheme(savedMode());

function initTheme() {
    document.querySelectorAll('[data-theme]').forEach(button => {
        button.addEventListener('click', () => {
            const mode = button.dataset.theme;

            try {
                localStorage.setItem('theme', mode);
            } catch (e) {
                /* Storage unavailable */
            }

            applyTheme(mode);
        });
    });

    if (mq.addEventListener) {
        mq.addEventListener('change', () => {
            if (savedMode() === 'auto') {
                applyTheme('auto');
            }
        });
    } else {
        mq.addListener(() => {
            if (savedMode() === 'auto') {
                applyTheme('auto');
            }
        });
    }

    applyTheme(savedMode());
}

/* ==========================================================================
   2. DATA
   ========================================================================== */

/* Executive committees: first term is the present committee */

const roles = [
    "President",
    "Vice President",
    "Vice President",
    "General Secretary",
    "Joint Secretary",
    "Treasurer",
    "Office Secretary",
    "Library Secretary",
    "Legal Aid Secretary",
    "Cultural Secretary",
    "Executive Member",
    "Executive Member"
];

const terms = [
    {
        id: "2026-2027",
        label: "2026–2027",
        present: true,
        names: [
            "Md. Abdul Karim",
            "Rehana Parvin",
            "Kamal Hossain",
            "Shahidul Islam",
            "Tanvir Ahmed",
            "Nasrin Akter",
            "Mizanur Rahman",
            "Sabbir Hossain",
            "Joy Chakma",
            "Farhana Yasmin",
            "Mahmud Alam",
            "Sharmin Sultana"
        ]
    },
    {
        id: "2024-2025",
        label: "2024–2025",
        names: [
            "Abdus Salam Khan",
            "Nurul Haque",
            "Sushil Tripura",
            "Jahangir Alam",
            "Ratan Chakma",
            "Shirin Akter",
            "Monir Hossain",
            "Habibur Rahman",
            "Anwara Begum",
            "Pradip Chakma"
        ]
    },
    {
        id: "2022-2023",
        label: "2022–2023",
        names: [
            "Mohan Lal Chakma",
            "Delwar Hossain",
            "Salma Khatun",
            "Faruk Ahmed",
            "Biplob Tripura",
            "Nasima Akter",
            "Rafiqul Islam",
            "Sanjib Chakma",
            "Yasmin Ara",
            "Alamgir Kabir"
        ]
    },
    {
        id: "2020-2021",
        label: "2020–2021",
        names: [
            "Anisur Rahman",
            "Kalpana Chakma",
            "Shamsul Alam",
            "Moinul Hasan",
            "Dipak Tripura",
            "Rokeya Begum",
            "Jashim Uddin",
            "Tarek Mahmud",
            "Mitu Akter"
        ]
    },
    {
        id: "2018-2019",
        label: "2018–2019",
        names: [
            "Golam Mostafa",
            "Bimal Chakma",
            "Aminul Islam",
            "Sahidul Haque",
            "Nirmal Tripura",
            "Hosne Ara",
            "Bashir Ahmed",
            "Kabir Hossain",
            "Rina Chakma"
        ]
    },
    {
        id: "2016-2017",
        label: "2016–2017",
        names: [
            "Abul Kalam",
            "Sunil Kanti Chakma",
            "Mosharraf Hossain",
            "Nazrul Islam",
            "Tapan Tripura",
            "Shahana Parvin",
            "Idris Ali",
            "Kawsar Ahmed",
            "Lipi Akter"
        ]
    }
];

/* Founders and Digitalization Committee: [name, designation, photo] */

const founders = [
    ["এডভোকেট খুরশীদ আলম", "Founder", null],
    ["এডভোকেট শহীদ উল্লাহ ভূঁইয়া", "Founder", null],
    ["এডভোকেট নাসির উদ্দিন আহমেদ", "Founder", null],
    ["এডভোকেট আলী নূর", "Founder", null],
    ["এডভোকেট মোহাম্মদ গিয়াস উদ্দিন", "Founder", null],
    ["এডভোকেট আবুল হোসেন", "Founder", null],
    ["এডভোকেট মঞ্জুর মোর্শেদ ভূঁইয়া", "Founder", null],
    ["এডভোকেট তৈয়ব আলী", "Founder", null],
    ["এডভোকেট মহিউদ্দিন কবীর", "Founder", null],
    ["এডভোকেট কামাল উদ্দিন মজুমদার", "Founder", null],
    ["এডভোকেট রতন কুমার দে", "Founder", null],
    ["এডভোকেট ফিরোজুল আলম চৌধুরী", "Founder", null],
    [
        "এডভোকেট মোঃ আঃ মালেক",
        "Founder",
        "/assets/images/association-people/adv-abdul-malek-mintu.jpg"
    ],
    ["এডভোকেট আশুতোষ চাকমা", "Founder", null]
];

const digital = [
    [
        "Adv. Md. Abdul Malek",
        "Advisor",
        "/assets/images/association-people/adv-abdul-malek-mintu.jpg"
    ],
    [
        "Adv. Shaikh Md. Jamal Hossain Siddiky",
        "Advisor",
        "/assets/images/association-people/adv-shaikh-md-jamal-hossain-siddiky.jpg"
    ],
    [
        "Adv. Karim Ulla",
        "Convener",
        "/assets/images/association-people/karim_ulla.jpg"
    ],
    [   
        "Adv. Md. Shazahan", 
        "Member", 
        "/assets/images/association-people/md-shazahan.jpg"
    ],
    [   "Adv. Md. Robiul Islam", 
        "Member", 
        "/assets/images/association-people/Md_Robiul_Islam.jpg"
    ],
    [   "Adv. Faruk Ahmmed", 
        "Member", 
        "/assets/images/association-people/Faruk_Ahmmed.jpg"
    ],
];

/* Articles and authors */

const authors = {
    "rehana": {
        "name": "Adv. Rehana Parvin",
        "role": "Vice President and Advocate, Khagrachari District Bar Association",
        "bio": "Rehana Parvin practises criminal and family law and mentors junior advocates through the Bar’s training programme."
    },
    "tanvir": {
        "name": "Adv. Tanvir Ahmed",
        "role": "Joint Secretary and Advocate, Khagrachari District Bar Association",
        "bio": "Tanvir Ahmed practises commercial and civil law and convenes the Association’s digitalization committee."
    },
    "joy": {
        "name": "Adv. Joy Chakma",
        "role": "Legal Aid Secretary and Advocate, Khagrachari District Bar Association",
        "bio": "Joy Chakma focuses on land and customary-law matters and coordinates the Bar’s legal aid clinics."
    },
    "karim": {
        "name": "Adv. Md. Abdul Karim",
        "role": "President, Khagrachari District Bar Association",
        "bio": "Md. Abdul Karim has practised before the district courts for decades and leads the Association’s work on professional ethics."
    },
    "nasrin": {
        "name": "Adv. Nasrin Akter",
        "role": "Treasurer and Advocate, Khagrachari District Bar Association",
        "bio": "Nasrin Akter works on women’s and children’s rights and consumer matters and volunteers in the legal aid clinic."
    },
    "kamal": {
        "name": "Adv. Kamal Hossain",
        "role": "Vice President and Advocate, Khagrachari District Bar Association",
        "bio": "Kamal Hossain practises civil litigation and mediation and trains advocates in courtroom skills."
    }
};

const articles = [
    {
        "id": 1,
        "title": "Understanding bail jurisprudence in practice",
        "cat": "Criminal Law",
        "author": "rehana",
        "date": "2026-10-24",
        "icon": "bi-journal-text",
        "excerpt": "Bail sits at the meeting point of two principles: the presumption of innocence and the court’s duty to protect society. For many accused persons in our district, the first hearing decides how the next months of their life will look.",
        "body": "<p class=\"lead-p\">Bail sits at the meeting point of two principles: the presumption of innocence and the court’s duty to protect society. For many accused persons in our district, the first hearing decides how the next months of their life will look.</p><h2>What the court weighs</h2><p>Courts generally consider the seriousness of the allegation, the material placed before them, the risk that the accused may flee or tamper with evidence, and the time already spent in custody. A well-prepared application speaks to each of these points directly rather than relying on general pleas.</p><blockquote>A bail hearing is short, but a good application is built long before the hearing begins.</blockquote><h3>Practical preparation</h3><p>Collect the accused’s residence and family details and documents showing ties to the community. Present a clear, honest summary of the facts, and be ready to propose reasonable conditions.</p>"
    },
    {
        "id": 2,
        "title": "Digital evidence and the courtroom",
        "cat": "Evidence & Technology",
        "author": "tanvir",
        "date": "2026-10-09",
        "icon": "bi-laptop",
        "excerpt": "Phone recordings, messages, photographs and call records now appear in ordinary cases, not only specialist ones. Advocates on both sides need to understand how such material is collected, preserved and proved.",
        "body": "<p class=\"lead-p\">Phone recordings, messages, photographs and call records now appear in ordinary cases, not only specialist ones. Advocates on both sides need to understand how such material is collected, preserved and proved.</p><h2>Authenticity comes first</h2><p>Before the content is argued about, the court must be satisfied that the material is genuine and unaltered. Questions about source, custody, the device used and any copies made are therefore central.</p><blockquote>The strength of electronic evidence lies less in what it shows and more in how it was handled.</blockquote><h3>Tips for the chamber</h3><p>Record who obtained the material and when, keep the original device or file safe, and avoid editing or forwarding it unnecessarily. When challenging such evidence, examine the chain of custody carefully.</p>"
    },
    {
        "id": 3,
        "title": "Land disputes in hill districts: a practical guide",
        "cat": "Land Law",
        "author": "joy",
        "date": "2026-09-27",
        "icon": "bi-map",
        "excerpt": "Few matters occupy hill-district advocates more than questions of land, where records, possession and long-standing community practice do not always line up neatly.",
        "body": "<p class=\"lead-p\">Few matters occupy hill-district advocates more than questions of land, where records, possession and long-standing community practice do not always line up neatly.</p><h2>Start with the documents</h2><p>Collect every available record: deeds, mutation papers, survey records, rent receipts and tax payments. Note any gaps and any differences between names, plot numbers or areas across documents.</p><blockquote>In land cases, the paper trail is the case.</blockquote><h3>Consider the wider context</h3><p>Ask how the land has actually been used and by whom, and whether customary arrangements or local authorities hold relevant information. Early, honest advice about the strengths and gaps in a client’s papers saves time and cost for everyone.</p>"
    },
    {
        "id": 4,
        "title": "Legal aid: how citizens can access free representation",
        "cat": "Legal Aid",
        "author": "nasrin",
        "date": "2026-09-14",
        "icon": "bi-people",
        "excerpt": "Justice should not depend on a person’s ability to pay. Legal aid exists so that people with limited means can still be heard, advised and represented.",
        "body": "<p class=\"lead-p\">Justice should not depend on a person’s ability to pay. Legal aid exists so that people with limited means can still be heard, advised and represented.</p><h2>Who can ask for help</h2><p>Eligibility and procedures are set by the relevant legal aid authorities and are generally directed at people who cannot afford a lawyer. Citizens can ask the District Legal Aid Committee or approach our Bar Association’s legal aid committee for guidance on where to start.</p><blockquote>Access to a lawyer is the first step toward access to justice.</blockquote><h3>How advocates can help</h3><p>Volunteer for the clinic roster, explain the process in plain language, and help applicants gather their documents. Even a single hour of clear advice can change the course of a person’s case.</p>"
    },
    {
        "id": 5,
        "title": "Mediation and alternative dispute resolution",
        "cat": "Civil Law",
        "author": "kamal",
        "date": "2026-09-01",
        "icon": "bi-chat-left-text",
        "excerpt": "Not every dispute needs a full trial. Mediation and other forms of alternative dispute resolution can settle matters faster, at lower cost and with less damage to relationships.",
        "body": "<p class=\"lead-p\">Not every dispute needs a full trial. Mediation and other forms of alternative dispute resolution can settle matters faster, at lower cost and with less damage to relationships.</p><h2>Where it works best</h2><p>Family property questions, neighbour and boundary disagreements, and many commercial claims are often well suited to a negotiated settlement, particularly where the parties must continue to live or work alongside each other.</p><blockquote>A settlement both sides can live with is often worth more than a judgment one side must endure.</blockquote><h3>The advocate’s role</h3><p>Explain the options candidly, prepare the client for realistic outcomes, and make sure any agreement is clearly written and properly recorded so that it can be relied on later.</p>"
    },
    {
        "id": 6,
        "title": "Professional ethics for the young advocate",
        "cat": "Professional Ethics",
        "author": "karim",
        "date": "2026-08-19",
        "icon": "bi-shield-check",
        "excerpt": "A young advocate’s reputation begins long before the first big case. It is built in small, daily choices about honesty, preparation and respect.",
        "body": "<p class=\"lead-p\">A young advocate’s reputation begins long before the first big case. It is built in small, daily choices about honesty, preparation and respect.</p><h2>Core duties</h2><p>Be truthful with the court, loyal to your client within the law, courteous to colleagues and careful with client money and confidences. These duties are not obstacles to good advocacy; they are what make it trustworthy.</p><blockquote>Your name is the only chamber you carry everywhere.</blockquote><h3>Habits worth building</h3><p>Prepare every file fully, never overpromise results, respect court time, and ask a senior colleague when in doubt. The Bar’s mentoring programme exists precisely for this.</p>"
    },
    {
        "id": 7,
        "title": "Writing a clear plaint: common drafting mistakes",
        "cat": "Legal Drafting",
        "author": "rehana",
        "date": "2026-08-05",
        "icon": "bi-pencil-square",
        "excerpt": "A plaint is often the first document a judge reads about a client’s case. A clear one sets the tone; a muddled one is difficult to repair.",
        "body": "<p class=\"lead-p\">A plaint is often the first document a judge reads about a client’s case. A clear one sets the tone; a muddled one is difficult to repair.</p><h2>Common mistakes</h2><p>Typical problems include mixing facts with arguments, leaving out dates or descriptions of property, unclear relief sought, and attaching documents that are not referred to anywhere in the text.</p><blockquote>Plead facts, not feelings, and say plainly what you want the court to do.</blockquote><h3>A simple checklist</h3><p>State the parties and their addresses, set out facts in numbered paragraphs in order, identify the cause of action and the court’s jurisdiction, and list the relief sought precisely.</p>"
    },
    {
        "id": 8,
        "title": "Protecting women and children: the role of the local Bar",
        "cat": "Human Rights",
        "author": "nasrin",
        "date": "2026-07-22",
        "icon": "bi-heart",
        "excerpt": "Local Bars are well placed to support women and children who face violence or exploitation, because advocates see these problems first-hand and know the local institutions.",
        "body": "<p class=\"lead-p\">Local Bars are well placed to support women and children who face violence or exploitation, because advocates see these problems first-hand and know the local institutions.</p><h2>Practical support</h2><p>Advocates can explain available legal protections, help victims reach the right authorities and support services, and ensure that their dignity and privacy are respected during proceedings.</p><blockquote>Protection begins with someone willing to listen and to explain the options clearly.</blockquote><h3>What our Bar can do</h3><p>Maintain a list of volunteer advocates, build links with local support organisations, and organise awareness sessions in schools and communities across the district.</p>"
    },
    {
        "id": 9,
        "title": "Cheque dishonour cases: what every litigant should know",
        "cat": "Commercial Law",
        "author": "tanvir",
        "date": "2026-07-08",
        "icon": "bi-cash-coin",
        "excerpt": "A dishonoured cheque can quickly turn a business arrangement into a legal dispute, and strict time limits often apply.",
        "body": "<p class=\"lead-p\">A dishonoured cheque can quickly turn a business arrangement into a legal dispute, and strict time limits often apply.</p><h2>Act promptly</h2><p>The law on dishonoured cheques sets out steps and deadlines for notices and complaints. Missing a step can weaken an otherwise sound case, so people should seek advice as soon as the cheque is returned.</p><blockquote>In cheque matters, timing is often the difference between a strong case and a lost one.</blockquote><h3>Keep these documents</h3><p>Preserve the original cheque, the bank’s return memo, the written demand notice with proof of delivery, and any records of the underlying transaction.</p>"
    },
    {
        "id": 10,
        "title": "Customary law and statutory law in the hill districts",
        "cat": "Land Law",
        "author": "joy",
        "date": "2026-06-25",
        "icon": "bi-book",
        "excerpt": "In the hill districts, statutory law and customary practice exist side by side. Understanding where they meet is part of everyday advocacy.",
        "body": "<p class=\"lead-p\">In the hill districts, statutory law and customary practice exist side by side. Understanding where they meet is part of everyday advocacy.</p><h2>Respecting both systems</h2><p>Customary institutions play an important role in community life, while courts apply the law of the land. Good practice means listening carefully to how a community understands its own arrangements while advising clients about their rights under the statutes.</p><blockquote>Justice is strongest when people recognise it as theirs.</blockquote><h3>Working together</h3><p>Advocates can build trust by explaining court procedures to community leaders, learning local practices respectfully, and helping clients present customary evidence clearly when it is relevant.</p>"
    },
    {
        "id": 11,
        "title": "Preparing a witness for cross-examination",
        "cat": "Court Practice",
        "author": "kamal",
        "date": "2026-06-11",
        "icon": "bi-mic",
        "excerpt": "Many cases turn on how a witness holds up under questioning. Preparing a witness is not about changing their account; it is about helping them tell it clearly.",
        "body": "<p class=\"lead-p\">Many cases turn on how a witness holds up under questioning. Preparing a witness is not about changing their account; it is about helping them tell it clearly.</p><h2>Explain the process</h2><p>Walk the witness through the courtroom, who will ask questions and in what order. Many witnesses are simply afraid of the unknown, and familiarity reduces that fear.</p><blockquote>The best preparation teaches a witness to listen carefully and answer only what is asked.</blockquote><h3>Ethical limits</h3><p>Never coach a witness to say something untrue. Encourage honesty, calm answers and a willingness to say “I do not remember” when that is the truth.</p>"
    },
    {
        "id": 12,
        "title": "Going digital: what e-filing could mean for district courts",
        "cat": "Court Reform",
        "author": "tanvir",
        "date": "2026-05-28",
        "icon": "bi-cloud-upload",
        "excerpt": "Digital filing promises faster access, fewer lost papers and less travel for litigants in remote areas, but it needs careful planning to work well.",
        "body": "<p class=\"lead-p\">Digital filing promises faster access, fewer lost papers and less travel for litigants in remote areas, but it needs careful planning to work well.</p><h2>What districts need</h2><p>Reliable connectivity, trained staff, clear rules on electronic signatures and records, and training for advocates are all part of a realistic transition.</p><blockquote>Technology should make the court easier to reach, not harder.</blockquote><h3>How the Bar can help</h3><p>Our digitalization committee is working on member records and notices as a first step, and will share what it learns with others in the profession.</p>"
    },
    {
        "id": 13,
        "title": "Consumer rights: filing a complaint step by step",
        "cat": "Consumer Law",
        "author": "nasrin",
        "date": "2026-05-14",
        "icon": "bi-bag-check",
        "excerpt": "Consumers often hesitate to complain because the process seems complicated. A clear, step-by-step approach can make it much more manageable.",
        "body": "<p class=\"lead-p\">Consumers often hesitate to complain because the process seems complicated. A clear, step-by-step approach can make it much more manageable.</p><h2>Before filing</h2><p>Collect receipts, warranties, messages and photographs, and first write to the seller or service provider describing the problem and the remedy you want. Keep copies of everything.</p><blockquote>A well-documented complaint is half the remedy.</blockquote><h3>Where to go next</h3><p>If the seller does not respond, the consumer protection law provides complaint routes to the relevant authorities. An advocate can help identify the correct forum and prepare the complaint.</p>"
    }
];

/* ==========================================================================
   3. HELPERS
   ========================================================================== */

const $ = id => document.getElementById(id);

const esc = s => String(s).replace(/[&<>"']/g, c => ({
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#39;'
}[c]));

const parseDate = d => new Date(d + 'T00:00:00');

const fmtLong = d => parseDate(d).toLocaleDateString('en-GB', {
    day: 'numeric',
    month: 'long',
    year: 'numeric'
});

const today = (() => {
    const t = new Date();
    t.setHours(0, 0, 0, 0);
    return t;
})();

/* Placeholder portrait generated as SVG */

function avatar(name) {
    const ini = name
        .replace(/^(Late |Adv\. |Md\. )+/, '')
        .split(' ')
        .map(w => w[0])
        .slice(0, 2)
        .join('');

    const svg = `
        <svg xmlns="http://www.w3.org/2000/svg" width="200" height="200">
            <defs>
                <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
                    <stop offset="0" stop-color="#1c3a66"/>
                    <stop offset="1" stop-color="#0c1e3a"/>
                </linearGradient>
            </defs>
            <rect width="200" height="200" fill="url(#g)"/>
            <circle cx="100" cy="78" r="34" fill="#b8935a" opacity=".35"/>
            <path d="M30 200c6-48 40-64 70-64s64 16 70 64z" fill="#b8935a" opacity=".35"/>
            <text x="100" y="116" font-family="Georgia,serif" font-size="52"
                  fill="#d4b480" text-anchor="middle">${ini}</text>
        </svg>
    `;

    return 'data:image/svg+xml;utf8,' + encodeURIComponent(svg);
}

/* Page numbers with ellipses */

function pageItems(cur, total) {
    const set = new Set(
        [1, total, cur - 1, cur, cur + 1]
            .filter(p => p >= 1 && p <= total)
    );

    const out = [];
    let prev = 0;

    [...set].sort((a, b) => a - b).forEach(p => {
        if (p - prev > 1) {
            out.push('…');
        }

        out.push(p);
        prev = p;
    });

    return out;
}

function pagerHTML(page, pages) {
    if (pages <= 1) return '';

    const num = p => p === '…'
        ? '<li class="page-item disabled"><span class="page-link">…</span></li>'
        : `<li class="page-item ${p === page ? 'active' : ''}">
                <button class="page-link" data-page="${p}"
                    ${p === page ? 'aria-current="page"' : ''}>${p}</button>
           </li>`;

    return `
        <ul class="pagination justify-content-center flex-wrap">
            <li class="page-item ${page === 1 ? 'disabled' : ''}">
                <button class="page-link" data-page="${page - 1}"
                    ${page === 1 ? 'disabled' : ''}
                    aria-label="Previous">
                    <i class="bi bi-chevron-left"></i>
                </button>
            </li>

            ${pageItems(page, pages).map(num).join('')}

            <li class="page-item ${page === pages ? 'disabled' : ''}">
                <button class="page-link" data-page="${page + 1}"
                    ${page === pages ? 'disabled' : ''}
                    aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </li>
        </ul>
    `;
}

/* ==========================================================================
   4. COMPONENTS
   ========================================================================== */

const withRole = names => names.map((n, i) => [
    n,
    roles[i] || 'Executive Member'
]);

const DEFAULT_MEMBER_IMAGE = '/assets/images/member/default-avatar.jpg';

/* Resolve member image path */

function resolveMemberPhoto(photo) {
    if (!photo || !String(photo).trim()) {
        return DEFAULT_MEMBER_IMAGE;
    }

    photo = String(photo).trim();

    if (/^(https?:\/\/|\/)/i.test(photo)) {
        return photo;
    }

    if (photo.startsWith('assets/')) {
        return '/' + photo;
    }

    if (photo.startsWith('storage/')) {
        return '/' + photo;
    }

    return '/storage/' + photo;
}

/* Homepage committee slider card */

const personCard = ([name, designation, photo]) => {
    const image = resolveMemberPhoto(photo);

    return `
        <div class="person">
            <img
                src="${esc(image)}"
                alt="${esc(name)}"
                loading="lazy"
                onerror="this.onerror=null;this.src='${DEFAULT_MEMBER_IMAGE}'"
            >

            <h5>${esc(name)}</h5>
            <p>${esc(designation)}</p>
        </div>
    `;
};

/* Directory page member card */

const memberCard = ([name, designation, photo]) => {
    const image = resolveMemberPhoto(photo);

    return `
        <div class="col-6 col-sm-6 col-md-4 col-lg-3">
            <article class="member">
                <img
                    src="${esc(image)}"
                    alt="${esc(name)}"
                    loading="lazy"
                    onerror="this.onerror=null;this.src='${DEFAULT_MEMBER_IMAGE}'"
                >

                <h5>${esc(name)}</h5>
                <p>${esc(designation)}</p>
            </article>
        </div>
    `;
};

/* Render Founders / Digitalization directory */

function renderPeopleDirectory() {
    const root = $('peopleDirectory');
    const grid = $('memberGrid');
    const count = $('memberCount');

    if (!root || !grid) return;

    const directoryType = root.dataset.directory;

    let people = [];

    if (directoryType === 'founders') {
        people = founders;
    } else if (directoryType === 'digitalization') {
        people = digital;
    }

    if (!people.length) {
        grid.innerHTML = `
            <div class="col-12">
                <div class="alert alert-info">
                    No members found.
                </div>
            </div>
        `;

        if (count) {
            count.textContent = '0 Members';
        }

        return;
    }

    grid.innerHTML = people.map(memberCard).join('');

    if (count) {
        count.textContent = `${people.length} Members`;
    }
}

/* ==========================================================================
   SLIDER CORE (shared)
   Used by every slider: Committee, Founders, Digitalization, Notices, Events
   ========================================================================== */

function bindSlider(root, autoplay) {
    const track = root.querySelector('.track');
    const nextBtn = root.querySelector('.r');
    const prevBtn = root.querySelector('.l');

    if (!track || !nextBtn || !prevBtn) return;

    const getStep = () => {
        const item = track.firstElementChild;

        if (!item) return 0;

        const style = window.getComputedStyle(track);
        const gap = parseFloat(style.columnGap || style.gap) || 20;

        return item.getBoundingClientRect().width + gap;
    };

    const maxScroll = () => track.scrollWidth - track.clientWidth;

    const go = dir => {
        const amount = getStep();
        const max = maxScroll();

        if (!amount || max <= 4) return;

        const cur = track.scrollLeft;
        const base = Math.round(cur / amount) * amount;
        let target;

        if (dir > 0) {
            target = cur >= max - 4
                ? 0
                : Math.min(base + amount, max);
        } else {
            target = cur <= 4
                ? max
                : Math.max(base - amount, 0);
        }

        track.scrollTo({
            left: target,
            behavior: 'smooth'
        });
    };

    nextBtn.addEventListener('click', () => go(1));
    prevBtn.addEventListener('click', () => go(-1));

    if (autoplay) {
        let timer = setInterval(() => go(1), 3200);

        root.addEventListener('mouseenter', () => {
            clearInterval(timer);
        });

        root.addEventListener('mouseleave', () => {
            clearInterval(timer);
            timer = setInterval(() => go(1), 3200);
        });
    }
}

/* ==========================================================================
   PEOPLE SLIDER (data from JS): Founders, Digitalization
   ========================================================================== */

function initSlider(id, list) {
    const root = $(id);

    if (!root || !Array.isArray(list)) return;

    const track = root.querySelector('.track');

    if (!track) return;

    track.innerHTML = list.map(personCard).join('');

    if (!list.length) return;

    bindSlider(root, true);
}

/* ==========================================================================
   BLADE CONTENT SLIDERS (data from Laravel): Committee, Notices, Events
   Autoplay only if the element has data-autoplay="true"
   ========================================================================== */

function initContentSlider(id) {
    const root = $(id);

    if (!root) return;

    bindSlider(root, root.dataset.autoplay === 'true');
}

/* ==========================================================================
   HERO EMBLEM (video / image from database, synced with carousel)
   ========================================================================== */

function initHeroEmblem() {
    const hero = $('home');
    if (!hero) return;

    const videos = [...hero.querySelectorAll('video.hero-video')];
    if (!videos.length) return; // image-only slider: nothing to do

    const isActive = v => {
        const item = v.closest('.carousel-item');
        return item && item.classList.contains('active');
    };

    const play = v => {
        v.muted = true;            // required for autoplay in Chrome/Safari
        v.defaultMuted = true;
        v.playsInline = true;
        v.loop = true;

        const attempt = () => {
            const p = v.play();
            if (p && p.catch) {
                p.catch(err => console.warn('Hero video play blocked:', err.name, v.currentSrc));
            }
        };

        // Make sure the file is actually loaded before playing
        if (v.readyState >= 2) {
            attempt();
        } else {
            v.addEventListener('canplay', function onReady() {
                v.removeEventListener('canplay', onReady);
                if (isActive(v)) attempt();
            });
            v.load();
        }
    };

    const stop = v => {
        if (!v.paused) v.pause();
    };

    const sync = () => {
        videos.forEach(v => {
            if (isActive(v)) {
                v.currentTime = 0;
                play(v);
            } else {
                stop(v);
            }
        });
    };

    videos.forEach(v => {
        v.addEventListener('error', () => {
            console.error('Hero video error:', v.currentSrc, v.error && v.error.code);
        });
    });

    // Initial slide
    sync();

    // After every transition (autoplay, arrows, indicators)
    hero.addEventListener('slid.bs.carousel', sync);

    // Pause while the tab is hidden, resume the active video when it returns
    document.addEventListener('visibilitychange', () => {
        if (document.hidden) {
            videos.forEach(stop);
        } else {
            videos.filter(isActive).forEach(play);
        }
    });
}

/* ==========================================================================
   PDF PREVIEW MODAL
   ========================================================================== */

function initPdfModal() {
    const el = $('pdfModal');

    if (!el || !window.bootstrap) return;

    const modal = new bootstrap.Modal(el);

    document.addEventListener('click', e => {
        const button = e.target.closest('[data-pdf]');

        if (!button) return;

        e.preventDefault();

        const title = $('pdfTitle');
        const frame = $('pdfFrame');
        const download = $('pdfDl');

        if (title) {
            title.textContent = button.dataset.title || '';
        }

        if (frame) {
            frame.src = button.dataset.pdf || '';
        }

        if (download) {
            download.href = button.dataset.pdf || '';
        }

        modal.show();
    });

    el.addEventListener('hidden.bs.modal', () => {
        const frame = $('pdfFrame');

        if (frame) {
            frame.src = '';
        }
    });
}

/* Article URLs */

const articleUrl = () =>
    document.body.dataset.articleUrl || '/article';

const articlesUrl = () =>
    document.body.dataset.articlesUrl || '/articles';

/* Article card */

const articleCard = a => {
    const author = authors[a.author];

    if (!author) return '';

    return `
        <div class="col-md-6 col-lg-4">
            <article class="article">
                <div class="thumb">
                    <i class="bi ${esc(a.icon)}"></i>
                </div>

                <div class="body">
                    <span class="tag-cat">${esc(a.cat)}</span>

                    <span class="by mt-1">
                        ${fmtLong(a.date)} · ${esc(author.name)}
                    </span>

                    <h4>
                        <a href="${articleUrl()}?id=${encodeURIComponent(a.id)}">
                            ${esc(a.title)}
                        </a>
                    </h4>

                    <p class="excerpt">${esc(a.excerpt)}</p>

                    <a class="btn btn-outline-gold btn-sm mt-auto align-self-start"
                       href="${articleUrl()}?id=${encodeURIComponent(a.id)}">
                        Read More
                        <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </article>
        </div>
    `;
};

/* ==========================================================================
   5. PAGES
   ========================================================================== */

const pages = {

    /* ---------- Homepage ---------- */

    home() {

        /* Latest Articles */

        const articleList = $('articleList');

        if (articleList && Array.isArray(articles)) {
            articleList.innerHTML = articles
                .slice(0, 3)
                .map(articleCard)
                .join('');
        }

        /* Executive Committee: Blade data, JS slider only */

        initContentSlider('sCommittee');

        /* Founders */

        initSlider('sFounders', founders);

        /* Digitalization Committee */

        initSlider('sDigital', digital);

        /* Notices: Blade data, JS slider only */

        initContentSlider('sNotices');

        /* Events: Blade data, JS slider only */

        initContentSlider('sEvents');
    },

    /* ---------- Founders / Digitalization directory ---------- */

    committee() {
        renderPeopleDirectory();
    },

    /* ---------- Notices page ---------- */

    notices() {
        // Notice data and pagination are controlled by Laravel Blade.
        // JavaScript does not render or filter notice data.
    },

    /* ---------- Events page ---------- */

    events() {
        // Event data and registration are controlled by Laravel Blade.
        // JavaScript does not render or filter event data.
    },

    /* ---------- Articles page ---------- */

    articles() {
        const PER_PAGE = 6;
        let page = 1;

        const grid = $('articleGrid');
        const pager = $('pager');

        if (!grid || !pager) return;

        function render(scroll) {
            const pageCount = Math.max(
                1,
                Math.ceil(articles.length / PER_PAGE)
            );

            page = Math.min(
                Math.max(page, 1),
                pageCount
            );

            grid.innerHTML = articles
                .slice(
                    (page - 1) * PER_PAGE,
                    page * PER_PAGE
                )
                .map(articleCard)
                .join('');

            pager.innerHTML = pagerHTML(page, pageCount);

            if (scroll) {
                grid.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        }

        document.addEventListener('click', e => {
            const button = e.target.closest('[data-page]');

            if (!button || !pager.contains(button)) return;

            page = Number(button.dataset.page);

            render(true);
        });

        render(false);
    },

    /* ---------- Single article page ---------- */

    article() {
        const id = parseInt(
            new URLSearchParams(location.search).get('id'),
            10
        );

        const a = articles.find(x => x.id === id);
        const root = $('articleRoot');

        if (!root) return;

        if (!a) {
            document.title =
                'Article not found | Khagrachari District Bar Association';

            if ($('crumbTitle')) {
                $('crumbTitle').textContent = 'Not found';
            }

            root.innerHTML = `
                <div class="empty">
                    <i class="bi bi-journal-x"></i>

                    <h3 class="mt-2">
                        We couldn’t find that article
                    </h3>

                    <p>
                        The link may be incorrect or the article may have been removed.
                    </p>

                    <a class="btn btn-gold" href="${articlesUrl()}">
                        <i class="bi bi-arrow-left me-1"></i>
                        Browse all articles
                    </a>
                </div>
            `;

            return;
        }

        const au = authors[a.author];

        if (!au) return;

        const words = a.body
            .replace(/<[^>]+>/g, ' ')
            .split(/\s+/)
            .filter(Boolean).length;

        const mins = Math.max(
            1,
            Math.round(words / 200)
        );

        document.title =
            a.title + ' | Khagrachari District Bar Association';

        if ($('crumbTitle')) {
            $('crumbTitle').textContent = a.title;
        }

        const url = encodeURIComponent(location.href);
        const txt = encodeURIComponent(a.title);

        root.innerHTML = `
            <header class="a-head">
                <span class="badge-present">${esc(a.cat)}</span>

                <h1>${esc(a.title)}</h1>

                <div class="a-meta">
                    <img src="${avatar(au.name)}" alt="">

                    <span>
                        By <b>${esc(au.name)}</b>
                    </span>

                    <span>
                        <i class="bi bi-calendar-event me-1"></i>
                        ${fmtLong(a.date)}
                    </span>

                    <span>
                        <i class="bi bi-clock me-1"></i>
                        ${mins} min read
                    </span>
                </div>
            </header>

            <div class="banner" aria-hidden="true">
                <i class="bi ${esc(a.icon)}"></i>
            </div>

            <div class="prose">
                ${a.body}

                <p class="note">
                    This article offers general information and commentary
                    by a member of the Association. It is not legal advice;
                    please consult an advocate about your specific situation.
                </p>
            </div>

            <aside class="author-box">
                <img src="${avatar(au.name)}" alt="${esc(au.name)}">

                <div>
                    <h4>${esc(au.name)}</h4>

                    <div class="role">${esc(au.role)}</div>

                    <p class="mb-0">${esc(au.bio)}</p>
                </div>
            </aside>

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div class="share">
                    <span class="lbl">Share:</span>

                    <a href="https://www.facebook.com/sharer/sharer.php?u=${url}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Share on Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>

                    <a href="https://twitter.com/intent/tweet?url=${url}&text=${txt}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Share on X">
                        <i class="bi bi-twitter-x"></i>
                    </a>

                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=${url}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Share on LinkedIn">
                        <i class="bi bi-linkedin"></i>
                    </a>

                    <a href="https://wa.me/?text=${txt}%20${url}"
                       target="_blank"
                       rel="noopener"
                       aria-label="Share on WhatsApp">
                        <i class="bi bi-whatsapp"></i>
                    </a>

                    <button id="copyBtn"
                            aria-label="Copy link"
                            title="Copy link">
                        <i class="bi bi-link-45deg"></i>
                    </button>
                </div>

                <a class="btn btn-outline-gold" href="${articlesUrl()}">
                    <i class="bi bi-arrow-left me-1"></i>
                    Back to all articles
                </a>
            </div>
        `;

        const copyBtn = $('copyBtn');

        if (copyBtn) {
            copyBtn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(location.href);

                    copyBtn.innerHTML =
                        '<i class="bi bi-check2"></i>';

                } catch (e) {
                    window.prompt(
                        'Copy this link:',
                        location.href
                    );
                }

                setTimeout(() => {
                    copyBtn.innerHTML =
                        '<i class="bi bi-link-45deg"></i>';
                }, 1800);
            });
        }

        /* Related articles */

        const others = articles.filter(
            x => x.id !== a.id
        );

        const related = [
            ...others.filter(x => x.cat === a.cat),
            ...others.filter(x => x.cat !== a.cat)
        ].slice(0, 3);

        const relatedGrid = $('relatedGrid');
        const relatedSection = $('relatedSec');

        if (relatedGrid) {
            relatedGrid.innerHTML = related
                .map(articleCard)
                .join('');
        }

        if (relatedSection) {
            relatedSection.hidden = false;
        }
    }
};

/* ==========================================================================
   6. BOOT
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {

    initTheme();

    document.querySelectorAll('img[data-avatar]').forEach(img => {
        img.src = avatar(img.dataset.avatar);
    });

    const yr = $('yr');

    if (yr) {
        yr.textContent = new Date().getFullYear();
    }

    initPdfModal();

    const view = document.body.dataset.view;

    if (
        view &&
        pages[view] &&
        typeof pages[view] === 'function'
    ) {
        try {
            pages[view]();
        } catch (error) {
            console.error(
                `Page initializer error (${view}):`,
                error
            );
        }
    }
});

})();

/* ==========================================================================
   7. GALLERY
   Home album + Gallery page
   Filter + Load More + Lightbox + Prev / Next + Counter + Keyboard
   ========================================================================== */

document.addEventListener('DOMContentLoaded', () => {
    initGallery();
});

function initGallery() {

    const $ = id => document.getElementById(id);

    const cards = [
        ...document.querySelectorAll('.gallery-card')
    ];

    const filterBtns = [
        ...document.querySelectorAll('.filter-btn')
    ];

    if (!cards.length && !filterBtns.length) {
        return;
    }

    const items = [
        ...document.querySelectorAll('.gallery-item')
    ];

    const loadMoreBtn = $('loadMoreBtn');
    const noResult = $('noResult');

    let expanded = false;

    /* ---------- Filter + Load More ---------- */

    function isVisible(card) {
        const item = card.closest('.gallery-item');

        if (!item) return true;

        return (
            !item.classList.contains('d-none') &&
            item.style.display !== 'none'
        );
    }

    function applyFilter(filter) {
        let visible = 0;

        items.forEach(item => {
            const match = (
                filter === 'all' ||
                item.dataset.category === filter
            );

            const isExtra = item.classList.contains('extra-gallery');

            const show = (
                match &&
                (!isExtra || expanded || filter !== 'all')
            );

            item.classList.toggle('d-none', !show);

            if (show) {
                visible++;
            }
        });

        if (noResult) {
            noResult.classList.toggle(
                'd-none',
                visible > 0
            );
        }

        if (loadMoreBtn) {
            loadMoreBtn.style.display =
                (filter === 'all' && !expanded)
                    ? ''
                    : 'none';
        }
    }

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {

            filterBtns.forEach(b => {
                b.classList.remove('active');
            });

            btn.classList.add('active');

            applyFilter(btn.dataset.filter);
        });
    });

    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', () => {
            expanded = true;
            applyFilter('all');
        });
    }

    /* ---------- Lightbox ---------- */

    const modalEl = $('galleryModal');

    if (!modalEl || !window.bootstrap) {
        applyFilter('all');
        return;
    }

    const modal = new bootstrap.Modal(modalEl);

    const modalImg = $('galleryModalImg');
    const modalTitle = $('galleryModalTitle');
    const modalCat = $('galleryModalCat');
    const modalCounter = $('galleryModalCounter');

    const prevBtn = $('prevImg');
    const nextBtn = $('nextImg');

    let mode = 'album';

    let albumImages = [];
    let albumIndex = 0;

    let visibleCards = [];
    let galleryIndex = 0;

    function setCounter(text) {
        if (modalCounter) {
            modalCounter.textContent = text;
        }
    }

    function setMeta(card) {
        if (modalTitle) {
            const title = card.querySelector('h5');

            modalTitle.textContent = title
                ? title.textContent
                : '';
        }

        if (modalCat) {
            const category = card.querySelector('.g-cat');

            modalCat.textContent = category
                ? category.textContent
                : '';
        }
    }

    function showAlbumImage(index) {
        if (!albumImages.length || !modalImg) return;

        albumIndex = (
            index + albumImages.length
        ) % albumImages.length;

        modalImg.src = albumImages[albumIndex];

        setCounter(
            (albumIndex + 1) + ' / ' + albumImages.length
        );
    }

    function showGalleryCard(index) {
        if (!visibleCards.length || !modalImg) return;

        galleryIndex = (
            index + visibleCards.length
        ) % visibleCards.length;

        const card = visibleCards[galleryIndex];
        const img = card.querySelector('img');

        if (!img) return;

        modalImg.src = img.src;

        setMeta(card);

        setCounter(
            (galleryIndex + 1) + ' / ' + visibleCards.length
        );
    }

    function openLightbox(card) {
        let images = [];

        try {
            images = JSON.parse(
                card.dataset.images || '[]'
            );
        } catch (e) {
            images = [];
        }

        if (images.length > 1) {

            /* Home: album images */

            mode = 'album';

            albumImages = images;

            setMeta(card);

            showAlbumImage(0);

        } else {

            /* Gallery: visible cards */

            mode = 'gallery';

            visibleCards = cards.filter(isVisible);

            galleryIndex = Math.max(
                0,
                visibleCards.indexOf(card)
            );

            showGalleryCard(galleryIndex);
        }

        modal.show();
    }

    function step(dir) {
        if (mode === 'album') {
            showAlbumImage(albumIndex + dir);
        } else {
            showGalleryCard(galleryIndex + dir);
        }
    }

    cards.forEach(card => {

        card.addEventListener('click', () => {
            openLightbox(card);
        });

        card.addEventListener('keydown', e => {

            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                openLightbox(card);
            }

        });

    });

    if (prevBtn) {
        prevBtn.addEventListener('click', e => {
            e.stopPropagation();
            step(-1);
        });
    }

    if (nextBtn) {
        nextBtn.addEventListener('click', e => {
            e.stopPropagation();
            step(1);
        });
    }

    modalEl.addEventListener('keydown', e => {

        if (!modalEl.classList.contains('show')) {
            return;
        }

        if (e.key === 'ArrowLeft') {
            step(-1);
        }

        if (e.key === 'ArrowRight') {
            step(1);
        }

    });

    applyFilter('all');
}
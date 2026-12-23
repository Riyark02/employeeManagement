
/* Halden — project detail pages */

const PROJECTS = [
  {
    slug: "tidewell",
    title: "Tidewell",
    discipline: "Installation",
    client: "Nordkyst Museum",
    year: "2026",
    kind: "rings",
    colors: ["#0f3b44", "#cfe3df", "#f4efe6"],
    lead: "A listening room built around one recorded tide. Twelve hours of the North Sea, slowed into a single breathing chord that fills the hall as visitors walk in.",
    brief: "The museum wanted a space that made the coastline audible for people who had never stood on it.",
    approach: "We placed forty hydrophones along the harbour wall and let the water write the score. The room answers footsteps with low swells, so every visit sounds slightly different.",
    stats: [["40", "Hydrophones"], ["12h", "Of tide, one chord"], ["86k", "Visitors in year one"]]
  },
  {
    slug: "low-orchard",
    title: "Low Orchard",
    discipline: "Album identity",
    client: "Field Records",
    year: "2025",
    kind: "dots",
    colors: ["#c9822f", "#3a2412", "#f3e3c6"],
    lead: "Cover system, typography and motion for an ambient record made entirely from orchard recordings — wind in branches, ladders, falling fruit.",
    brief: "Field Records needed one visual language that could stretch from a 12-inch sleeve to a nine-second story loop.",
    approach: "Each track became a planting plan: dots sized by loudness, rows set by tempo. The covers are literally the songs, drawn from the stems.",
    stats: [["9", "Tracks, 9 plans"], ["3", "Vinyl pressings"], ["1.2M", "Streams in a month"]]
  },
  {
    slug: "quiet-engine",
    title: "Quiet Engine",
    discipline: "Product sound",
    client: "Vela Mobility",
    year: "2025",
    kind: "bars",
    colors: ["#16171b", "#c8ff5a", "#3a3d45"],
    lead: "The voice of an electric city scooter: start-up, lock, low battery and the pedestrian warning tone that has to be heard without being hated.",
    brief: "Regulation asks for an audible vehicle. Riders and neighbours ask for silence. We had to satisfy both.",
    approach: "We tuned the warning tone to the gaps in typical street noise, so it cuts through at half the volume. Every other sound is built from the same three notes.",
    stats: [["−48%", "Warning volume"], ["3", "Notes, whole system"], ["22", "Cities on launch"]]
  },
  {
    slug: "saltmarsh",
    title: "Saltmarsh",
    discipline: "Exhibition",
    client: "Kunsthal Øst",
    year: "2024",
    kind: "waves",
    colors: ["#ead6c8", "#a4462b", "#f7efe8"],
    lead: "Spatial sound and wayfinding for a show about disappearing wetlands — a route you follow by ear from the first room to the last.",
    brief: "Five rooms, no wall text allowed by the curators, and a story that had to be understood in order.",
    approach: "Each room carries a layer of the marsh soundscape. Walk forward and the layers stack; walk back and they thin out, so the route explains itself.",
    stats: [["5", "Rooms, 5 layers"], ["0", "Wall labels"], ["14 min", "Average stay per room"]]
  }
];

const pad = n => String(n).padStart(2, "0");

function rng(seed) {
  let s = seed >>> 0;

  return () => {
    s = (s * 1664525 + 1013904223) >>> 0;
    return s / 4294967296;
  };
}

let artId = 0;

function art(p, variant = 0) {
  const [a, b, c] = p.colors;
  const gid = `g${artId++}`;
  const r = rng(p.slug.length * 997 + variant * 131);

  const W = 400;
  const H = 300;

  let body = "";

  if (p.kind === "rings") {
    const cx = 250 - variant * 60;
    const cy = 230 + variant * 20;

    body += `<rect width="${W}" height="${H}" fill="url(#${gid})"/>`;

    for (let i = 1; i < 26; i++) {
      const rr = i * 14 + r() * 4;

      body += `<ellipse
        cx="${cx}"
        cy="${cy}"
        rx="${rr * 1.6}"
        ry="${rr * .55}"
        fill="none"
        stroke="${c}"
        stroke-opacity="${(.55 - i * .018).toFixed(2)}"
        stroke-width="${i % 4 === 0 ? 1.4 : .6}"
      />`;
    }

    body += `<circle
      cx="${cx}"
      cy="${cy - 70}"
      r="${22 + variant * 6}"
      fill="${c}"
      opacity=".9"
    />`;
  }

  if (p.kind === "dots") {
    body += `<rect width="${W}" height="${H}" fill="url(#${gid})"/>`;

    const step = 22;

    for (let y = step; y < H; y += step) {
      for (
        let x = step / 2 + ((y / step) % 2) * (step / 2);
        x < W;
        x += step
      ) {
        const n =
          Math.sin(x * .03 + variant) *
          Math.cos(y * .04) * .5 + .5;

        const rad = 1 + n * 8 * r();

        body += `<circle
          cx="${x}"
          cy="${y}"
          r="${rad.toFixed(1)}"
          fill="${n > .6 ? c : b}"
          opacity="${(.35 + n * .6).toFixed(2)}"
        />`;
      }
    }
  }

  if (p.kind === "bars") {
    body += `<rect width="${W}" height="${H}" fill="${a}"/>`;

    for (let i = 0; i < 64; i++) {
      const x = (i / 64) * W + 2;
      const env = Math.sin((i / 64) * Math.PI) ** 1.5;

      const h =
        8 +
        env * (120 + r() * 100) *
        (.6 + .4 * Math.sin(i * .5 + variant * 2));

      body += `<rect
        x="${x.toFixed(1)}"
        y="${(H / 2 - h / 2).toFixed(1)}"
        width="3"
        height="${h.toFixed(1)}"
        rx="1.5"
        fill="${i % 9 === 0 ? b : c}"
      />`;
    }

    body += `<line
      x1="0"
      x2="${W}"
      y1="${H / 2}"
      y2="${H / 2}"
      stroke="${b}"
      stroke-opacity=".5"
      stroke-width=".6"
    />`;
  }

  if (p.kind === "waves") {
    body += `<rect width="${W}" height="${H}" fill="url(#${gid})"/>`;

    for (let i = 0; i < 34; i++) {
      const y0 = 20 + i * 8.4;

      let d = `M0 ${y0}`;

      for (let x = 0; x <= W; x += 10) {
        const y =
          y0 +
          Math.sin(x * .018 + i * .35 + variant) * (6 + i * .5) +
          Math.sin(x * .05 + i) * 2;

        d += ` L${x} ${y.toFixed(1)}`;
      }

      body += `<path
        d="${d}"
        fill="none"
        stroke="${b}"
        stroke-opacity="${(.25 + (i % 5 === 0 ? .6 : .2)).toFixed(2)}"
        stroke-width="${i % 5 === 0 ? 1.3 : .7}"
      />`;
    }
  }

  return `
    <svg viewBox="0 0 ${W} ${H}"
      preserveAspectRatio="xMidYMid slice"
      aria-hidden="true">

      <defs>
        <linearGradient
          id="${gid}"
          x1="0"
          y1="0"
          x2="1"
          y2="1">

          <stop offset="0" stop-color="${c}"/>
          <stop offset="1" stop-color="${a}"/>

        </linearGradient>
      </defs>

      ${body}

    </svg>
  `;
}

function splitChars(text, offset = 0) {
  let i = offset;

  const chars = [...text].map(ch =>
    ch === " "
      ? " "
      : `<span class="char" style="--i:${i++}">${ch}</span>`
  ).join("");

  return `<span class="split-line" aria-label="${text}">${chars}</span>`;
}

function splitWords(text, delay = 0) {
  return text.split(" ").map((word, i) =>
    `<span class="word" style="--i:${i};--d:${delay}">${word}</span>`
  ).join(" ");
}

function projectNav() {
  return `
    <header class="nav">

      <a class="nav__logo" href="#/" data-project-link>
        Halden<sup>®</sup>
      </a>

      <nav class="nav__links">
        <a href="#/" data-project-link class="is-current">
          Work<sup>01</sup>
        </a>

        <a href="#/">Studio<sup>02</sup></a>
        <a href="#/">Listening<sup>03</sup></a>
        <a href="#/">Contact<sup>04</sup></a>
      </nav>

      <a class="nav__cta" href="#/">Book a session</a>

    </header>
  `;
}

function projectFooter() {
  return `
    <footer class="foot">

      <div class="foot__big">
        Make it <span class="serif">heard.</span>
      </div>

      <span class="label">© Halden sound studio 2026</span>
      <span class="label">Copenhagen — Remote</span>
      <span class="label">hello@halden.studio</span>

    </footer>
  `;
}

function projectView(p) {
  const idx = PROJECTS.indexOf(p);
  const next = PROJECTS[(idx + 1) % PROJECTS.length];

  const meta = [
    ["Client", p.client],
    ["Discipline", p.discipline],
    ["Year", p.year],
    ["Case", `${pad(idx + 1)} / ${pad(PROJECTS.length)}`]
  ].map(([key, value], i) =>
    `<div data-a style="--d:${350 + i * 90}">
      <dt class="label">${key}</dt>
      <dd>${value}</dd>
    </div>`
  ).join("");

  return `
    <main class="view view--light" data-view="project">

      <div class="view__inner">

        ${projectNav()}

        <div class="crumbs" data-a style="--d:0">

          <a class="crumbs__back"
            href="#/"
            data-project-link
            aria-label="Back to work">←</a>

          <span class="label">
            <a href="#/" data-project-link>Work</a>
            &nbsp;/&nbsp;
            <em>${p.title}</em>
          </span>

        </div>

        <h1 class="p-title">
          ${splitChars(p.title)}
        </h1>

        <dl class="p-meta">
          ${meta}

          <div data-a style="--d:700">
            <p>${splitWords(p.lead, 650)}</p>
          </div>
        </dl>

        <div class="p-hero" data-a style="--d:800">
          <div class="art">${art(p, 1)}</div>
        </div>

        <section class="p-body">

          <div>
            <span class="label"><b>(01)</b>Brief</span>
            <h3>${p.brief}</h3>
          </div>

          <div>
            <span class="label"><b>(02)</b>Approach</span>

            <p style="margin-top:18px">${p.approach}</p>

            <p>
              Delivered with the ${p.client} team over
              ${4 + idx * 2} months, from field recording
              to final install.
            </p>
          </div>

        </section>

        <div class="p-pair">
          <div class="art">${art(p, 2)}</div>
          <div class="art">${art(p, 3)}</div>
        </div>

        <section class="p-stats">
          ${p.stats.map(([value, label]) =>
            `<div>
              <strong>${value}</strong>
              <span class="label">${label}</span>
            </div>`
          ).join("")}
        </section>

        <a class="next"
          href="#/work/${next.slug}"
          data-project-link
          data-cursor>

          <div>
            <span class="label">
              <b>(Next)</b>${next.discipline}
            </span>

            <span class="next__name">${next.title}</span>
          </div>

          <div class="next__thumb">${art(next)}</div>

        </a>

        ${projectFooter()}

      </div>

    </main>
  `;
}

/* Diagonal page transition */

const app = document.getElementById("app");
const homeViewElement = app.querySelector('[data-view="home"]');

let currentProjectView = null;
let transitionBusy = false;

const reduceMotion = window.matchMedia(
  "(prefers-reduced-motion: reduce)"
).matches;

const easeInOut = t =>
  t < .5
    ? 4 * t ** 3
    : 1 - (-2 * t + 2) ** 3 / 2;

function setMask(element, progress) {
  const feather = 38;
  const front = progress * (100 + feather);

  const gradient = `
    linear-gradient(
      225deg,
      #000 ${front - feather}%,
      rgba(0,0,0,.55) ${front - feather / 2}%,
      transparent ${front}%
    )
  `;

  element.style.maskImage = gradient;
  element.style.webkitMaskImage = gradient;
}

function animateToProject(project) {
  if (transitionBusy || !homeViewElement) return;

  transitionBusy = true;

  const next = document.createElement("div");
  next.innerHTML = projectView(project).trim();

  const page = next.firstElementChild;
  const inner = page.querySelector(".view__inner");

  page.dataset.slug = project.slug;

  page.classList.add("is-stage");

  setMask(page, 0);

  app.appendChild(page);

  document.documentElement.style.overflow = "hidden";

  page.offsetHeight;
  page.classList.add("is-in");

  const duration = reduceMotion ? 250 : 850;
  const start = performance.now();

  function tick(now) {
    const progress = Math.min(
      (now - start) / duration,
      1
    );

    setMask(page, easeInOut(progress));

    if (progress < 1) {
      requestAnimationFrame(tick);
      return;
    }

    homeViewElement.hidden = true;

    page.classList.remove("is-stage");

    page.style.maskImage = "";
    page.style.webkitMaskImage = "";

    inner.style.transform = "";

    document.documentElement.style.overflow = "";

    document.documentElement.style.background =
      getComputedStyle(page).backgroundColor;

    window.scrollTo(0, 0);

    currentProjectView = page;
    transitionBusy = false;
  }

  requestAnimationFrame(tick);
}

function returnHome() {
  if (transitionBusy || !currentProjectView) return;

  transitionBusy = true;

  const old = currentProjectView;

  const duration = reduceMotion ? 250 : 850;
  const start = performance.now();

  homeViewElement.hidden = false;
  homeViewElement.classList.add("is-stage");

  setMask(homeViewElement, 0);

  document.documentElement.style.overflow = "hidden";

  homeViewElement.offsetHeight;
  homeViewElement.classList.add("is-in");

  function tick(now) {
    const progress = Math.min(
      (now - start) / duration,
      1
    );

    setMask(homeViewElement, easeInOut(progress));

    if (progress < 1) {
      requestAnimationFrame(tick);
      return;
    }

    old.remove();

    homeViewElement.classList.remove("is-stage");

    homeViewElement.style.maskImage = "";
    homeViewElement.style.webkitMaskImage = "";

    document.documentElement.style.overflow = "";

    document.documentElement.style.background =
      getComputedStyle(homeViewElement).backgroundColor;

    currentProjectView = null;
    transitionBusy = false;
  }

  requestAnimationFrame(tick);
}

function openProjectFromHash() {
  const match = location.hash.match(/^#\/work\/([\w-]+)/);

  const project = match &&
    PROJECTS.find(item => item.slug === match[1]);

  if (project) {
    if (
      !currentProjectView ||
      currentProjectView.dataset.slug !== project.slug
    ) {
      if (currentProjectView) {
        currentProjectView.remove();
        currentProjectView = null;
      }

      animateToProject(project);
    }

  } else if (currentProjectView) {
    returnHome();
  }
}

document.addEventListener("click", event => {
  const link = event.target.closest(
    "[data-link], [data-project-link]"
  );

  if (!link) return;

  const href = link.getAttribute("href");

  if (!href || !href.startsWith("#/")) return;

  if (link.dataset.dragged) return;

  event.preventDefault();

  if (href === "#/" || href === "#") {
    if (location.hash !== "#/") {
      history.pushState(null, "", "#/");
    }

    returnHome();

  } else {
    history.pushState(null, "", href);
    openProjectFromHash();
  }
});

window.addEventListener("popstate", openProjectFromHash);
window.addEventListener("hashchange", openProjectFromHash);

/* Support opening a project URL directly */

if (location.hash.startsWith("#/work/")) {
  homeViewElement.hidden = true;
  openProjectFromHash();
}

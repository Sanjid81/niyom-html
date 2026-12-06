/**
 * Network background: Home › Expertise (components/Home/expertise.php) and the
 * shared teal CTA band (components/Shared/cta-band.php, data-network-canvas).
 *
 * Network animation: dots drift at a steady pace and are joined by thin
 * lines when close. Near the mouse they shift a few px and wobble (they keep
 * their path and settle back) and link to the pointer. Runs only while the section is on screen; with
 * "reduce motion" one still frame is drawn. Background video: paused while
 * off screen.
 */

const LINK_DISTANCE = 150; // px: dots closer than this are joined (desktop).
const MOBILE_WIDTH = 768; // px: at or below this width the network is lighter.
const MOBILE_LINK_DISTANCE = 125; // px: shorter lines on phones.
const MOUSE_RADIUS = 180; // px: dots inside this react to the mouse.
const MAX_NUDGE = 14; // px: how far the mouse moves a dot (it never leaves its path).
const WOBBLE = 5; // px: wobble of dots near the mouse.
const DOT_COLOR = "54, 196, 204"; // Signal Cyan.
const LINE_COLOR = "255, 255, 255";

function setupNetwork(canvas) {
  const section = canvas.closest("section");
  // Dot colour per section (RGB), e.g. white on the teal CTA band.
  const dotColor = canvas.dataset.dotColor || DOT_COLOR;
  const ctx = canvas.getContext("2d");
  if (!section || !ctx) return;

  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  const mouse = { x: 0, y: 0, active: false };
  let dots = [];
  let width = 0;
  let height = 0;
  let frame = 0;
  let visible = false;
  let linkDistance = LINK_DISTANCE;

  const makeDots = () => {
    // Desktop: about one dot per 7 000 px², between 50 and 180. Phones: one per
    // 9 000 px², between 32 and 70, with shorter lines, so it is not crowded.
    // Each dot keeps its own steady speed and direction.
    const mobile = width <= MOBILE_WIDTH;
    linkDistance = mobile ? MOBILE_LINK_DISTANCE : LINK_DISTANCE;
    const count = mobile
      ? Math.max(32, Math.min(70, Math.round((width * height) / 9000)))
      : Math.max(50, Math.min(180, Math.round((width * height) / 7000)));
    dots = Array.from({ length: count }, () => {
      const angle = Math.random() * Math.PI * 2;
      const speed = Math.random() * 0.3 + 0.25; // px per frame (slow drift).
      return {
        x: Math.random() * width,
        y: Math.random() * height,
        vx: Math.cos(angle) * speed,
        vy: Math.sin(angle) * speed,
        ox: 0, // Mouse offset (eases back to 0).
        oy: 0,
        phase: Math.random() * Math.PI * 2,
        r: Math.random() * 1.8 + 1.6,
      };
    });
  };

  const resize = () => {
    const ratio = Math.min(window.devicePixelRatio || 1, 2);
    width = section.clientWidth;
    height = section.clientHeight;
    canvas.width = Math.round(width * ratio);
    canvas.height = Math.round(height * ratio);
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    makeDots();
    draw();
  };

  let time = 0;

  const step = () => {
    time += 1;

    for (const dot of dots) {
      // Steady drift; bounce off the edges.
      dot.x += dot.vx;
      dot.y += dot.vy;
      if (dot.x < 0 || dot.x > width) {
        dot.vx *= -1;
        dot.x = Math.max(0, Math.min(width, dot.x));
      }
      if (dot.y < 0 || dot.y > height) {
        dot.vy *= -1;
        dot.y = Math.max(0, Math.min(height, dot.y));
      }

      // Near the mouse: nudged a little away and wobbling, never pushed off.
      let tx = 0;
      let ty = 0;
      if (mouse.active) {
        const dx = dot.x - mouse.x;
        const dy = dot.y - mouse.y;
        const dist = Math.hypot(dx, dy);
        if (dist > 0 && dist < MOUSE_RADIUS) {
          const pull = 1 - dist / MOUSE_RADIUS;
          tx = (dx / dist) * MAX_NUDGE * pull + Math.sin(time * 0.12 + dot.phase) * WOBBLE * pull;
          ty = (dy / dist) * MAX_NUDGE * pull + Math.cos(time * 0.12 + dot.phase) * WOBBLE * pull;
        }
      }
      dot.ox += (tx - dot.ox) * 0.15;
      dot.oy += (ty - dot.oy) * 0.15;
    }
  };

  // Drawn position = drift position + mouse offset.
  const px = (dot) => dot.x + dot.ox;
  const py = (dot) => dot.y + dot.oy;

  const draw = () => {
    ctx.clearRect(0, 0, width, height);

    // Lines between close dots.
    ctx.lineWidth = 1;
    for (let i = 0; i < dots.length; i++) {
      for (let j = i + 1; j < dots.length; j++) {
        const dist = Math.hypot(px(dots[i]) - px(dots[j]), py(dots[i]) - py(dots[j]));
        if (dist < linkDistance) {
          ctx.strokeStyle = `rgba(${LINE_COLOR}, ${(1 - dist / linkDistance) * 0.45})`;
          ctx.beginPath();
          ctx.moveTo(px(dots[i]), py(dots[i]));
          ctx.lineTo(px(dots[j]), py(dots[j]));
          ctx.stroke();
        }
      }
    }

    // Lines from the mouse to nearby dots.
    if (mouse.active) {
      for (const dot of dots) {
        const dist = Math.hypot(px(dot) - mouse.x, py(dot) - mouse.y);
        if (dist < MOUSE_RADIUS * 1.3) {
          ctx.strokeStyle = `rgba(${dotColor}, ${(1 - dist / (MOUSE_RADIUS * 1.3)) * 0.8})`;
          ctx.beginPath();
          ctx.moveTo(mouse.x, mouse.y);
          ctx.lineTo(px(dot), py(dot));
          ctx.stroke();
        }
      }
    }

    // Dots.
    ctx.fillStyle = `rgba(${dotColor}, 0.95)`;
    for (const dot of dots) {
      ctx.beginPath();
      ctx.arc(px(dot), py(dot), dot.r, 0, Math.PI * 2);
      ctx.fill();
    }
  };
  const loop = () => {
    step();
    draw();
    frame = requestAnimationFrame(loop);
  };

  const start = () => {
    if (frame || !visible || reduceMotion.matches) return;
    frame = requestAnimationFrame(loop);
  };

  const stop = () => {
    cancelAnimationFrame(frame);
    frame = 0;
  };

  section.addEventListener("pointermove", (event) => {
    if (event.pointerType === "touch") return;
    const rect = section.getBoundingClientRect();
    mouse.x = event.clientX - rect.left;
    mouse.y = event.clientY - rect.top;
    mouse.active = true;
  });
  section.addEventListener("pointerleave", () => {
    mouse.active = false;
  });

  new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting;
    if (visible) start();
    else stop();
  }).observe(section);

  let resizeTimer;
  new ResizeObserver(() => {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(resize, 150);
  }).observe(section);

  reduceMotion.addEventListener?.("change", () => {
    if (reduceMotion.matches) {
      stop();
      draw();
    } else {
      start();
    }
  });

  resize();
}

function setupVideo(video) {
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  if (reduceMotion.matches) {
    video.removeAttribute("autoplay");
    video.pause();
    return;
  }

  new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) {
      video.play().catch(() => {});
    } else {
      video.pause();
    }
  }).observe(video);
}

export default function initHomeExpertise() {
  document.querySelectorAll("[data-home-expertise-network], [data-network-canvas]").forEach(setupNetwork);
  document.querySelectorAll("[data-home-expertise-video]").forEach(setupVideo);
}

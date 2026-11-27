<script setup lang="ts">
import { onBeforeUnmount, onMounted, ref } from 'vue'

/**
 * Animated network graph used as the hero background.
 * Nodes drift slowly, link to nearby nodes, react to the pointer and
 * occasionally send a "data pulse" along an edge.
 *
 * Performance: DPR capped at 2, node count scales with area, the loop pauses
 * when the canvas is off-screen or the tab is hidden, and users with
 * prefers-reduced-motion get a single static frame.
 */

const canvas = ref<HTMLCanvasElement | null>(null)

interface Node {
  x: number
  y: number
  vx: number
  vy: number
  r: number
  hub: boolean
}

interface Pulse {
  a: number
  b: number
  t: number
  speed: number
}

const BRAND = '56, 189, 248' // #38bdf8
const VIOLET = '129, 140, 248' // indigo-400
const LINK_DIST = 140
const POINTER_DIST = 180
const MAX_PULSES = 6

let ctx: CanvasRenderingContext2D | null = null
let nodes: Node[] = []
let pulses: Pulse[] = []
let width = 0
let height = 0
let raf = 0
let visible = true
let reducedMotion = false
let lastTime = 0
const pointer = { x: -9999, y: -9999, active: false }

let resizeObserver: ResizeObserver | null = null
let intersectionObserver: IntersectionObserver | null = null

function seed() {
  const area = width * height
  const count = Math.max(28, Math.min(90, Math.round(area / 11000)))
  nodes = Array.from({ length: count }, () => {
    const hub = Math.random() < 0.12
    return {
      x: Math.random() * width,
      y: Math.random() * height,
      vx: (Math.random() - 0.5) * 0.25,
      vy: (Math.random() - 0.5) * 0.25,
      r: hub ? 2.4 + Math.random() * 1.2 : 1 + Math.random() * 1.1,
      hub,
    }
  })
  pulses = []
}

function resize() {
  const el = canvas.value
  if (!el || !ctx) return
  const rect = el.getBoundingClientRect()
  const dpr = Math.min(window.devicePixelRatio || 1, 2)
  const changed = Math.abs(rect.width - width) > 40 || Math.abs(rect.height - height) > 40
  width = rect.width
  height = rect.height
  el.width = Math.round(width * dpr)
  el.height = Math.round(height * dpr)
  ctx.setTransform(dpr, 0, 0, dpr, 0, 0)
  if (changed || nodes.length === 0) seed()
  if (reducedMotion) draw()
}

function spawnPulse() {
  if (pulses.length >= MAX_PULSES || nodes.length < 2) return
  const a = Math.floor(Math.random() * nodes.length)
  const na = nodes[a]
  let best = -1
  let bestD = Infinity
  for (let i = 0; i < nodes.length; i++) {
    if (i === a) continue
    const d = Math.hypot(nodes[i].x - na.x, nodes[i].y - na.y)
    if (d < LINK_DIST && d < bestD && Math.random() > 0.3) {
      best = i
      bestD = d
    }
  }
  if (best >= 0) pulses.push({ a, b: best, t: 0, speed: 0.008 + Math.random() * 0.01 })
}

function step(dt: number) {
  const k = dt / 16.67
  for (const n of nodes) {
    n.x += n.vx * k
    n.y += n.vy * k

    if (pointer.active) {
      const dx = pointer.x - n.x
      const dy = pointer.y - n.y
      const d = Math.hypot(dx, dy)
      if (d < POINTER_DIST && d > 0.1) {
        // gentle attraction toward the cursor
        const f = (1 - d / POINTER_DIST) * 0.015 * k
        n.x += dx * f * 0.6
        n.y += dy * f * 0.6
      }
    }

    if (n.x < -20) n.x = width + 20
    else if (n.x > width + 20) n.x = -20
    if (n.y < -20) n.y = height + 20
    else if (n.y > height + 20) n.y = -20
  }

  for (const p of pulses) p.t += p.speed * k
  pulses = pulses.filter((p) => p.t < 1)
  if (Math.random() < 0.035 * k) spawnPulse()
}

function draw() {
  if (!ctx) return
  ctx.clearRect(0, 0, width, height)

  // edges
  ctx.lineWidth = 0.8
  for (let i = 0; i < nodes.length; i++) {
    const a = nodes[i]
    for (let j = i + 1; j < nodes.length; j++) {
      const b = nodes[j]
      const dx = a.x - b.x
      const dy = a.y - b.y
      const d2 = dx * dx + dy * dy
      if (d2 > LINK_DIST * LINK_DIST) continue
      const alpha = (1 - Math.sqrt(d2) / LINK_DIST) * 0.35
      ctx.strokeStyle = `rgba(${BRAND}, ${alpha})`
      ctx.beginPath()
      ctx.moveTo(a.x, a.y)
      ctx.lineTo(b.x, b.y)
      ctx.stroke()
    }
  }

  // pointer links
  if (pointer.active) {
    for (const n of nodes) {
      const d = Math.hypot(pointer.x - n.x, pointer.y - n.y)
      if (d > POINTER_DIST) continue
      ctx.strokeStyle = `rgba(${VIOLET}, ${(1 - d / POINTER_DIST) * 0.5})`
      ctx.beginPath()
      ctx.moveTo(pointer.x, pointer.y)
      ctx.lineTo(n.x, n.y)
      ctx.stroke()
    }
  }

  // nodes
  for (const n of nodes) {
    if (n.hub) {
      ctx.fillStyle = `rgba(${BRAND}, 0.12)`
      ctx.beginPath()
      ctx.arc(n.x, n.y, n.r * 3.5, 0, Math.PI * 2)
      ctx.fill()
    }
    ctx.fillStyle = n.hub ? `rgba(${BRAND}, 0.95)` : 'rgba(186, 230, 253, 0.6)'
    ctx.beginPath()
    ctx.arc(n.x, n.y, n.r, 0, Math.PI * 2)
    ctx.fill()
  }

  // data pulses travelling along edges
  for (const p of pulses) {
    const a = nodes[p.a]
    const b = nodes[p.b]
    if (!a || !b) continue
    const x = a.x + (b.x - a.x) * p.t
    const y = a.y + (b.y - a.y) * p.t
    const fade = Math.sin(p.t * Math.PI)
    const g = ctx.createRadialGradient(x, y, 0, x, y, 8)
    g.addColorStop(0, `rgba(224, 242, 254, ${0.95 * fade})`)
    g.addColorStop(0.4, `rgba(${BRAND}, ${0.5 * fade})`)
    g.addColorStop(1, `rgba(${BRAND}, 0)`)
    ctx.fillStyle = g
    ctx.beginPath()
    ctx.arc(x, y, 8, 0, Math.PI * 2)
    ctx.fill()
  }
}

function loop(time: number) {
  const dt = lastTime ? Math.min(time - lastTime, 50) : 16.67
  lastTime = time
  step(dt)
  draw()
  raf = requestAnimationFrame(loop)
}

function start() {
  if (reducedMotion || raf || !visible || document.hidden) return
  lastTime = 0
  raf = requestAnimationFrame(loop)
}

function stop() {
  if (raf) cancelAnimationFrame(raf)
  raf = 0
}

function onPointerMove(e: PointerEvent) {
  const el = canvas.value
  if (!el || e.pointerType === 'touch') return
  const rect = el.getBoundingClientRect()
  pointer.x = e.clientX - rect.left
  pointer.y = e.clientY - rect.top
  pointer.active = pointer.y >= 0 && pointer.y <= rect.height
}

function onPointerLeave() {
  pointer.active = false
}

function onVisibilityChange() {
  if (document.hidden) stop()
  else start()
}

onMounted(() => {
  const el = canvas.value
  if (!el) return
  ctx = el.getContext('2d')
  if (!ctx) return

  reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches

  resizeObserver = new ResizeObserver(resize)
  resizeObserver.observe(el)
  resize()

  intersectionObserver = new IntersectionObserver(([entry]) => {
    visible = entry.isIntersecting
    if (visible) start()
    else stop()
  })
  intersectionObserver.observe(el)

  window.addEventListener('pointermove', onPointerMove, { passive: true })
  document.addEventListener('pointerleave', onPointerLeave)
  document.addEventListener('visibilitychange', onVisibilityChange)

  if (reducedMotion) draw()
  else start()
})

onBeforeUnmount(() => {
  stop()
  resizeObserver?.disconnect()
  intersectionObserver?.disconnect()
  window.removeEventListener('pointermove', onPointerMove)
  document.removeEventListener('pointerleave', onPointerLeave)
  document.removeEventListener('visibilitychange', onVisibilityChange)
})
</script>

<template>
  <div aria-hidden="true" class="pointer-events-none absolute inset-x-0 top-0 -z-10 h-[820px] overflow-hidden">
    <!-- soft glows -->
    <div class="absolute left-1/2 top-24 h-[420px] w-[720px] -translate-x-1/2 rounded-full bg-brand/10 blur-[110px]"></div>
    <div class="absolute left-[15%] top-64 h-[260px] w-[360px] rounded-full bg-indigo-500/10 blur-[100px]"></div>

    <!-- faint tech grid -->
    <div
      class="absolute inset-0 opacity-[0.07] [background-image:linear-gradient(to_right,#38bdf8_1px,transparent_1px),linear-gradient(to_bottom,#38bdf8_1px,transparent_1px)] [background-size:56px_56px] [mask-image:radial-gradient(ellipse_at_50%_35%,black_20%,transparent_70%)]"
    ></div>

    <!-- outer wrapper fades the bottom; canvas mask dims the centre so text stays readable -->
    <div class="absolute inset-0 [mask-image:linear-gradient(to_bottom,black_55%,transparent)]">
      <canvas
        ref="canvas"
        class="absolute inset-0 h-full w-full [mask-image:radial-gradient(ellipse_420px_300px_at_50%_42%,rgba(0,0,0,0.25)_0%,rgba(0,0,0,0.45)_55%,black_100%)]"
      ></canvas>
    </div>
  </div>
</template>

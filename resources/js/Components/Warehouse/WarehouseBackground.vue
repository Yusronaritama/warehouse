<script setup>
// Warehouse Light Glassmorphism Blue-Yellow Gradient Background
</script>

<template>
    <div class="wh-bg" aria-hidden="true">
        <div class="wh-ambient-glow-top"></div>
        <div class="wh-ambient-glow-center"></div>
        <div class="wh-ambient-glow-bottom"></div>
        <div class="wh-bg-grid"></div>
    </div>
</template>

<style scoped>
.wh-bg {
    position: fixed;
    inset: 0;
    pointer-events: none;
    z-index: 0;
    background: linear-gradient(135deg, #e0f2fe 0%, #eff6ff 48%, #fef3c7 100%);
    overflow: hidden;
}

.wh-ambient-glow-top {
    position: absolute;
    top: -160px;
    left: 20%;
    width: 720px;
    height: 480px;
    background: radial-gradient(circle, rgba(56, 189, 248, 0.35) 0%, rgba(14, 165, 233, 0.12) 50%, transparent 80%);
    border-radius: 50%;
    filter: blur(80px);
}

.wh-ambient-glow-center {
    position: absolute;
    top: 25%;
    right: -120px;
    width: 620px;
    height: 520px;
    background: radial-gradient(circle, rgba(251, 191, 36, 0.32) 0%, rgba(245, 158, 11, 0.1) 55%, transparent 80%);
    border-radius: 50%;
    filter: blur(90px);
}

.wh-ambient-glow-bottom {
    position: absolute;
    bottom: -140px;
    left: 10%;
    width: 560px;
    height: 420px;
    background: radial-gradient(circle, rgba(96, 165, 250, 0.25) 0%, transparent 75%);
    border-radius: 50%;
    filter: blur(90px);
}

.wh-bg-grid {
    position: absolute;
    inset: 0;
    background-image:
        linear-gradient(to right, rgba(14, 165, 233, 0.06) 1px, transparent 1px),
        linear-gradient(to bottom, rgba(14, 165, 233, 0.06) 1px, transparent 1px);
    background-size: 40px 40px;
    background-position: center top;
    mask-image: radial-gradient(ellipse 90% 70% at 50% 30%, #000 30%, transparent 85%);
}
</style>
